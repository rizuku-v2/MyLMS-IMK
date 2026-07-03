<?php

namespace App\Controllers\Mahasiswa;

use App\Core\Auth;
use App\Core\Controller;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $uid = (int) Auth::id();
        $kelas = $this->model('Kelas')->forMahasiswa($uid);
        $tugas = $this->model('Tugas')->forMahasiswa($uid);

        $belum = array_values(array_filter($tugas, static function (array $t): bool {
            $status = $t['sub_status'] ?? '';
            return $status === '' || $status === 'belum';
        }));

        $this->view('mahasiswa.dashboard', [
            'title' => 'Dashboard Mahasiswa - MyLMS',
            'kelas' => $kelas,
            'tugasBelum' => array_slice($belum, 0, 5),
            'totalKelas' => count($kelas),
            'totalTugasBelum' => count($belum),
        ]);
    }
}
