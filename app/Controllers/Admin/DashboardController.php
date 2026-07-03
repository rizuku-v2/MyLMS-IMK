<?php

namespace App\Controllers\Admin;

use App\Core\Controller;

final class DashboardController extends Controller
{
    public function index(): void
    {
        $pengguna = $this->model('Pengguna');
        $stats = $pengguna->stats();
        $all = $pengguna->list();
        $recent = array_slice($all, 0, 8);
        // Kandidat impersonasi: hanya dosen & mahasiswa yang aktif.
        $impersonatable = array_values(array_filter($all, static function (array $u): bool {
            return $u['role'] !== 'admin' && (int) $u['is_active'] === 1;
        }));

        $this->view('admin.dashboard', [
            'title' => 'Dashboard Admin - MyLMS',
            'stats' => $stats,
            'recent' => $recent,
            'impersonatable' => $impersonatable,
        ]);
    }
}
