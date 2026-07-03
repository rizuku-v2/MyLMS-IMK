<?php

namespace App\Models;

use App\Core\Model;

final class Materi extends Model
{
    protected string $table = 'materi';

    public function forKelas(int $kelasId): array
    {
        return $this->query(
            "SELECT m.*, p.urutan AS pertemuan_urutan, p.judul AS pertemuan_judul
             FROM materi m
             JOIN pertemuan p ON p.id = m.pertemuan_id
             WHERE p.kelas_id = ?
             ORDER BY p.urutan ASC, m.created_at ASC",
            [$kelasId]
        )->fetchAll();
    }

    public function create(array $d): int
    {
        $this->query(
            "INSERT INTO materi (pertemuan_id, judul, tipe, file_url, uploaded_by)
             VALUES (?, ?, ?, ?, ?)",
            [$d['pertemuan_id'], $d['judul'], $d['tipe'], $d['file_url'], $d['uploaded_by']]
        );
        return (int) $this->db->lastInsertId();
    }
}
