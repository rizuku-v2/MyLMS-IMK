<?php

namespace App\Models;

use App\Core\Model;

final class ForumTopik extends Model
{
    protected string $table = 'forum_topik';

    public function forKelas(int $kelasId): array
    {
        return $this->query(
            "SELECT ft.*, u.nama_lengkap AS penulis,
                    (SELECT COUNT(*) FROM forum_balasan fb WHERE fb.topik_id = ft.id) AS jml_balasan
             FROM forum_topik ft
             JOIN users u ON u.id = ft.dibuat_oleh
             WHERE ft.kelas_id = ?
             ORDER BY ft.created_at DESC",
            [$kelasId]
        )->fetchAll();
    }

    public function find(int|string $id): ?array
    {
        $row = $this->query(
            "SELECT ft.*, u.nama_lengkap AS penulis,
                    mk.nama AS mk_nama, k.nama_kelas
             FROM forum_topik ft
             JOIN users u ON u.id = ft.dibuat_oleh
             JOIN kelas k ON k.id = ft.kelas_id
             JOIN mata_kuliah mk ON mk.id = k.mata_kuliah_id
             WHERE ft.id = ? LIMIT 1",
            [(int) $id]
        )->fetch();
        return $row === false ? null : $row;
    }

    public function create(array $d): int
    {
        $this->query(
            "INSERT INTO forum_topik (kelas_id, pertemuan_id, dibuat_oleh, judul, isi, kategori)
             VALUES (?, ?, ?, ?, ?, ?)",
            [$d['kelas_id'], $d['pertemuan_id'], $d['dibuat_oleh'], $d['judul'], $d['isi'], $d['kategori']]
        );
        return (int) $this->db->lastInsertId();
    }
}
