<?php

declare(strict_types=1);

use App\Models\Article;

/** @var 'create'|'edit' $mode */
/** @var Article|null $article */
/** @var array<string, mixed> $old */
/** @var array<string, string> $errors */

$isEdit = $mode === 'edit';
$action = $isEdit && $article !== null ? '/admin/articles/edit/' . (int) $article->id : '/admin/articles/create';
$heading = $isEdit ? 'Редактирование статьи' : 'Добавление статьи';
$value = static fn (string $key, string $default = ''): string => htmlspecialchars((string) ($old[$key] ?? $default), ENT_QUOTES, 'UTF-8');
?>
<section class="content-section content-section--wide admin-page">
    <div class="section-head">
        <div>
            <h1 class="content-section__title"><?= $heading ?></h1>
            <p class="content-section__lead">Материал появится в разделе новостей и будет связан с текущим администратором.</p>
        </div>
        <a href="/admin/articles" class="btn btn--ghost btn--sm">К статьям</a>
    </div>

    <form class="admin-form" method="post" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>">
        <label class="field">
            <span class="field__label">Тип</span>
            <input class="field__input" type="text" name="type" value="<?= $value('type', 'news') ?>">
        </label>

        <label class="field">
            <span class="field__label">Slug</span>
            <input class="field__input" type="text" name="slug" value="<?= $value('slug') ?>" placeholder="Можно оставить пустым">
        </label>

        <label class="field admin-form__wide">
            <span class="field__label">Заголовок</span>
            <input class="field__input" type="text" name="title" required value="<?= $value('title') ?>">
            <?php if (isset($errors['title'])): ?><span class="field__error"><?= htmlspecialchars($errors['title'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
        </label>

        <label class="field admin-form__wide">
            <span class="field__label">Краткое описание</span>
            <textarea class="field__input field__textarea" name="excerpt" rows="3" required><?= $value('excerpt') ?></textarea>
            <?php if (isset($errors['excerpt'])): ?><span class="field__error"><?= htmlspecialchars($errors['excerpt'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
        </label>

        <label class="field admin-form__wide">
            <span class="field__label">Текст статьи</span>
            <textarea class="field__input field__textarea admin-form__content" name="content" rows="12" required><?= $value('content') ?></textarea>
            <?php if (isset($errors['content'])): ?><span class="field__error"><?= htmlspecialchars($errors['content'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
        </label>

        <button type="submit" class="btn btn--primary admin-form__wide">
            <?= $isEdit ? 'Сохранить статью' : 'Добавить статью' ?>
        </button>
    </form>
</section>
