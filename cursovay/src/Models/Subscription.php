<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

final class Subscription extends Model
{
    protected static string $table = 'subscriptions';

    public static function findByUserId(int $userId): ?self
    {
        $stmt = self::pdo()->prepare('SELECT * FROM subscriptions WHERE user_id = :id LIMIT 1');
        $stmt->execute(['id' => $userId]);
        $row = $stmt->fetch();

        return $row ? new self($row) : null;
    }

    public static function createFree(int $userId): void
    {
        if (self::findByUserId($userId) !== null) {
            return;
        }

        $stmt = self::pdo()->prepare(
            'INSERT INTO subscriptions (user_id, plan, expires_at, auto_renew) VALUES (:id, :plan, NULL, 0)'
        );
        $stmt->execute(['id' => $userId, 'plan' => 'free']);
    }

    public static function ensureExists(int $userId): self
    {
        $sub = self::findByUserId($userId);
        if ($sub !== null) {
            return $sub;
        }

        self::createFree($userId);

        return self::findByUserId($userId) ?? new self([
            'user_id' => $userId,
            'plan' => 'free',
            'expires_at' => null,
            'auto_renew' => 0,
        ]);
    }

    public function setAutoRenew(bool $enabled): bool
    {
        $stmt = self::pdo()->prepare(
            'UPDATE subscriptions SET auto_renew = :flag WHERE user_id = :id'
        );

        return $stmt->execute([
            'flag' => $enabled ? 1 : 0,
            'id' => (int) $this->user_id,
        ]);
    }

    public function isPro(): bool
    {
        return $this->plan === 'pro';
    }

    public function isActive(): bool
    {
        if (!$this->isPro()) {
            return false;
        }

        if ($this->expires_at === null) {
            return true;
        }

        return strtotime((string) $this->expires_at) >= strtotime('today');
    }
}
