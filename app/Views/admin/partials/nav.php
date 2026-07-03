<?php
$unreadNotif = (new \App\Models\Notifikasi())->unreadCount((int) \App\Core\Auth::id());
$__uri = $_SERVER['REQUEST_URI'] ?? '';
$__is = fn(string $seg): string => strpos($__uri, $seg) !== false ? 'active' : '';
?>
<nav class="topbar">
    <div class="topbar-inner">
        <a class="brand-sm" href="<?= base_url('admin/dashboard') ?>"><span class="brand-mark"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1 2.5 2.5 6 2.5s6-1.5 6-2.5v-5"/></svg></span><span class="brand-mylms">MyLMS</span> <span class="role-pill">Admin</span></a>
        <div class="nav-links">
            <a class="<?= $__is('admin/dashboard') ?>" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
            <a class="<?= $__is('admin/users') ?>" href="<?= base_url('admin/users') ?>">Pengguna</a>
        </div>
        <?php require __DIR__ . '/../../partials/topbar-icons.php'; ?>
    </div>
</nav>
