<?php

declare(strict_types=1);

/** @var string $title */
/** @var string $content */
/** @var array<string, mixed> $app */
/** @var string $defaultTitle */
/** @var string|null $bodyClass */
/** @var string|null $navActive */
/** @var App\Models\User|null $currentUser */
/** @var array{type: string, message: string}|null $flash */

use App\Core\Auth;

$pageTitle = $title !== '' ? $title : $defaultTitle;
$bodyClass = $bodyClass ?? '';
$navActive = $navActive ?? '';
$currentUser = $currentUser ?? Auth::user();
$flash = $flash ?? Auth::pullFlash();
$isLoggedIn = $currentUser !== null;
$cssVersion = filemtime(dirname(__DIR__) . '/public/css/style.css') ?: time();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css?v=<?= $cssVersion ?>">
</head>
<body class="<?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') ?>">
    <div class="page">
        <header class="header<?= $bodyClass === 'page-inner' ? ' header--solid' : '' ?>">
            <a href="/" class="logo" aria-label="<?= htmlspecialchars($app['name'] ?? 'RustTweaker', ENT_QUOTES, 'UTF-8') ?>">
                <span class="logo__icon" aria-hidden="true">
                    <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="16" cy="16" r="14" stroke="currentColor" stroke-width="2"/>
                        <path d="M16 8v8l5 3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        <path d="M10 20h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
            </a>
            <nav class="nav" aria-label="Основное меню">
                <a href="/news" class="nav__link<?= $navActive === 'news' ? ' nav__link--active' : '' ?>">Новости</a>
                <a href="/optimizer" class="nav__link<?= $navActive === 'optimizer' ? ' nav__link--active' : '' ?>">Оптимизатор</a>
                <a href="/configs" class="nav__link<?= $navActive === 'configs' ? ' nav__link--active' : '' ?>">Пресеты</a>
                <a href="/help" class="nav__link<?= $navActive === 'help' ? ' nav__link--active' : '' ?>">Помощь</a>
                <?php if ($isLoggedIn && $currentUser?->isAdmin()): ?>
                    <a href="/admin" class="nav__link<?= $navActive === 'admin' ? ' nav__link--active' : '' ?>">Админка</a>
                <?php endif; ?>
            </nav>
            <div class="header__auth">
                <?php if ($isLoggedIn): ?>
                    <a href="/account" class="btn btn--ghost btn--sm<?= $navActive === 'account' ? ' btn--active' : '' ?>">Личный кабинет</a>
                <?php else: ?>
                    <a href="/login" class="nav__link nav__link--muted">Войти</a>
                    <a href="/register" class="btn btn--ghost btn--sm">Регистрация</a>
                <?php endif; ?>
            </div>
        </header>

        <main class="main">
            <?php if (!empty($flash)): ?>
                <div class="flash-bar">
                    <?php require __DIR__ . '/partials/flash.php'; ?>
                </div>
            <?php endif; ?>
            <?= $content ?>
        </main>

        <?php if ($bodyClass === 'page-inner'): ?>
        <footer class="footer footer--visible">
            <p>Курсовой проект · <?= htmlspecialchars($app['name'] ?? 'RustTweaker', ENT_QUOTES, 'UTF-8') ?> · учебный MVC на PHP</p>
        </footer>
        <?php endif; ?>
    </div>
</body>
</html>
