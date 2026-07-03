<?php

namespace App\Controllers\Mahasiswa;

use App\Core\Auth;
use App\Core\Controller;

final class KelasController extends Controller
{
    public function index(): void
    {
        $uid = (int) Auth::id();
        $kelas = $this->model('Kelas')->forMahasiswa($uid);

        // Tandai kelas yang punya tugas belum dikumpulkan (badge "Urgent Tugas").
        $tugas = $this->model('Tugas')->forMahasiswa($uid);
        $urgentIds = [];
        foreach ($tugas as $t) {
            $st = $t['sub_status'] ?? '';
            if ($st === '' || $st === 'belum') {
                $urgentIds[] = (int) $t['kelas_id'];
            }
        }

        $this->view('mahasiswa.kelas.index', [
            'title' => 'Kelasku - MyLMS',
            'kelas' => $kelas,
            'urgentIds' => array_values(array_unique($urgentIds)),
        ]);
    }

    public function show(): void
    {
        $uid = (int) Auth::id();
        $kelasId = (int) ($_GET['id'] ?? 0);

        $kelas = $this->model('Kelas')->findForMahasiswa($kelasId, $uid);
        if ($kelas === null) {
            $this->notFound();
            return;
        }

        $pertemuan = $this->model('Pertemuan')->forKelas($kelasId);
        $materi = $this->model('Materi')->forKelas($kelasId);
        $presensi = $this->model('Presensi')->mapForMahasiswaKelas($kelasId, $uid);

        $materiByPertemuan = [];
        foreach ($materi as $m) {
            $materiByPertemuan[(int) $m['pertemuan_id']][] = $m;
        }

        $this->view('mahasiswa.kelas.show', [
            'title' => $kelas['mk_nama'] . ' - MyLMS',
            'kelas' => $kelas,
            'pertemuan' => $pertemuan,
            'materiByPertemuan' => $materiByPertemuan,
            'presensi' => $presensi,
        ]);
    }

    public function tugas(): void
    {
        $uid = (int) Auth::id();
        $kelasId = (int) ($_GET['id'] ?? 0);

        $kelas = $this->model('Kelas')->findForMahasiswa($kelasId, $uid);
        if ($kelas === null) {
            $this->notFound();
            return;
        }

        $all = $this->model('Tugas')->forMahasiswa($uid);
        $tugas = array_values(array_filter($all, static fn(array $t): bool => (int) $t['kelas_id'] === $kelasId));

        $this->view('mahasiswa.kelas.tugas', [
            'title' => 'Tugas ' . $kelas['mk_nama'] . ' - MyLMS',
            'kelas' => $kelas,
            'tugas' => $tugas,
        ]);
    }

    public function pertemuan(): void
    {
        $uid = (int) Auth::id();
        $pertemuanId = (int) ($_GET['id'] ?? 0);

        $pertemuan = $this->model('Pertemuan')->findForMahasiswa($pertemuanId, $uid);
        if ($pertemuan === null) {
            $this->notFound();
            return;
        }
        $kelasId = (int) $pertemuan['kelas_id'];

        $kelas = $this->model('Kelas')->findForMahasiswa($kelasId, $uid);
        if ($kelas === null) {
            $this->notFound();
            return;
        }

        $materiAll = $this->model('Materi')->forKelas($kelasId);
        $materi = array_values(array_filter($materiAll, static fn(array $m): bool => (int) $m['pertemuan_id'] === $pertemuanId));

        $tugasAll = $this->model('Tugas')->forMahasiswa($uid);
        $tugasPert = null;
        foreach ($tugasAll as $t) {
            if ((int) ($t['pertemuan_id'] ?? 0) === $pertemuanId) {
                $tugasPert = $t;
                break;
            }
        }

        $this->view('mahasiswa.pertemuan.show', [
            'title' => $pertemuan['judul'] . ' - MyLMS',
            'kelas' => $kelas,
            'pertemuan' => $pertemuan,
            'materi' => $materi,
            'tugasPert' => $tugasPert,
        ]);
    }
}
