<?php

declare(strict_types=1);

use App\Models\Config;

/** @var list<Config> $configs */
?>
<section class="content-section content-section--wide">
    <div class="section-head">
        <div>
            <h1 class="content-section__title">Удаление пресета</h1>
            <p class="content-section__lead">Выберите запись из базы данных. После нажатия кнопки пресет будет удален.</p>
        </div>
        <a href="/configs" class="btn btn--ghost btn--sm">К списку</a>
    </div>

    <nav class="crud-menu" aria-label="Меню пресетов">
        <a class="crud-menu__link" href="/configs">Просмотр</a>
        <a class="crud-menu__link" href="/configs/create">Добавление записи</a>
        <a class="crud-menu__link" href="/configs/edit">Редактирование записи</a>
        <a class="crud-menu__link crud-menu__link--active" href="/configs/delete">Удаление записи</a>
    </nav>

    <?php if ($configs === []): ?>
        <p class="content-section__empty">Нет пресетов для удаления.</p>
    <?php else: ?>
        <div class="delete-list">
            <?php foreach ($configs as $config): ?>
                <form method="post" action="/configs/delete/<?= (int) $config->id ?>" class="delete-list__item">
                    <div>
                        <strong><?= htmlspecialchars((string) $config->name, ENT_QUOTES, 'UTF-8') ?></strong>
                        <span><?= htmlspecialchars((string) $config->category, ENT_QUOTES, 'UTF-8') ?> · <?= (int) $config->target_fps ?> FPS · <?= htmlspecialchars((string) $config->resolution, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <button type="submit" class="btn btn--ghost btn--sm">Удалить</button>
                </form>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
