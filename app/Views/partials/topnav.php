<?php
// Navigasi bersama: pilih menu sesuai peran pengguna yang sedang login.
if (\App\Core\Auth::is('admin')) {
    require __DIR__ . '/../admin/partials/nav.php';
} elseif (\App\Core\Auth::is('dosen')) {
    require __DIR__ . '/../dosen/partials/nav.php';
} else {
    require __DIR__ . '/../mahasiswa/partials/nav.php';
}
