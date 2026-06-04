<?php

declare(strict_types=1);
?>
<section class="content-section">
    <h1 class="content-section__title">База данных</h1>
    <p class="content-section__lead">Не удалось подключиться к MySQL.</p>
    <ol class="help-steps">
        <li>Убедитесь, что запущен сервер MySQL / MariaDB.</li>
        <li>Откройте <a href="/db-check.php">db-check.php</a> — посмотрите, каких таблиц не хватает.</li>
        <li>Импортируйте <code>sql/create_tables.sql</code> или <code>sql/patch_missing.sql</code>.</li>
        <li>Проверьте логин и пароль в <code>config/database.php</code>.</li>
    </ol>
    <a href="/" class="btn btn--primary">На главную</a>
</section>
