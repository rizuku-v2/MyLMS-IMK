<?php
/* Ikon kanan navbar: notifikasi, pengaturan, avatar. Keluar dipindah ke sidebar/pengaturan. */
$__nama = (string) (\App\Core\Session::get('nama') ?? '');
$__inisial = $__nama !== '' ? strtoupper(mb_substr($__nama, 0, 1)) : 'U';
$__role = (string) (\App\Core\Auth::role() ?? 'mahasiswa');
$__avatarUrl = $__role === 'mahasiswa' ? base_url('mahasiswa/profil') : base_url('pengaturan');
?>
<div class="nav-right">
    <a class="icon-btn" href="<?= base_url('notifikasi') ?>" title="Notifikasi" aria-label="Notifikasi">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <?php if (($unreadNotif ?? 0) > 0): ?><span class="dot"><?= (int) $unreadNotif ?></span><?php endif; ?>
    </a>
    <a class="icon-btn" href="<?= base_url('pengaturan') ?>" title="Pengaturan" aria-label="Pengaturan">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
    </a>
    <a class="avatar" href="<?= $__avatarUrl ?>" title="<?= e($__nama) ?>"><?= e($__inisial) ?></a>
</div>
