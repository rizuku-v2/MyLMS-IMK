<?php

namespace App\Models;

use App\Core\Model;

final class Pertemuan extends Model
{
    protected string $table = 'pertemuan';

    public function forKelas(int $kelasId, bool $includeUnpublished = false): array
    {
        $filter = $includeUnpublished ? '' : ' AND is_published = 1';
        return $this->query(
            "SELECT * FROM pertemuan
             WHERE kelas_id = ?{$filter}
             ORDER BY urutan ASC",
            [$kelasId]
        )->fetchAll();
    }

    public function findForMahasiswa(int $pertemuanId, int $mahasiswaId): ?array
    {
        $row = $this->query(
            "SELECT p.* FROM pertemuan p
             JOIN kelas_mahasiswa km ON km.kelas_id = p.kelas_id AND km.status = 'aktif'
             WHERE p.id = ? AND km.mahasiswa_id = ? LIMIT 1",
            [$pertemuanId, $mahasiswaId]
        )->fetch();
        return $row === false ? null : $row;
    }

    public function findForDosen(int $pertemuanId, int $dosenId): ?array
    {
        $row = $this->query(
            "SELECT p.* FROM pertemuan p
             JOIN kelas k ON k.id = p.kelas_id
             WHERE p.id = ? AND k.dosen_id = ? LIMIT 1",
            [$pertemuanId, $dosenId]
        )->fetch();
        return $row === false ? null : $row;
    }

    public function nextUrutan(int $kelasId): int
    {
        $row = $this->query(
            "SELECT COALESCE(MAX(urutan), 0) + 1 AS n FROM pertemuan WHERE kelas_id = ?",
            [$kelasId]
        )->fetch();
        return (int) ($row['n'] ?? 1);
    }

    public function create(array $d): int
    {
        $this->query(
            "INSERT INTO pertemuan
                (kelas_id, urutan, judul, deskripsi, tanggal, jam_mulai, jam_selesai,
                 ruang, presensi_buka, presensi_tutup, is_published)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $d['kelas_id'], $d['urutan'], $d['judul'], $d['deskripsi'], $d['tanggal'],
                $d['jam_mulai'], $d['jam_selesai'], $d['ruang'], $d['presensi_buka'],
                $d['presensi_tutup'], $d['is_published'],
            ]
        );
        return (int) $this->db->lastInsertId();
    }
}
