<?php

declare(strict_types=1);

use App\Models\Article;

/** @var list<Article> $articles */
?>
<section class="content-section content-section--wide admin-page">
    <div class="section-head">
        <div>
            <h1 class="content-section__title">Управление статьями</h1>
            <p class="content-section__lead">Администратор может добавлять, редактировать и удалять новости сайта.</p>
        </div>
        <a href="/admin/articles/create" class="btn btn--primary btn--sm">Добавить статью</a>
    </div>

    <nav class="crud-menu" aria-label="Меню админки">
        <a class="crud-menu__link" href="/admin">Обзор</a>
        <a class="crud-menu__link crud-menu__link--active" href="/admin/articles">Статьи</a>
        <a class="crud-menu__link" href="/configs">Пресеты</a>
    </nav>

    <?php if ($articles === []): ?>
        <p class="content-section__empty">Статей пока нет.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Заголовок</th>
                        <th>Тип</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                        <tr>
                            <td><?= (int) $article->id ?></td>
                            <td>
                                <strong><?= htmlspecialchars((string) $article->title, ENT_QUOTES, 'UTF-8') ?></strong>
                                <span><?= htmlspecialchars($article->excerptText(120), ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                            <td><?= htmlspecialchars((string) $article->type, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars(date('d.m.Y', strtotime((string) $article->created_at)), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="data-table__actions">
                                <a href="/news/<?= (int) $article->id ?>">Открыть</a>
                                <a href="/admin/articles/edit/<?= (int) $article->id ?>">Изменить</a>
                                <form method="post" action="/admin/articles/delete/<?= (int) $article->id ?>">
                                    <button type="submit">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
