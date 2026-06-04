<?php

declare(strict_types=1);

use App\Models\Article;
use App\Models\User;

/** @var array{users: int, articles: int, configs: int} $stats */
/** @var list<User> $users */
/** @var list<Article> $articles */
?>
<section class="content-section content-section--wide admin-page">
    <div class="section-head">
        <div>
            <h1 class="content-section__title">Админ-панель</h1>
            <p class="content-section__lead">Управление материалами сайта, быстрый доступ к пресетам и просмотр пользователей.</p>
        </div>
        <a href="/admin/articles/create" class="btn btn--primary btn--sm">Добавить статью</a>
    </div>

    <div class="admin-stats">
        <div><span>Пользователи</span><strong><?= (int) $stats['users'] ?></strong></div>
        <div><span>Статьи</span><strong><?= (int) $stats['articles'] ?></strong></div>
        <div><span>Пресеты</span><strong><?= (int) $stats['configs'] ?></strong></div>
    </div>

    <div class="admin-actions">
        <a href="/admin/articles" class="admin-action">Управление статьями</a>
        <a href="/configs/create" class="admin-action">Добавить пресет</a>
        <a href="/configs/edit" class="admin-action">Редактировать пресеты</a>
        <a href="/configs/delete" class="admin-action">Удалить пресет</a>
    </div>

    <div class="admin-columns">
        <section class="admin-panel">
            <h2>Последние статьи</h2>
            <?php if ($articles === []): ?>
                <p class="content-section__empty">Статей пока нет.</p>
            <?php else: ?>
                <ul class="admin-list">
                    <?php foreach (array_slice($articles, 0, 5) as $article): ?>
                        <li>
                            <a href="/admin/articles/edit/<?= (int) $article->id ?>"><?= htmlspecialchars((string) $article->title, ENT_QUOTES, 'UTF-8') ?></a>
                            <span><?= htmlspecialchars(date('d.m.Y', strtotime((string) $article->created_at)), ENT_QUOTES, 'UTF-8') ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="admin-panel">
            <h2>Пользователи</h2>
            <?php if ($users === []): ?>
                <p class="content-section__empty">Пользователей пока нет.</p>
            <?php else: ?>
                <ul class="admin-list">
                    <?php foreach ($users as $user): ?>
                        <li>
                            <span><?= htmlspecialchars((string) $user->nickname, ENT_QUOTES, 'UTF-8') ?></span>
                            <span><?= htmlspecialchars((string) $user->email, ENT_QUOTES, 'UTF-8') ?><?= $user->isAdmin() ? ' · admin' : '' ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</section>
