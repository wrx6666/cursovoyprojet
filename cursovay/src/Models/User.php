<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Str;

final class User extends Model
{
    protected static string $table = 'users';

    /** @return list<self> */
    public static function allLatest(): array
    {
        $stmt = self::pdo()->query('SELECT * FROM users ORDER BY created_at DESC, id DESC LIMIT 20');

        $items = [];
        foreach ($stmt->fetchAll() as $row) {
            $items[] = new self($row);
        }

        return $items;
    }

    public static function countAll(): int
    {
        return (int) self::pdo()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public function isAdmin(): bool
    {
        return (bool) ($this->is_admin ?? false);
    }

    public static function findByEmail(string $email): ?self
    {
        $stmt = self::pdo()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => Str::lower(trim($email))]);
        $row = $stmt->fetch();

        return $row ? new self($row) : null;
    }

    public static function findByNickname(string $nickname): ?self
    {
        $stmt = self::pdo()->prepare('SELECT * FROM users WHERE nickname = :nickname LIMIT 1');
        $stmt->execute(['nickname' => trim($nickname)]);
        $row = $stmt->fetch();

        return $row ? new self($row) : null;
    }

    public static function create(string $email, string $password, string $nickname): ?self
    {
        $email = Str::lower(trim($email));
        $nickname = trim($nickname);
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = self::pdo()->prepare(
            'INSERT INTO users (email, password_hash, nickname) VALUES (:email, :hash, :nickname)'
        );
        $ok = $stmt->execute([
            'email' => $email,
            'hash' => $hash,
            'nickname' => $nickname,
        ]);

        if (!$ok) {
            return null;
        }

        return self::findById((int) self::pdo()->lastInsertId());
    }

    public function verifyPassword(string $password): bool
    {
        $hash = $this->password_hash ?? '';

        return is_string($hash) && $hash !== '' && password_verify($password, $hash);
    }

    public function updatePassword(string $newPassword): bool
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = self::pdo()->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');

        return $stmt->execute(['hash' => $hash, 'id' => (int) $this->id]);
    }

    public function bindDevice(string $deviceId): bool
    {
        $stmt = self::pdo()->prepare('UPDATE users SET device_id = :device WHERE id = :id');

        return $stmt->execute(['device' => $deviceId, 'id' => (int) $this->id]);
    }

    public function resetDevice(): bool
    {
        $stmt = self::pdo()->prepare('UPDATE users SET device_id = NULL WHERE id = :id');

        return $stmt->execute(['id' => (int) $this->id]);
    }
}
