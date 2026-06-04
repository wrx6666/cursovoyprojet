<?php

declare(strict_types=1);

/** @var array<string, string> $errors */
/** @var array<string, string> $old */
?>
<section class="content-section content-section--narrow">
    <h1 class="content-section__title">Регистрация</h1>
    <p class="content-section__lead">Создайте аккаунт для доступа к личному кабинету</p>

    <form class="auth-form" method="post" action="/register">
        <label class="field">
            <span class="field__label">E-mail</span>
            <input class="field__input" type="email" name="email" required
                   value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['email'])): ?>
                <span class="field__error"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </label>
        <label class="field">
            <span class="field__label">Никнейм</span>
            <input class="field__input" type="text" name="nickname" required minlength="3"
                   value="<?= htmlspecialchars($old['nickname'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['nickname'])): ?>
                <span class="field__error"><?= htmlspecialchars($errors['nickname'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </label>
        <label class="field">
            <span class="field__label">Пароль</span>
            <input class="field__input" type="password" name="password" required minlength="6">
            <?php if (isset($errors['password'])): ?>
                <span class="field__error"><?= htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </label>
        <label class="field">
            <span class="field__label">Повторите пароль</span>
            <input class="field__input" type="password" name="password_confirm" required minlength="6">
            <?php if (isset($errors['password_confirm'])): ?>
                <span class="field__error"><?= htmlspecialchars($errors['password_confirm'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </label>
        <button type="submit" class="btn btn--primary btn--block">Зарегистрироваться</button>
    </form>

    <p class="auth-form__footer">
        Уже есть аккаунт? <a href="/login">Войти</a>
    </p>
</section>
