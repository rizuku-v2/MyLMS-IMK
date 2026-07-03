<?php

namespace App\Controllers\Dosen;

use App\Core\Auth;
use App\Core\Controller;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $uid = (int) Auth::id();
        $kelas = $this->model('Kelas')->forDosen($uid);

        $totalMahasiswa = 0;
        foreach ($kelas as $k) {
            $totalMahasiswa += (int) ($k['jml_mahasiswa'] ?? 0);
        }

        $this->view('dosen.dashboard', [
            'title' => 'Dashboard Dosen - MyLMS',
            'kelas' => $kelas,
            'totalKelas' => count($kelas),
            'totalMahasiswa' => $totalMahasiswa,
        ]);
    }
}
