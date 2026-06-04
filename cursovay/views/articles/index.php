<?php

declare(strict_types=1);

/** @var list<App\Models\Article> $articles */
/** @var array<int, string> $authors */
?>
<section class="content-section content-section--wide">
    <h1 class="content-section__title">Новости и статьи</h1>
    <p class="content-section__lead">Обновления RustTweaker, материалы по оптимизации Rust и заметки о пресетах.</p>

    <?php if ($articles === []): ?>
        <p class="content-section__empty">Пока нет новостей.</p>
    <?php else: ?>
        <ul class="news-list">
            <?php foreach ($articles as $article): ?>
                <li class="news-card">
                    <div class="news-card__meta">
                        <span class="news-card__tag"><?= htmlspecialchars((string) $article->type, ENT_QUOTES, 'UTF-8') ?></span>
                        <time datetime="<?= htmlspecialchars((string) $article->created_at, ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars(date('d.m.Y', strtotime((string) $article->created_at)), ENT_QUOTES, 'UTF-8') ?>
                        </time>
                        <span><?= (int) $article->readingMinutes() ?> мин чтения</span>
                    </div>
                    <h2 class="news-card__title">
                        <a href="/news/<?= (int) $article->id ?>"><?= htmlspecialchars((string) $article->title, ENT_QUOTES, 'UTF-8') ?></a>
                    </h2>
                    <p class="news-card__author">Автор: <?= htmlspecialchars($authors[(int) $article->id] ?? 'Неизвестный автор', ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="news-card__excerpt"><?= htmlspecialchars($article->excerptText(), ENT_QUOTES, 'UTF-8') ?></p>
                    <a class="news-card__more" href="/news/<?= (int) $article->id ?>">Читать далее</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
