<?php

namespace App\Models;

use App\Core\Model;

final class Kelas extends Model
{
    protected string $table = 'kelas';

    // ---------- Mahasiswa ----------
    public function forMahasiswa(int $mahasiswaId): array
    {
        return $this->query(
            "SELECT k.*, mk.kode AS mk_kode, mk.nama AS mk_nama, mk.sks,
                    d.nama_lengkap AS dosen_nama
             FROM kelas k
             JOIN kelas_mahasiswa km ON km.kelas_id = k.id AND km.status = 'aktif'
             JOIN mata_kuliah mk ON mk.id = k.mata_kuliah_id
             JOIN users d ON d.id = k.dosen_id
             WHERE km.mahasiswa_id = ?
             ORDER BY k.tahun_ajaran DESC, mk.nama ASC",
            [$mahasiswaId]
        )->fetchAll();
    }

    public function findForMahasiswa(int $kelasId, int $mahasiswaId): ?array
    {
        $row = $this->query(
            "SELECT k.*, mk.kode AS mk_kode, mk.nama AS mk_nama, mk.sks,
                    mk.deskripsi AS mk_deskripsi, d.nama_lengkap AS dosen_nama
             FROM kelas k
             JOIN kelas_mahasiswa km ON km.kelas_id = k.id AND km.status = 'aktif'
             JOIN mata_kuliah mk ON mk.id = k.mata_kuliah_id
             JOIN users d ON d.id = k.dosen_id
             WHERE k.id = ? AND km.mahasiswa_id = ? LIMIT 1",
            [$kelasId, $mahasiswaId]
        )->fetch();
        return $row === false ? null : $row;
    }

    // ---------- Dosen ----------
    public function forDosen(int $dosenId): array
    {
        return $this->query(
            "SELECT k.*, mk.kode AS mk_kode, mk.nama AS mk_nama, mk.sks,
                    (SELECT COUNT(*) FROM kelas_mahasiswa km
                       WHERE km.kelas_id = k.id AND km.status = 'aktif') AS jml_mahasiswa
             FROM kelas k
             JOIN mata_kuliah mk ON mk.id = k.mata_kuliah_id
             WHERE k.dosen_id = ?
             ORDER BY k.tahun_ajaran DESC, mk.nama ASC",
            [$dosenId]
        )->fetchAll();
    }

    public function findForDosen(int $kelasId, int $dosenId): ?array
    {
        $row = $this->query(
            "SELECT k.*, mk.kode AS mk_kode, mk.nama AS mk_nama, mk.sks,
                    mk.deskripsi AS mk_deskripsi
             FROM kelas k
             JOIN mata_kuliah mk ON mk.id = k.mata_kuliah_id
             WHERE k.id = ? AND k.dosen_id = ? LIMIT 1",
            [$kelasId, $dosenId]
        )->fetch();
        return $row === false ? null : $row;
    }

    public function studentsForKelas(int $kelasId): array
    {
        return $this->query(
            "SELECT u.id, u.nama_lengkap, mp.nim
             FROM kelas_mahasiswa km
             JOIN users u ON u.id = km.mahasiswa_id
             LEFT JOIN mahasiswa_profiles mp ON mp.user_id = u.id
             WHERE km.kelas_id = ? AND km.status = 'aktif'
             ORDER BY u.nama_lengkap ASC",
            [$kelasId]
        )->fetchAll();
    }

    // ---------- Bersama (forum, dll.) ----------
    public function findAccessible(int $kelasId, int $userId, string $role): ?array
    {
        if ($role === 'dosen') {
            return $this->findForDosen($kelasId, $userId);
        }
        if ($role === 'mahasiswa') {
            return $this->findForMahasiswa($kelasId, $userId);
        }
        return null;
    }
}
