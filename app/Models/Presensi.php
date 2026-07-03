<?php

namespace App\Models;

use App\Core\Model;

final class Presensi extends Model
{
    protected string $table = 'presensi';

    public function mapForMahasiswaKelas(int $kelasId, int $mahasiswaId): array
    {
        $rows = $this->query(
            "SELECT pr.* FROM presensi pr
             JOIN pertemuan p ON p.id = pr.pertemuan_id
             WHERE p.kelas_id = ? AND pr.mahasiswa_id = ?",
            [$kelasId, $mahasiswaId]
        )->fetchAll();

        $map = [];
        foreach ($rows as $row) $map[(int) $row['pertemuan_id']] = $row;
        return $map;
    }

    public function historyForMahasiswa(int $mahasiswaId): array
    {
        return $this->query(
            "SELECT p.id AS pertemuan_id, p.kelas_id, p.urutan, p.judul, p.tanggal,
                    p.jam_mulai, p.jam_selesai, p.ruang, p.presensi_buka, p.presensi_tutup,
                    mk.nama AS mk_nama, k.nama_kelas,
                    COALESCE(pr.status, 'belum') AS status, pr.waktu_absen
             FROM kelas_mahasiswa km
             JOIN kelas k ON k.id = km.kelas_id
             JOIN mata_kuliah mk ON mk.id = k.mata_kuliah_id
             JOIN pertemuan p ON p.kelas_id = k.id AND p.is_published = 1
             LEFT JOIN presensi pr ON pr.pertemuan_id = p.id AND pr.mahasiswa_id = km.mahasiswa_id
             WHERE km.mahasiswa_id = ? AND km.status = 'aktif'
             ORDER BY p.tanggal DESC, p.jam_mulai DESC, mk.nama ASC",
            [$mahasiswaId]
        )->fetchAll();
    }

    public function recordHadir(int $pertemuanId, int $mahasiswaId): void
    {
        $this->query(
            "INSERT INTO presensi (pertemuan_id, mahasiswa_id, status, waktu_absen)
             VALUES (?, ?, 'hadir', NOW())
             ON DUPLICATE KEY UPDATE status = 'hadir', waktu_absen = NOW()",
            [$pertemuanId, $mahasiswaId]
        );
    }

    public function rosterForPertemuan(int $pertemuanId, int $kelasId): array
    {
        return $this->query(
            "SELECT u.id AS mahasiswa_id, u.nama_lengkap, mp.nim, pr.status
             FROM kelas_mahasiswa km
             JOIN users u ON u.id = km.mahasiswa_id
             LEFT JOIN mahasiswa_profiles mp ON mp.user_id = u.id
             LEFT JOIN presensi pr ON pr.pertemuan_id = ? AND pr.mahasiswa_id = u.id
             WHERE km.kelas_id = ? AND km.status = 'aktif'
             ORDER BY u.nama_lengkap ASC",
            [$pertemuanId, $kelasId]
        )->fetchAll();
    }

    public function setStatus(int $pertemuanId, int $mahasiswaId, string $status): void
    {
        $this->query(
            "INSERT INTO presensi (pertemuan_id, mahasiswa_id, status, waktu_absen)
             VALUES (?, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE status = VALUES(status), waktu_absen = NOW()",
            [$pertemuanId, $mahasiswaId, $status]
        );
    }
}
