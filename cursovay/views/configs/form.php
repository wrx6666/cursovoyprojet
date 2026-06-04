<?php

declare(strict_types=1);

use App\Models\Config;

/** @var 'create'|'edit' $mode */
/** @var Config|null $preset */
/** @var list<Config>|null $configs */
/** @var array<string, string> $errors */
/** @var array<string, mixed> $old */

$isEdit = $mode === 'edit';
$action = $isEdit && $preset !== null ? '/configs/edit/' . (int) $preset->id : '/configs/create';
$heading = $isEdit ? 'Редактирование пресета' : 'Добавление пресета';
$configs = $configs ?? [];

$value = static fn (string $key, string $default = ''): string => htmlspecialchars((string) ($old[$key] ?? $default), ENT_QUOTES, 'UTF-8');
?>
<section class="content-section content-section--wide">
    <div class="section-head">
        <div>
            <h1 class="content-section__title"><?= $heading ?></h1>
            <p class="content-section__lead">Заполните параметры конфига RustTweaker. Эти данные сохраняются в базе MySQL.</p>
        </div>
        <a href="/configs" class="btn btn--ghost btn--sm">К списку</a>
    </div>

    <nav class="crud-menu" aria-label="Меню пресетов">
        <a class="crud-menu__link" href="/configs">Просмотр</a>
        <a class="crud-menu__link<?= !$isEdit ? ' crud-menu__link--active' : '' ?>" href="/configs/create">Добавление записи</a>
        <a class="crud-menu__link<?= $isEdit ? ' crud-menu__link--active' : '' ?>" href="/configs/edit">Редактирование записи</a>
        <a class="crud-menu__link" href="/configs/delete">Удаление записи</a>
    </nav>

    <?php if ($isEdit && $configs !== []): ?>
        <div class="picker-list">
            <?php foreach ($configs as $item): ?>
                <a class="picker-list__item<?= $preset !== null && (int) $item->id === (int) $preset->id ? ' picker-list__item--active' : '' ?>" href="/configs/edit/<?= (int) $item->id ?>">
                    <?= htmlspecialchars((string) $item->name, ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($isEdit && $preset === null): ?>
        <p class="content-section__empty">Нет пресетов для редактирования.</p>
    <?php else: ?>
        <form class="config-form" method="post" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>">
            <label class="field">
                <span class="field__label">Название пресета</span>
                <input class="field__input" type="text" name="name" required value="<?= $value('name') ?>">
                <?php if (isset($errors['name'])): ?><span class="field__error"><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </label>

            <label class="field">
                <span class="field__label">Категория</span>
                <select class="field__input" name="category" required>
                    <?php foreach (['FPS', 'Balanced', 'Graphics', 'Combat'] as $category): ?>
                        <option value="<?= $category ?>"<?= (string) ($old['category'] ?? '') === $category ? ' selected' : '' ?>><?= $category ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['category'])): ?><span class="field__error"><?= htmlspecialchars($errors['category'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </label>

            <label class="field">
                <span class="field__label">Целевой FPS</span>
                <input class="field__input" type="number" name="target_fps" min="30" max="360" required value="<?= $value('target_fps', '120') ?>">
                <?php if (isset($errors['target_fps'])): ?><span class="field__error"><?= htmlspecialchars($errors['target_fps'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </label>

            <label class="field">
                <span class="field__label">Разрешение</span>
                <input class="field__input" type="text" name="resolution" required value="<?= $value('resolution', '1920x1080') ?>">
                <?php if (isset($errors['resolution'])): ?><span class="field__error"><?= htmlspecialchars($errors['resolution'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </label>

            <label class="field">
                <span class="field__label">Качество графики</span>
                <select class="field__input" name="graphics_quality" required>
                    <?php foreach (['Low', 'Medium', 'High', 'Ultra'] as $quality): ?>
                        <option value="<?= $quality ?>"<?= (string) ($old['graphics_quality'] ?? '') === $quality ? ' selected' : '' ?>><?= $quality ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['graphics_quality'])): ?><span class="field__error"><?= htmlspecialchars($errors['graphics_quality'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </label>

            <label class="field config-form__wide">
                <span class="field__label">Опции запуска</span>
                <input class="field__input" type="text" name="launch_options" value="<?= $value('launch_options', '-high -maxMem=12000 -malloc=system') ?>">
            </label>

            <label class="field config-form__wide">
                <span class="field__label">Описание</span>
                <textarea class="field__input field__textarea" name="description" rows="4"><?= $value('description') ?></textarea>
            </label>

            <button type="submit" class="btn btn--primary config-form__submit">
                <?= $isEdit ? 'Сохранить изменения' : 'Добавить запись' ?>
            </button>
        </form>
    <?php endif; ?>
</section>
