<?php

namespace App\Controllers\Mahasiswa;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;

final class PresensiController extends Controller
{
    public function index(): void
    {
        $uid = (int) Auth::id();
        $rows = $this->model('Presensi')->historyForMahasiswa($uid);
        $now = time();
        $hadir = $izinSakit = $total = 0;
        $ongoing = null;
        $upcoming = null;
        $calDays = [];

        foreach ($rows as $r) {
            $total++;
            $status = (string) ($r['status'] ?? 'belum');
            if ($status === 'hadir') $hadir++;
            if ($status === 'izin' || $status === 'sakit') $izinSakit++;
            if (!empty($r['tanggal'])) $calDays[substr((string) $r['tanggal'], 0, 10)] = true;
            $buka = !empty($r['presensi_buka']) ? strtotime((string) $r['presensi_buka']) : null;
            $tutup = !empty($r['presensi_tutup']) ? strtotime((string) $r['presensi_tutup']) : null;
            if ($status === 'belum' && $buka && $tutup && $now >= $buka && $now <= $tutup && $ongoing === null) $ongoing = $r;
            if ($status === 'belum' && $buka && $now < $buka && ($upcoming === null || $buka < strtotime((string) $upcoming['presensi_buka']))) $upcoming = $r;
        }
        $pct = $total > 0 ? (int) round($hadir / $total * 100) : 0;

        $this->view('mahasiswa.presensi', [
            'title' => 'Presensi Mahasiswa - MyLMS',
            'rows' => $rows,
            'ongoing' => $ongoing,
            'upcoming' => $upcoming,
            'total' => $total,
            'hadir' => $hadir,
            'izinSakit' => $izinSakit,
            'pct' => $pct,
            'calDays' => $calDays,
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();

        $uid = (int) Auth::id();
        $pertemuanId = (int) ($_POST['pertemuan_id'] ?? 0);
        $kelasId = (int) ($_POST['kelas_id'] ?? 0);
        $redirectTo = (string) ($_POST['redirect'] ?? 'kelas');

        $pertemuan = $this->model('Pertemuan')->findForMahasiswa($pertemuanId, $uid);
        if ($pertemuan === null) {
            Session::flash('error', 'Pertemuan tidak ditemukan atau kamu tidak terdaftar di kelas ini.');
            $this->back($redirectTo, $kelasId);
            return;
        }

        $now = time();
        if (!empty($pertemuan['presensi_buka']) && $now < strtotime((string) $pertemuan['presensi_buka'])) {
            Session::flash('error', 'Presensi untuk pertemuan ini belum dibuka.');
            $this->back($redirectTo, $kelasId ?: (int) $pertemuan['kelas_id']);
            return;
        }
        if (!empty($pertemuan['presensi_tutup']) && $now > strtotime((string) $pertemuan['presensi_tutup'])) {
            Session::flash('error', 'Presensi untuk pertemuan ini sudah ditutup.');
            $this->back($redirectTo, $kelasId ?: (int) $pertemuan['kelas_id']);
            return;
        }

        $this->model('Presensi')->recordHadir($pertemuanId, $uid);
        Session::flash('success', 'Presensi berhasil dicatat. Status kamu: hadir.');
        $this->back($redirectTo, $kelasId ?: (int) $pertemuan['kelas_id']);
    }

    private function back(string $redirectTo, int $kelasId): void
    {
        if ($redirectTo === 'presensi') redirect(base_url('mahasiswa/presensi'));
        redirect(base_url('mahasiswa/kelas/show?id=' . $kelasId));
    }
}
