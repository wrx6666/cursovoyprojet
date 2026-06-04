<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    /** @return array<string, mixed> */
    protected function appConfig(): array
    {
        /** @var array<string, mixed> $config */
        $config = require dirname(__DIR__, 2) . '/config/app.php';

        return $config;
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . $path);
        exit;
    }

    protected function requireAuth(): void
    {
        if (!Auth::check()) {
            Auth::setFlash('error', 'Войдите в аккаунт, чтобы открыть личный кабинет.');
            $this->redirect('/login');
        }
    }

    protected function requireGuest(): void
    {
        if (Auth::check()) {
            $this->redirect('/account');
        }
    }

    protected function requireAdmin(): void
    {
        $user = Auth::user();
        if ($user === null) {
            Auth::setFlash('error', 'Войдите в аккаунт, чтобы продолжить.');
            $this->redirect('/login');
        }

        if (!$user->isAdmin()) {
            Auth::setFlash('error', 'Раздел доступен только администратору.');
            $this->redirect('/account');
        }
    }

    /** @return array<string, mixed> */
    protected function baseViewData(): array
    {
        return [
            'bodyClass' => 'page-inner',
            'flash' => Auth::pullFlash(),
            'currentUser' => Auth::user(),
        ];
    }
}
