<?php

namespace App\Models;

use App\Core\Model;

final class User extends Model
{
    protected string $table = 'users';

    public function findByLogin(string $login): ?array
    {
        $row = $this->query(
            "SELECT * FROM {$this->table} WHERE email = ? OR username = ? LIMIT 1",
            [$login, $login]
        )->fetch();
        return $row === false ? null : $row;
    }

    public function findByEmail(string $email): ?array
    {
        $row = $this->query(
            "SELECT * FROM {$this->table} WHERE email = ? LIMIT 1",
            [$email]
        )->fetch();
        return $row === false ? null : $row;
    }

    public function incrementFailedAttempts(int $id): void
    {
        $this->query(
            "UPDATE {$this->table}
             SET failed_login_attempts = failed_login_attempts + 1,
                 locked_until = IF(failed_login_attempts + 1 >= 5, DATE_ADD(NOW(), INTERVAL 15 MINUTE), locked_until)
             WHERE id = ?",
            [$id]
        );
    }

    public function resetFailedAttempts(int $id): void
    {
        $this->query(
            "UPDATE {$this->table}
             SET failed_login_attempts = 0, locked_until = NULL, last_login_at = NOW()
             WHERE id = ?",
            [$id]
        );
    }

    public function updatePassword(int $id, string $hash): void
    {
        $this->query(
            "UPDATE {$this->table} SET password_hash = ?, password_changed_at = NOW() WHERE id = ?",
            [$hash, $id]
        );
    }

    public function set2fa(int $id, bool $enabled): void
    {
        $this->query(
            "UPDATE {$this->table} SET two_factor_enabled = ? WHERE id = ?",
            [$enabled ? 1 : 0, $id]
        );
    }
}
