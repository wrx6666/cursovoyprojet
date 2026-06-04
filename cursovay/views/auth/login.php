<?php

declare(strict_types=1);

/** @var array<string, string> $errors */
/** @var array<string, string> $old */
?>
<section class="content-section content-section--narrow">
    <h1 class="content-section__title">Вход</h1>
    <p class="content-section__lead">Войдите в личный кабинет RustTweaker</p>

    <?php if (isset($errors['form'])): ?>
        <div class="alert alert--error"><?= htmlspecialchars($errors['form'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form class="auth-form" method="post" action="/login">
        <label class="field">
            <span class="field__label">E-mail</span>
            <input class="field__input" type="email" name="email" required
                   value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            <?php if (isset($errors['email'])): ?>
                <span class="field__error"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </label>
        <label class="field">
            <span class="field__label">Пароль</span>
            <input class="field__input" type="password" name="password" required>
            <?php if (isset($errors['password'])): ?>
                <span class="field__error"><?= htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
        </label>
        <button type="submit" class="btn btn--primary btn--block">Войти</button>
    </form>

    <p class="auth-form__footer">
        Нет аккаунта? <a href="/register">Регистрация</a>
    </p>
</section>
