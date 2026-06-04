<?php

declare(strict_types=1);

/** @var array<string, string> $old */
/** @var array<string, string> $errors */
/** @var array<string, mixed>|null $result */

$value = static fn (string $key, string $default = ''): string => htmlspecialchars((string) ($old[$key] ?? $default), ENT_QUOTES, 'UTF-8');
$selected = static fn (string $key, string $value): string => (string) ($old[$key] ?? '') === $value ? ' selected' : '';
?>
<section class="content-section content-section--wide optimizer-page">
    <div class="section-head">
        <div>
            <h1 class="content-section__title">Оптимизатор RustTweaker</h1>
            <p class="content-section__lead">Введите параметры ПК, а серверный PHP-расчет подберет рекомендуемые настройки Rust.</p>
        </div>
        <a href="/configs" class="btn btn--ghost btn--sm">Готовые пресеты</a>
    </div>

    <div class="optimizer-grid">
        <form class="optimizer-form" method="post" action="/optimizer">
            <label class="field">
                <span class="field__label">ОЗУ, ГБ</span>
                <input class="field__input" type="number" name="ram" min="4" max="128" required value="<?= $value('ram', '16') ?>">
                <?php if (isset($errors['ram'])): ?><span class="field__error"><?= htmlspecialchars($errors['ram'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </label>

            <label class="field">
                <span class="field__label">Процессор</span>
                <select class="field__input" name="cpu" required>
                    <option value="low"<?= $selected('cpu', 'low') ?>>Начальный</option>
                    <option value="mid"<?= $selected('cpu', 'mid') ?>>Средний</option>
                    <option value="high"<?= $selected('cpu', 'high') ?>>Мощный</option>
                </select>
                <?php if (isset($errors['cpu'])): ?><span class="field__error"><?= htmlspecialchars($errors['cpu'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </label>

            <label class="field">
                <span class="field__label">Видеокарта</span>
                <select class="field__input" name="gpu" required>
                    <option value="low"<?= $selected('gpu', 'low') ?>>Начальная</option>
                    <option value="mid"<?= $selected('gpu', 'mid') ?>>Средняя</option>
                    <option value="high"<?= $selected('gpu', 'high') ?>>Мощная</option>
                </select>
                <?php if (isset($errors['gpu'])): ?><span class="field__error"><?= htmlspecialchars($errors['gpu'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </label>

            <label class="field">
                <span class="field__label">Разрешение</span>
                <select class="field__input" name="resolution" required>
                    <?php foreach (['1280x720', '1600x900', '1920x1080', '2560x1440'] as $resolution): ?>
                        <option value="<?= $resolution ?>"<?= $selected('resolution', $resolution) ?>><?= $resolution ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['resolution'])): ?><span class="field__error"><?= htmlspecialchars($errors['resolution'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </label>

            <label class="field">
                <span class="field__label">Желаемый FPS</span>
                <input class="field__input" type="number" name="target_fps" min="30" max="240" required value="<?= $value('target_fps', '100') ?>">
                <?php if (isset($errors['target_fps'])): ?><span class="field__error"><?= htmlspecialchars($errors['target_fps'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </label>

            <label class="field">
                <span class="field__label">Приоритет</span>
                <select class="field__input" name="priority" required>
                    <option value="fps"<?= $selected('priority', 'fps') ?>>FPS</option>
                    <option value="balanced"<?= $selected('priority', 'balanced') ?>>Баланс</option>
                    <option value="graphics"<?= $selected('priority', 'graphics') ?>>Графика</option>
                </select>
                <?php if (isset($errors['priority'])): ?><span class="field__error"><?= htmlspecialchars($errors['priority'], ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
            </label>

            <button class="btn btn--primary optimizer-form__submit" type="submit">Рассчитать настройки</button>
        </form>

        <aside class="optimizer-result">
            <?php if ($result === null): ?>
                <h2 class="optimizer-result__title">Результат расчета</h2>
                <p class="optimizer-result__muted">После отправки формы здесь появится рекомендуемый пресет, FPS-limit и параметры запуска.</p>
            <?php else: ?>
                <span class="optimizer-result__score">Оценка системы: <?= (int) $result['score'] ?>/100</span>
                <h2 class="optimizer-result__title"><?= htmlspecialchars((string) $result['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                <div class="optimizer-stats">
                    <div><span>Категория</span><strong><?= htmlspecialchars((string) $result['category'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                    <div><span>Графика</span><strong><?= htmlspecialchars((string) $result['quality'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                    <div><span>Render scale</span><strong><?= htmlspecialchars((string) $result['renderScale'], ENT_QUOTES, 'UTF-8') ?></strong></div>
                    <div><span>FPS-limit</span><strong><?= (int) $result['fpsLimit'] ?></strong></div>
                </div>
                <p class="optimizer-result__label">Опции запуска</p>
                <code class="optimizer-result__code"><?= htmlspecialchars((string) $result['launchOptions'], ENT_QUOTES, 'UTF-8') ?></code>
                <ul class="optimizer-result__list">
                    <?php foreach ($result['recommendations'] as $item): ?>
                        <li><?= htmlspecialchars((string) $item, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </aside>
    </div>
</section>
