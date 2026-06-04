<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Str;

final class Article extends Model
{
    protected static string $table = 'articles';

    /** @return list<self> */
    public static function allLatest(): array
    {
        $stmt = self::pdo()->query('SELECT * FROM articles ORDER BY created_at DESC, id DESC');

        $items = [];
        foreach ($stmt->fetchAll() as $row) {
            $items[] = new self($row);
        }

        return $items;
    }

    public static function countAll(): int
    {
        return (int) self::pdo()->query('SELECT COUNT(*) FROM articles')->fetchColumn();
    }

    /** @return list<Article> */
    public static function findByType(string $type): array
    {
        $sql = 'SELECT * FROM articles WHERE type = :type ORDER BY created_at DESC';
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute(['type' => $type]);

        $items = [];
        foreach ($stmt->fetchAll() as $row) {
            $items[] = new self($row);
        }

        return $items;
    }

    /** @param array<string, string> $data */
    public static function createFromForm(array $data, int $userId): bool
    {
        $stmt = self::pdo()->prepare(
            'INSERT INTO articles (user_id, type, title, slug, excerpt, content)
             VALUES (:user_id, :type, :title, :slug, :excerpt, :content)'
        );

        return $stmt->execute(self::payload($data, $userId));
    }

    /** @param array<string, string> $data */
    public function updateFromForm(array $data): bool
    {
        $payload = self::payload($data, (int) $this->user_id);
        $payload['id'] = (int) $this->id;

        $stmt = self::pdo()->prepare(
            'UPDATE articles
             SET type = :type,
                 title = :title,
                 slug = :slug,
                 excerpt = :excerpt,
                 content = :content
             WHERE id = :id'
        );

        unset($payload['user_id']);

        return $stmt->execute($payload);
    }

    public function delete(): bool
    {
        $stmt = self::pdo()->prepare('DELETE FROM articles WHERE id = :id');

        return $stmt->execute(['id' => (int) $this->id]);
    }

    public function excerptText(int $max = 180): string
    {
        $excerpt = trim((string) $this->excerpt);
        if ($excerpt !== '') {
            return Str::excerpt($excerpt, $max);
        }

        return Str::excerpt(trim((string) $this->content), $max);
    }

    public function readingMinutes(): int
    {
        $text = trim(strip_tags((string) $this->content));
        if ($text === '') {
            return 1;
        }

        $words = preg_split('/\s+/u', $text) ?: [];

        return max(1, (int) ceil(count($words) / 180));
    }

    /** @param array<string, string> $data @return array<string, mixed> */
    private static function payload(array $data, int $userId): array
    {
        $title = trim($data['title'] ?? '');
        $slug = trim($data['slug'] ?? '');

        if ($slug === '') {
            $slug = Str::lower((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $title));
            $slug = trim($slug, '-') ?: 'article';
        }

        return [
            'user_id' => $userId,
            'type' => trim($data['type'] ?? 'news') ?: 'news',
            'title' => $title,
            'slug' => $slug,
            'excerpt' => trim($data['excerpt'] ?? ''),
            'content' => trim($data['content'] ?? ''),
        ];
    }
}
