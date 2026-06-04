<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $configPath = dirname(__DIR__, 2) . '/config/database.php';
        if (!is_file($configPath)) {
            throw new PDOException(
                'Файл config/database.php не найден. Скопируйте config/database.example.php в config/database.php и укажите логин и пароль MySQL.'
            );
        }

        /** @var array{host: string, port: string, dbname: string, charset: string, user: string, password: string} $config */
        $config = require $configPath;

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['dbname'],
            $config['charset']
        );

        try {
            self::$connection = new PDO($dsn, $config['user'], $config['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            throw new PDOException(
                'Не удалось подключиться к БД. Проверьте config/database.php и импортируйте sql/create_tables.sql в MySQL.',
                (int) $e->getCode(),
                $e
            );
        }

        return self::$connection;
    }

    public static function userMessage(PDOException $e): string
    {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
        if (($config['debug'] ?? false) === true) {
            return 'Ошибка MySQL: ' . $e->getMessage();
        }

        $code = (int) ($e->errorInfo[1] ?? 0);

        return match ($code) {
            1045 => 'Неверный логин или пароль в config/database.php.',
            1049 => 'База rusttweaker не найдена. Импортируйте sql/create_tables.sql.',
            2002 => 'Сервер MySQL не запущен или неверный host/port в config/database.php.',
            1146 => 'Нет таблицы в БД. Импортируйте sql/create_tables.sql или sql/patch_missing.sql.',
            1054 => 'Устаревшая структура таблицы. Выполните sql/patch_missing.sql в phpMyAdmin.',
            1062 => 'Такой e-mail или никнейм уже зарегистрирован.',
            default => 'Ошибка базы данных. Проверьте MySQL и файлы sql/create_tables.sql.',
        };
    }
}
