<?php

namespace App\Models;

use App\Core\Model;

final class ForumBalasan extends Model
{
    protected string $table = 'forum_balasan';

    public function forTopik(int $topikId): array
    {
        return $this->query(
            "SELECT fb.*, u.nama_lengkap AS penulis, u.role AS penulis_role
             FROM forum_balasan fb
             JOIN users u ON u.id = fb.dibuat_oleh
             WHERE fb.topik_id = ?
             ORDER BY fb.created_at ASC",
            [$topikId]
        )->fetchAll();
    }

    public function create(array $d): int
    {
        $this->query(
            "INSERT INTO forum_balasan (topik_id, parent_id, dibuat_oleh, isi)
             VALUES (?, ?, ?, ?)",
            [$d['topik_id'], $d['parent_id'], $d['dibuat_oleh'], $d['isi']]
        );
        return (int) $this->db->lastInsertId();
    }
}
