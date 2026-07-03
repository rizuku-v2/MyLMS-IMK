<?php

namespace App\Controllers\Dosen;

use App\Core\Auth;
use App\Core\Controller;

final class KelasController extends Controller
{
    public function index(): void
    {
        $kelas = $this->model('Kelas')->forDosen((int) Auth::id());
        $this->view('dosen.kelas.index', [
            'title' => 'Kelas Saya - MyLMS',
            'kelas' => $kelas,
        ]);
    }

    public function show(): void
    {
        $uid = (int) Auth::id();
        $kelasId = (int) ($_GET['id'] ?? 0);

        $kelas = $this->model('Kelas')->findForDosen($kelasId, $uid);
        if ($kelas === null) {
            $this->notFound();
            return;
        }

        $pertemuan = $this->model('Pertemuan')->forKelas($kelasId, true);
        $materi = $this->model('Materi')->forKelas($kelasId);
        $tugas = $this->model('Tugas')->forKelasAll($kelasId);
        $mahasiswa = $this->model('Kelas')->studentsForKelas($kelasId);

        $materiByPertemuan = [];
        foreach ($materi as $m) {
            $materiByPertemuan[(int) $m['pertemuan_id']][] = $m;
        }

        $this->view('dosen.kelas.show', [
            'title' => $kelas['mk_nama'] . ' - MyLMS',
            'kelas' => $kelas,
            'pertemuan' => $pertemuan,
            'materiByPertemuan' => $materiByPertemuan,
            'tugas' => $tugas,
            'mahasiswa' => $mahasiswa,
        ]);
    }
}
