<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Str;
use App\Core\View;
use App\Models\Subscription;
use App\Models\User;
use PDOException;

final class AccountController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $user = Auth::user();
        if ($user === null) {
            $this->redirect('/login');
        }

        try {
            $subscription = Subscription::ensureExists((int) $user->id);
        } catch (PDOException) {
            View::render('errors/db', array_merge($this->baseViewData(), [
                'title' => 'Ошибка базы данных',
            ]));

            return;
        }

        $deviceBound = $user->device_id !== null && $user->device_id !== '';

        View::render('account/index', array_merge($this->baseViewData(), [
            'title' => 'Личный кабинет',
            'navActive' => 'account',
            'user' => $user,
            'subscription' => $subscription,
            'deviceBound' => $deviceBound,
            'appVersion' => $this->appConfig()['app_version'] ?? '2.0.2',
            'passwordErrors' => [],
        ]));
    }

    public function changePassword(): void
    {
        $this->requireAuth();

        $user = Auth::user();
        if ($user === null) {
            $this->redirect('/login');
        }

        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['new_password_confirm'] ?? '');
        $errors = [];

        if (!$user->verifyPassword($current)) {
            $errors['current_password'] = 'Текущий пароль неверный.';
        }
        if (Str::len($new) < 6) {
            $errors['new_password'] = 'Новый пароль — не менее 6 символов.';
        }
        if ($new !== $confirm) {
            $errors['new_password_confirm'] = 'Пароли не совпадают.';
        }

        try {
            $subscription = Subscription::ensureExists((int) $user->id);
        } catch (PDOException) {
            Auth::setFlash('error', 'Ошибка базы данных.');
            $this->redirect('/account');
        }

        if ($errors !== []) {
            View::render('account/index', array_merge($this->baseViewData(), [
                'title' => 'Личный кабинет',
                'navActive' => 'account',
                'user' => $user,
                'subscription' => $subscription,
                'deviceBound' => $user->device_id !== null && $user->device_id !== '',
                'appVersion' => $this->appConfig()['app_version'] ?? '2.0.2',
                'passwordErrors' => $errors,
            ]));

            return;
        }

        $user->updatePassword($new);
        Auth::setFlash('success', 'Пароль успешно изменён.');
        $this->redirect('/account');
    }

    public function toggleAutoRenew(): void
    {
        $this->requireAuth();

        $user = Auth::user();
        if ($user === null) {
            $this->redirect('/login');
        }

        try {
            $subscription = Subscription::ensureExists((int) $user->id);
            $newValue = !((bool) $subscription->auto_renew);
            $subscription->setAutoRenew($newValue);
            Auth::setFlash(
                'success',
                $newValue ? 'Автопродление включено.' : 'Автопродление отключено.'
            );
        } catch (PDOException) {
            Auth::setFlash('error', 'Не удалось обновить подписку.');
        }

        $this->redirect('/account');
    }

    public function bindDevice(): void
    {
        $this->requireAuth();

        $user = Auth::user();
        if ($user === null) {
            $this->redirect('/login');
        }

        $deviceId = 'DEV-' . bin2hex(random_bytes(8));
        $user->bindDevice($deviceId);
        Auth::setFlash('success', 'Устройство привязано.');
        $this->redirect('/account');
    }

    public function resetDevice(): void
    {
        $this->requireAuth();

        $user = Auth::user();
        if ($user === null) {
            $this->redirect('/login');
        }

        $user->resetDevice();
        Auth::setFlash('success', 'Привязка устройства сброшена.');
        $this->redirect('/account');
    }
}
