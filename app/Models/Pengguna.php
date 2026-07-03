<?php

namespace App\Models;

use App\Core\Model;

final class Pengguna extends Model
{
    protected string $table = 'users';

    public function list(?string $role = null, string $q = ''): array
    {
        $sql = "SELECT id, email, username, role, nama_lengkap, no_telepon, is_active, created_at
                FROM users WHERE 1=1";
        $params = [];
        if ($role !== null && $role !== '') {
            $sql .= " AND role = ?";
            $params[] = $role;
        }
        if ($q !== '') {
            $sql .= " AND (nama_lengkap LIKE ? OR email LIKE ? OR username LIKE ?)";
            $like = '%' . $q . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        $sql .= " ORDER BY role ASC, nama_lengkap ASC";
        return $this->query($sql, $params)->fetchAll();
    }

    public function findUser(int $id): ?array
    {
        $row = $this->query("SELECT * FROM users WHERE id = ? LIMIT 1", [$id])->fetch();
        return $row === false ? null : $row;
    }

    public function emailUsed(string $email, int $exceptId = 0): bool
    {
        $row = $this->query(
            "SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1",
            [$email, $exceptId]
        )->fetch();
        return $row !== false;
    }

    public function usernameUsed(string $username, int $exceptId = 0): bool
    {
        $row = $this->query(
            "SELECT id FROM users WHERE username = ? AND id <> ? LIMIT 1",
            [$username, $exceptId]
        )->fetch();
        return $row !== false;
    }

    public function createUser(array $d): int
    {
        $this->query(
            "INSERT INTO users (email, username, password_hash, role, nama_lengkap, no_telepon, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $d['email'], $d['username'], $d['password_hash'], $d['role'],
                $d['nama_lengkap'], $d['no_telepon'], $d['is_active'],
            ]
        );
        return (int) $this->db->lastInsertId();
    }

    public function updateUser(int $id, array $d): void
    {
        $this->query(
            "UPDATE users SET email = ?, username = ?, role = ?, nama_lengkap = ?,
                    no_telepon = ?, is_active = ? WHERE id = ?",
            [
                $d['email'], $d['username'], $d['role'], $d['nama_lengkap'],
                $d['no_telepon'], $d['is_active'], $id,
            ]
        );
    }

    public function setActive(int $id, bool $active): void
    {
        $this->query("UPDATE users SET is_active = ? WHERE id = ?", [$active ? 1 : 0, $id]);
    }

    public function setPassword(int $id, string $hash): void
    {
        $this->query("UPDATE users SET password_hash = ? WHERE id = ?", [$hash, $id]);
    }

    public function stats(): array
    {
        $one = function (string $sql): int {
            $row = $this->query($sql)->fetch();
            return (int) ($row['n'] ?? 0);
        };
        return [
            'users' => $one("SELECT COUNT(*) AS n FROM users"),
            'admin' => $one("SELECT COUNT(*) AS n FROM users WHERE role = 'admin'"),
            'dosen' => $one("SELECT COUNT(*) AS n FROM users WHERE role = 'dosen'"),
            'mahasiswa' => $one("SELECT COUNT(*) AS n FROM users WHERE role = 'mahasiswa'"),
            'nonaktif' => $one("SELECT COUNT(*) AS n FROM users WHERE is_active = 0"),
            'mata_kuliah' => $one("SELECT COUNT(*) AS n FROM mata_kuliah"),
            'kelas' => $one("SELECT COUNT(*) AS n FROM kelas"),
            'tugas' => $one("SELECT COUNT(*) AS n FROM tugas"),
            'pengumpulan' => $one("SELECT COUNT(*) AS n FROM tugas_pengumpulan"),
        ];
    }
}
