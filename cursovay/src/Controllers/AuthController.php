<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Database;
use App\Core\Str;
use App\Core\View;
use App\Models\Subscription;
use App\Models\User;
use PDOException;

final class AuthController extends Controller
{
    public function registerForm(): void
    {
        $this->requireGuest();

        View::render('auth/register', array_merge($this->baseViewData(), [
            'title' => 'Регистрация',
            'errors' => [],
            'old' => [],
        ]));
    }

    public function registerSubmit(): void
    {
        $this->requireGuest();

        $email = trim((string) ($_POST['email'] ?? ''));
        $nickname = trim((string) ($_POST['nickname'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

        $old = ['email' => $email, 'nickname' => $nickname];
        $errors = $this->validateRegistration($email, $nickname, $password, $passwordConfirm);

        if ($errors !== []) {
            View::render('auth/register', array_merge($this->baseViewData(), [
                'title' => 'Регистрация',
                'errors' => $errors,
                'old' => $old,
            ]));

            return;
        }

        try {
            if (User::findByEmail($email) !== null) {
                $errors['email'] = 'Этот e-mail уже зарегистрирован.';
            }
            if (User::findByNickname($nickname) !== null) {
                $errors['nickname'] = 'Этот никнейм уже занят.';
            }
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
            $this->redirect('/register');
        }

        if ($errors !== []) {
            View::render('auth/register', array_merge($this->baseViewData(), [
                'title' => 'Регистрация',
                'errors' => $errors,
                'old' => $old,
            ]));

            return;
        }

        try {
            $user = User::create($email, $password, $nickname);
            if ($user === null) {
                throw new PDOException('Insert failed');
            }
            Subscription::createFree((int) $user->id);
            Auth::login((int) $user->id);
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
            $this->redirect('/register');
        }

        Auth::setFlash('success', 'Регистрация прошла успешно. Добро пожаловать!');
        $this->redirect('/account');
    }

    public function loginForm(): void
    {
        $this->requireGuest();

        View::render('auth/login', array_merge($this->baseViewData(), [
            'title' => 'Вход',
            'errors' => [],
            'old' => ['email' => ''],
        ]));
    }

    public function loginSubmit(): void
    {
        $this->requireGuest();

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Введите корректный e-mail.';
        }
        if ($password === '') {
            $errors['password'] = 'Введите пароль.';
        }

        if ($errors !== []) {
            View::render('auth/login', array_merge($this->baseViewData(), [
                'title' => 'Вход',
                'errors' => $errors,
                'old' => ['email' => $email],
            ]));

            return;
        }

        try {
            $user = User::findByEmail($email);
        } catch (PDOException $e) {
            Auth::setFlash('error', Database::userMessage($e));
            $this->redirect('/login');
        }

        if ($user === null || !$user->verifyPassword($password)) {
            View::render('auth/login', array_merge($this->baseViewData(), [
                'title' => 'Вход',
                'errors' => ['form' => 'Неверный e-mail или пароль.'],
                'old' => ['email' => $email],
            ]));

            return;
        }

        Auth::login((int) $user->id);
        Auth::setFlash('success', 'Вы вошли в личный кабинет.');
        $this->redirect('/account');
    }

    public function logout(): void
    {
        Auth::logout();
        Auth::setFlash('success', 'Вы вышли из аккаунта.');
        $this->redirect('/');
    }

    /** @return array<string, string> */
    private function validateRegistration(
        string $email,
        string $nickname,
        string $password,
        string $passwordConfirm
    ): array {
        $errors = [];

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Введите корректный e-mail.';
        }
        if ($nickname === '' || Str::len($nickname) < 3) {
            $errors['nickname'] = 'Никнейм — не менее 3 символов.';
        } elseif (!preg_match('/^[a-zA-Z0-9_\-]+$/u', $nickname)) {
            $errors['nickname'] = 'Никнейм: только буквы, цифры, _ и -.';
        }
        if (Str::len($password) < 6) {
            $errors['password'] = 'Пароль — не менее 6 символов.';
        }
        if ($password !== $passwordConfirm) {
            $errors['password_confirm'] = 'Пароли не совпадают.';
        }

        return $errors;
    }
}
