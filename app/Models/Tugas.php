<?php

namespace App\Models;

use App\Core\Model;

final class Tugas extends Model
{
    protected string $table = 'tugas';

    public function forKelas(int $kelasId): array
    {
        return $this->query(
            "SELECT * FROM tugas
             WHERE kelas_id = ? AND is_published = 1
             ORDER BY COALESCE(deadline, '9999-12-31') ASC, created_at DESC",
            [$kelasId]
        )->fetchAll();
    }

    public function forKelasAll(int $kelasId): array
    {
        return $this->query(
            "SELECT * FROM tugas
             WHERE kelas_id = ?
             ORDER BY COALESCE(deadline, '9999-12-31') ASC, created_at DESC",
            [$kelasId]
        )->fetchAll();
    }

    public function forMahasiswa(int $mahasiswaId): array
    {
        return $this->query(
            "SELECT t.*, mk.nama AS mk_nama, k.nama_kelas,
                    sub.status AS sub_status, sub.nilai, sub.submitted_at
             FROM tugas t
             JOIN kelas k ON k.id = t.kelas_id
             JOIN mata_kuliah mk ON mk.id = k.mata_kuliah_id
             JOIN kelas_mahasiswa km ON km.kelas_id = k.id
                  AND km.status = 'aktif' AND km.mahasiswa_id = ?
             LEFT JOIN tugas_pengumpulan sub ON sub.tugas_id = t.id
                  AND sub.mahasiswa_id = ?
             WHERE t.is_published = 1
             ORDER BY COALESCE(t.deadline, '9999-12-31') ASC",
            [$mahasiswaId, $mahasiswaId]
        )->fetchAll();
    }

    public function findForMahasiswa(int $tugasId, int $mahasiswaId): ?array
    {
        $row = $this->query(
            "SELECT t.*, mk.nama AS mk_nama, k.nama_kelas
             FROM tugas t
             JOIN kelas k ON k.id = t.kelas_id
             JOIN mata_kuliah mk ON mk.id = k.mata_kuliah_id
             JOIN kelas_mahasiswa km ON km.kelas_id = k.id AND km.status = 'aktif'
             WHERE t.id = ? AND km.mahasiswa_id = ? AND t.is_published = 1
             LIMIT 1",
            [$tugasId, $mahasiswaId]
        )->fetch();
        return $row === false ? null : $row;
    }

    public function findForDosen(int $tugasId, int $dosenId): ?array
    {
        $row = $this->query(
            "SELECT t.*, mk.nama AS mk_nama, k.nama_kelas
             FROM tugas t
             JOIN kelas k ON k.id = t.kelas_id
             JOIN mata_kuliah mk ON mk.id = k.mata_kuliah_id
             WHERE t.id = ? AND k.dosen_id = ? LIMIT 1",
            [$tugasId, $dosenId]
        )->fetch();
        return $row === false ? null : $row;
    }

    public function create(array $d): int
    {
        $this->query(
            "INSERT INTO tugas
                (kelas_id, pertemuan_id, dibuat_oleh, judul, instruksi, bobot,
                 format_berkas, tipe, skala_min, skala_max, deadline, is_published)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $d['kelas_id'], $d['pertemuan_id'], $d['dibuat_oleh'], $d['judul'],
                $d['instruksi'], $d['bobot'], $d['format_berkas'], $d['tipe'],
                $d['skala_min'], $d['skala_max'], $d['deadline'], $d['is_published'],
            ]
        );
        return (int) $this->db->lastInsertId();
    }
}
