<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

final class NotifikasiController extends Controller
{
    public function index(): void
    {
        $uid = (int) Auth::id();
        $notif = $this->model('Notifikasi');

        // Ambil dulu (termasuk status belum dibaca) lalu tandai sudah dibaca.
        $items = $notif->forUser($uid);
        $notif->markAllRead($uid);

        $this->view('notifikasi.index', [
            'title' => 'Notifikasi - MyLMS',
            'items' => $items,
        ]);
    }
}
