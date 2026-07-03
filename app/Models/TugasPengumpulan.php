<?php

namespace App\Models;

use App\Core\Model;

final class TugasPengumpulan extends Model
{
    protected string $table = 'tugas_pengumpulan';

    public function forMahasiswa(int $tugasId, int $mahasiswaId): ?array
    {
        $row = $this->query(
            "SELECT * FROM tugas_pengumpulan
             WHERE tugas_id = ? AND mahasiswa_id = ? LIMIT 1",
            [$tugasId, $mahasiswaId]
        )->fetch();
        return $row === false ? null : $row;
    }

    /**
     * Daftar seluruh mahasiswa aktif pada kelas tugas ini beserta status
     * pengumpulannya (bila ada). Dipakai pada halaman penilaian dosen.
     */
    public function forTugas(int $tugasId): array
    {
        return $this->query(
            "SELECT u.id AS mahasiswa_id, u.nama_lengkap, mp.nim,
                    tp.status, tp.file_url, tp.nama_berkas, tp.nilai,
                    tp.feedback, tp.submitted_at
             FROM tugas t
             JOIN kelas_mahasiswa km ON km.kelas_id = t.kelas_id AND km.status = 'aktif'
             JOIN users u ON u.id = km.mahasiswa_id
             LEFT JOIN mahasiswa_profiles mp ON mp.user_id = u.id
             LEFT JOIN tugas_pengumpulan tp ON tp.tugas_id = t.id AND tp.mahasiswa_id = u.id
             WHERE t.id = ?
             ORDER BY u.nama_lengkap ASC",
            [$tugasId]
        )->fetchAll();
    }

    public function submit(
        int $tugasId,
        int $mahasiswaId,
        string $fileUrl,
        string $namaBerkas,
        int $ukuranKb,
        bool $terlambat
    ): void {
        $status = $terlambat ? 'terlambat' : 'terkumpul';
        $this->query(
            "INSERT INTO tugas_pengumpulan
                (tugas_id, mahasiswa_id, file_url, nama_berkas, ukuran_kb, submitted_at, status)
             VALUES (?, ?, ?, ?, ?, NOW(), ?)
             ON DUPLICATE KEY UPDATE
                file_url = VALUES(file_url),
                nama_berkas = VALUES(nama_berkas),
                ukuran_kb = VALUES(ukuran_kb),
                submitted_at = NOW(),
                status = VALUES(status)",
            [$tugasId, $mahasiswaId, $fileUrl, $namaBerkas, $ukuranKb, $status]
        );
    }

    public function grade(
        int $tugasId,
        int $mahasiswaId,
        float $nilai,
        ?string $feedback,
        int $dosenId
    ): void {
        $this->query(
            "INSERT INTO tugas_pengumpulan
                (tugas_id, mahasiswa_id, status, nilai, feedback, dinilai_oleh, dinilai_at)
             VALUES (?, ?, 'dinilai', ?, ?, ?, NOW())
             ON DUPLICATE KEY UPDATE
                status = 'dinilai',
                nilai = VALUES(nilai),
                feedback = VALUES(feedback),
                dinilai_oleh = VALUES(dinilai_oleh),
                dinilai_at = NOW()",
            [$tugasId, $mahasiswaId, $nilai, $feedback, $dosenId]
        );
    }
}
