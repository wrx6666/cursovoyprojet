<?php

declare(strict_types=1);

/** @var array{type: string, message: string}|null $flash */
if (!isset($flash) || $flash === null) {
    return;
}
$class = $flash['type'] === 'success' ? 'alert alert--success' : 'alert alert--error';
?>
<div class="<?= htmlspecialchars($class, ENT_QUOTES, 'UTF-8') ?>" role="alert">
    <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
</div>
