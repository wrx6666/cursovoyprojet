<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

final class Config extends Model
{
    protected static string $table = 'user_configs';

    private const PER_PAGE = 10;

    /** @return list<self> */
    public static function paginated(string $sort, int $page): array
    {
        $offset = max(0, ($page - 1) * self::PER_PAGE);
        $orderBy = self::orderBy($sort);

        $stmt = self::pdo()->prepare(
            "SELECT * FROM user_configs ORDER BY {$orderBy} LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue('limit', self::PER_PAGE, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $items = [];
        foreach ($stmt->fetchAll() as $row) {
            $items[] = new self($row);
        }

        return $items;
    }

    /** @return list<self> */
    public static function allForPicker(): array
    {
        $stmt = self::pdo()->query('SELECT * FROM user_configs ORDER BY name ASC, created_at DESC');

        $items = [];
        foreach ($stmt->fetchAll() as $row) {
            $items[] = new self($row);
        }

        return $items;
    }

    public static function countAll(): int
    {
        return (int) self::pdo()->query('SELECT COUNT(*) FROM user_configs')->fetchColumn();
    }

    public static function perPage(): int
    {
        return self::PER_PAGE;
    }

    /** @param array<string, string> $data */
    public static function createFromForm(array $data): bool
    {
        $stmt = self::pdo()->prepare(
            'INSERT INTO user_configs
                (name, category, target_fps, resolution, graphics_quality, launch_options, description)
             VALUES
                (:name, :category, :target_fps, :resolution, :graphics_quality, :launch_options, :description)'
        );

        return $stmt->execute(self::payload($data));
    }

    /** @param array<string, string> $data */
    public function updateFromForm(array $data): bool
    {
        $payload = self::payload($data);
        $payload['id'] = (int) $this->id;

        $stmt = self::pdo()->prepare(
            'UPDATE user_configs
             SET name = :name,
                 category = :category,
                 target_fps = :target_fps,
                 resolution = :resolution,
                 graphics_quality = :graphics_quality,
                 launch_options = :launch_options,
                 description = :description
             WHERE id = :id'
        );

        return $stmt->execute($payload);
    }

    public function delete(): bool
    {
        $stmt = self::pdo()->prepare('DELETE FROM user_configs WHERE id = :id');

        return $stmt->execute(['id' => (int) $this->id]);
    }

    public static function normalizeSort(string $sort): string
    {
        return in_array($sort, ['created', 'name', 'fps'], true) ? $sort : 'created';
    }

    private static function orderBy(string $sort): string
    {
        return match (self::normalizeSort($sort)) {
            'name' => 'name ASC, created_at DESC',
            'fps' => 'target_fps ASC, name ASC',
            default => 'created_at DESC, id DESC',
        };
    }

    /** @param array<string, string> $data */
    private static function payload(array $data): array
    {
        return [
            'name' => trim($data['name'] ?? ''),
            'category' => trim($data['category'] ?? ''),
            'target_fps' => (int) ($data['target_fps'] ?? 0),
            'resolution' => trim($data['resolution'] ?? ''),
            'graphics_quality' => trim($data['graphics_quality'] ?? ''),
            'launch_options' => trim($data['launch_options'] ?? ''),
            'description' => trim($data['description'] ?? ''),
        ];
    }
}
