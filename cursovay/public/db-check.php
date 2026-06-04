<?php

declare(strict_types=1);

/**
 * Проверка подключения к MySQL (откройте в браузере: /db-check.php)
 * После успешной настройки файл можно удалить.
 */

require dirname(__DIR__) . '/src/bootstrap.php';

use App\Core\Database;

header('Content-Type: text/html; charset=utf-8');

$configPath = dirname(__DIR__) . '/config/database.php';
$config = is_file($configPath) ? require $configPath : null;

echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Проверка БД</title>';
echo '<style>body{font-family:sans-serif;background:#111;color:#eee;padding:24px} .ok{color:#7ee787}.err{color:#ff9b96} code{background:#222;padding:2px 6px}</style></head><body>';
echo '<h1>Проверка базы данных</h1>';

if (!is_array($config)) {
    echo '<p class="err">Нет файла config/database.php</p></body></html>';
    exit;
}

echo '<p>Хост: <code>' . htmlspecialchars((string) $config['host']) . '</code>';
echo ' · БД: <code>' . htmlspecialchars((string) $config['dbname']) . '</code>';
echo ' · Пользователь: <code>' . htmlspecialchars((string) $config['user']) . '</code></p>';

try {
    $pdo = Database::connection();
    echo '<p class="ok">Подключение успешно.</p>';

    $tables = ['users', 'articles', 'subscriptions', 'user_configs', 'feedback'];
    echo '<ul>';
    foreach ($tables as $table) {
        try {
            $count = (int) $pdo->query('SELECT COUNT(*) FROM `' . $table . '`')->fetchColumn();
            echo '<li class="ok">Таблица <code>' . htmlspecialchars($table) . '</code> — записей: ' . $count . '</li>';
        } catch (Throwable) {
            echo '<li class="err">Таблица <code>' . htmlspecialchars($table) . '</code> — <strong>отсутствует</strong></li>';
        }
    }
    echo '</ul>';
    echo '<p>Если таблиц нет — импортируйте <code>sql/create_tables.sql</code> или <code>sql/patch_missing.sql</code>.</p>';
} catch (Throwable $e) {
    echo '<p class="err">' . htmlspecialchars($e->getMessage()) . '</p>';
}

echo '</body></html>';
