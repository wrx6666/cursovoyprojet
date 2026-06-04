<?php

declare(strict_types=1);

namespace App\Core;

/** Строки с поддержкой mbstring, если расширение включено в PHP */
final class Str
{
    public static function len(string $value): int
    {
        return function_exists('mb_strlen')
            ? mb_strlen($value)
            : strlen($value);
    }

    public static function lower(string $value): string
    {
        return function_exists('mb_strtolower')
            ? mb_strtolower($value)
            : strtolower($value);
    }

    public static function excerpt(string $value, int $max): string
    {
        if (self::len($value) <= $max) {
            return $value;
        }

        if (function_exists('mb_substr')) {
            return mb_substr($value, 0, $max) . '…';
        }

        return substr($value, 0, $max) . '…';
    }
}
