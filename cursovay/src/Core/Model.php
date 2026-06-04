<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

abstract class Model
{
    protected static string $table = '';

    /** @var array<string, mixed> */
    protected array $attributes = [];

    /** @param array<string, mixed> $row */
    public function __construct(array $row = [])
    {
        $this->attributes = $row;
    }

    public function __get(string $name): mixed
    {
        return $this->attributes[$name] ?? null;
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return $this->attributes;
    }

    protected static function pdo(): PDO
    {
        return Database::connection();
    }

    public static function findById(int $id): ?static
    {
        $sql = 'SELECT * FROM ' . static::$table . ' WHERE id = :id LIMIT 1';
        $stmt = static::pdo()->prepare($sql);
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? new static($row) : null;
    }
}
