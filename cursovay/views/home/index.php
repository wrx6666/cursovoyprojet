<?php

declare(strict_types=1);

/** @var array<string, array{label: string, tagline: string, image: string}> $categories */
/** @var string $activeCategory */
/** @var array{label: string, tagline: string, image: string} $activeData */
/** @var string $serverTime */
/** @var array<string, mixed> $app */
?>
<section
    class="hero"
    aria-labelledby="hero-title"
    style="--hero-image: url('<?= htmlspecialchars($activeData['image'], ENT_QUOTES, 'UTF-8') ?>')"
>
    <div class="hero__overlay" aria-hidden="true"></div>
    <div class="hero__content">
        <p class="hero__meta">Версия <?= htmlspecialchars((string) ($app['app_version'] ?? '2.0.2'), ENT_QUOTES, 'UTF-8') ?> · обновлено <?= htmlspecialchars($serverTime, ENT_QUOTES, 'UTF-8') ?></p>
        <h1 id="hero-title" class="hero__title">
            <?= htmlspecialchars($app['name'] ?? 'RustTweaker', ENT_QUOTES, 'UTF-8') ?> — мультитул для комфортной игры в Rust
        </h1>
        <p class="hero__subtitle"><?= htmlspecialchars($activeData['tagline'], ENT_QUOTES, 'UTF-8') ?></p>
        <div class="hero__actions">
            <a href="/register" class="btn btn--text">Попробовать бесплатно</a>
            <a href="/account" class="btn btn--primary">Личный кабинет</a>
        </div>
    </div>

    <nav class="hero-categories" aria-label="Разделы настроек">
        <?php foreach ($categories as $key => $item): ?>
            <?php
            $isActive = $key === $activeCategory;
            $url = $key === 'combat' ? '/' : '/?cat=' . urlencode($key);
            ?>
            <a
                href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>"
                class="hero-categories__item<?= $isActive ? ' hero-categories__item--active' : '' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
            ><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></a>
        <?php endforeach; ?>
    </nav>
</section>
