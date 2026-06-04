<?php

declare(strict_types=1);

use App\Models\Config;

/** @var list<Config> $configs */
/** @var string $sort */
/** @var int $page */
/** @var int $pages */
/** @var int $total */
/** @var App\Models\User|null $currentUser */

$canManageConfigs = $currentUser?->isAdmin() ?? false;
$sortLabels = [
    'created' => 'По дате добавления',
    'name' => 'По названию',
    'fps' => 'По FPS',
];
?>
<section class="content-section content-section--wide">
    <div class="section-head">
        <div>
            <h1 class="content-section__title">Пресеты RustTweaker</h1>
            <p class="content-section__lead">Записная книжка готовых конфигов: просмотр, добавление, редактирование, удаление, сортировка и пагинация.</p>
        </div>
        <?php if ($canManageConfigs): ?>
            <a href="/configs/create" class="btn btn--primary btn--sm">Добавить пресет</a>
        <?php endif; ?>
    </div>

    <nav class="crud-menu" aria-label="Меню пресетов">
        <a class="crud-menu__link crud-menu__link--active" href="/configs">Просмотр</a>
        <?php if ($canManageConfigs): ?>
            <a class="crud-menu__link" href="/configs/create">Добавление записи</a>
            <a class="crud-menu__link" href="/configs/edit">Редактирование записи</a>
            <a class="crud-menu__link" href="/configs/delete">Удаление записи</a>
        <?php endif; ?>
    </nav>

    <nav class="sort-menu" aria-label="Сортировка пресетов">
        <?php foreach ($sortLabels as $key => $label): ?>
            <a class="sort-menu__link<?= $sort === $key ? ' sort-menu__link--active' : '' ?>" href="/configs?sort=<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if ($configs === []): ?>
        <p class="content-section__empty">Пока нет пресетов. Добавьте первый конфиг для Rust.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>FPS</th>
                        <th>Разрешение</th>
                        <th>Графика</th>
                        <th>Опции запуска</th>
                        <?php if ($canManageConfigs): ?>
                            <th>Действия</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($configs as $config): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars((string) $config->name, ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if ($config->description): ?>
                                    <span><?= htmlspecialchars((string) $config->description, ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars((string) $config->category, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $config->target_fps ?></td>
                            <td><?= htmlspecialchars((string) $config->resolution, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) $config->graphics_quality, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><code><?= htmlspecialchars((string) $config->launch_options, ENT_QUOTES, 'UTF-8') ?></code></td>
                            <?php if ($canManageConfigs): ?>
                                <td class="data-table__actions">
                                    <a href="/configs/edit/<?= (int) $config->id ?>">Изменить</a>
                                    <form method="post" action="/configs/delete/<?= (int) $config->id ?>">
                                        <button type="submit">Удалить</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($pages > 1): ?>
            <nav class="pagination" aria-label="Страницы пресетов">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <a class="pagination__link<?= $i === $page ? ' pagination__link--active' : '' ?>" href="/configs?sort=<?= htmlspecialchars($sort, ENT_QUOTES, 'UTF-8') ?>&page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>

    <p class="table-note">Всего записей: <?= $total ?>. На странице выводится не больше 10 записей.</p>
</section>
