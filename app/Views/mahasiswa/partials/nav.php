<?php
$unreadNotif = (new \App\Models\Notifikasi())->unreadCount((int) \App\Core\Auth::id());
$__uri = $_SERVER['REQUEST_URI'] ?? '';
$__has = fn(string $seg): bool => strpos($__uri, $seg) !== false;
?>
<nav class="topbar">
    <div class="topbar-inner">
        <a class="brand-sm" href="<?= base_url('mahasiswa/dashboard') ?>"><span class="brand-mark"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1 2.5 2.5 6 2.5s6-1.5 6-2.5v-5"/></svg></span><span class="brand-mylms">MyLMS</span></a>
        <div class="nav-links">
            <a class="<?= ($__has('mahasiswa/kelas') || $__has('mahasiswa/dashboard')) ? 'active' : '' ?>" href="<?= base_url('mahasiswa/kelas') ?>">Kelasku</a>
            <a class="<?= $__has('mahasiswa/presensi') ? 'active' : '' ?>" href="<?= base_url('mahasiswa/presensi') ?>">Presensi</a>
            <a class="<?= $__has('mahasiswa/tugas') ? 'active' : '' ?>" href="<?= base_url('mahasiswa/tugas') ?>">Tugas</a>
            <a class="<?= $__has('mahasiswa/profil') ? 'active' : '' ?>" href="<?= base_url('mahasiswa/profil') ?>">Profil</a>
        </div>
        <?php require __DIR__ . '/../../partials/topbar-icons.php'; ?>
    </div>
</nav>
