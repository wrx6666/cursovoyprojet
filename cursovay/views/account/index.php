<?php

declare(strict_types=1);

use App\Models\Subscription;
use App\Models\User;

/** @var User $user */
/** @var Subscription $subscription */
/** @var bool $deviceBound */
/** @var string $appVersion */
/** @var array<string, string> $passwordErrors */

$isProActive = $subscription->isActive();
$expiresLabel = $subscription->expires_at
    ? date('d.m.Y', strtotime((string) $subscription->expires_at))
    : null;
?>
<section class="content-section account-page">
    <h1 class="content-section__title">Личный кабинет</h1>

    <div class="account-grid">
        <div class="account-card">
            <h2 class="account-card__title">Аккаунт</h2>
            <p class="account-card__row">
                <span class="account-card__label">E-mail</span>
                <span><?= htmlspecialchars((string) $user->email, ENT_QUOTES, 'UTF-8') ?></span>
            </p>
            <p class="account-card__row">
                <span class="account-card__label">Никнейм</span>
                <span><?= htmlspecialchars((string) $user->nickname, ENT_QUOTES, 'UTF-8') ?></span>
            </p>
            <form class="account-card__inline" method="post" action="/account/password">
                <h3 class="account-card__subtitle">Изменить пароль</h3>
                <label class="field">
                    <span class="field__label">Текущий пароль</span>
                    <input class="field__input" type="password" name="current_password" required>
                    <?php if (isset($passwordErrors['current_password'])): ?>
                        <span class="field__error"><?= htmlspecialchars($passwordErrors['current_password'], ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </label>
                <label class="field">
                    <span class="field__label">Новый пароль</span>
                    <input class="field__input" type="password" name="new_password" required minlength="6">
                    <?php if (isset($passwordErrors['new_password'])): ?>
                        <span class="field__error"><?= htmlspecialchars($passwordErrors['new_password'], ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </label>
                <label class="field">
                    <span class="field__label">Повторите новый пароль</span>
                    <input class="field__input" type="password" name="new_password_confirm" required minlength="6">
                    <?php if (isset($passwordErrors['new_password_confirm'])): ?>
                        <span class="field__error"><?= htmlspecialchars($passwordErrors['new_password_confirm'], ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </label>
                <button type="submit" class="btn btn--ghost btn--sm">Сохранить пароль</button>
            </form>
            <a href="/logout" class="btn btn--text account-card__logout">Выйти из аккаунта</a>
        </div>

        <div class="account-card">
            <h2 class="account-card__title">
                <?= $isProActive ? 'Подписка активна' : 'Подписка' ?>
            </h2>
            <?php if ($isProActive && $expiresLabel): ?>
                <p class="account-card__hint">Активна до <?= htmlspecialchars($expiresLabel, ENT_QUOTES, 'UTF-8') ?></p>
            <?php elseif ($subscription->plan === 'pro'): ?>
                <p class="account-card__hint">Срок подписки истёк</p>
            <?php else: ?>
                <p class="account-card__hint">Бесплатный тариф</p>
            <?php endif; ?>
            <?php if ($isProActive): ?>
                <form method="post" action="/account/auto-renew">
                    <button type="submit" class="btn btn--primary btn--sm">
                        <?= (bool) $subscription->auto_renew ? 'Отключить автопродление' : 'Включить автопродление' ?>
                    </button>
                </form>
            <?php else: ?>
                <a href="/pricing" class="btn btn--primary btn--sm">Купить подписку</a>
            <?php endif; ?>
        </div>

        <div class="account-card">
            <h2 class="account-card__title">Версия приложения</h2>
            <p class="account-card__hint">Текущая версия: <?= htmlspecialchars($appVersion, ENT_QUOTES, 'UTF-8') ?></p>
            <a href="#" class="btn btn--primary btn--sm" onclick="alert('Учебный проект: файл приложения не распространяется.'); return false;">
                Скачать приложение
            </a>
        </div>

        <div class="account-card">
            <h2 class="account-card__title">Привязка устройства</h2>
            <?php if ($deviceBound): ?>
                <p class="account-card__hint">Устройство привязано<br><code><?= htmlspecialchars((string) $user->device_id, ENT_QUOTES, 'UTF-8') ?></code></p>
                <form method="post" action="/account/device-reset">
                    <button type="submit" class="btn btn--ghost btn--sm">Сбросить привязку</button>
                </form>
            <?php else: ?>
                <p class="account-card__hint">Устройство не привязано</p>
                <form method="post" action="/account/device-bind">
                    <button type="submit" class="btn btn--ghost btn--sm">Привязать устройство</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>
