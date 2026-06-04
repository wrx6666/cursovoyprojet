<?php

declare(strict_types=1);

/** @var App\Models\Article $article */
/** @var string $authorNickname */
?>
<article class="article-view">
    <a href="/news" class="article-view__back">← Все новости</a>
    <header class="article-view__header">
        <time class="article-view__date" datetime="<?= htmlspecialchars((string) $article->created_at, ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars(date('d.m.Y H:i', strtotime((string) $article->created_at)), ENT_QUOTES, 'UTF-8') ?>
        </time>
        <h1 class="article-view__title"><?= htmlspecialchars((string) $article->title, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="article-view__author">
            Автор: <span><?= htmlspecialchars($authorNickname, ENT_QUOTES, 'UTF-8') ?></span>
            · <?= (int) $article->readingMinutes() ?> мин чтения
        </p>
        <?php if (trim((string) $article->excerpt) !== ''): ?>
            <p class="article-view__lead"><?= htmlspecialchars((string) $article->excerpt, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </header>
    <div class="article-view__body">
        <?php foreach (preg_split('/\R+/u', (string) $article->content) as $paragraph): ?>
            <?php if (trim($paragraph) !== ''): ?>
                <p><?= htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</article>
