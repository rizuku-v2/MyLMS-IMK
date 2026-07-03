<?php
$title = $title ?? 'Pengaturan Akun - MyLMS';
$twofa = (int) ($user['two_factor_enabled'] ?? 0) === 1;
?>
<?php require __DIR__ . '/../partials/topnav.php'; ?>
<div class="container settings-page">
    <?php require __DIR__ . '/../partials/flash.php'; ?>
    <div class="breadcrumb"><a href="<?= base_url(ltrim(\App\Core\Auth::homeForRole(), '/')) ?>">Beranda</a><span class="sep">&rsaquo;</span>Pengaturan</div>
    <div class="section-head"><div><h1>Pengaturan Akun</h1><p class="page-sub">Kelola keamanan, notifikasi, dan preferensi akunmu.</p></div></div>
    <div class="settings-grid">
        <div class="card">
            <div class="card-title"><i class="fa fa-lock"></i> Ubah Kata Sandi</div>
            <form method="post" action="<?= base_url('pengaturan/password') ?>" class="stack-form">
                <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                <div class="field"><label>Kata sandi lama</label><input type="password" name="current_password" required></div>
                <div class="field"><label>Kata sandi baru</label><input type="password" name="new_password" minlength="8" required></div>
                <div class="field"><label>Konfirmasi kata sandi baru</label><input type="password" name="confirm_password" minlength="8" required></div>
                <button type="submit">Simpan Kata Sandi</button>
            </form>
        </div>
        <div class="card">
            <div class="card-title"><i class="fa fa-sliders"></i> Preferensi</div>
            <form method="post" action="<?= base_url('pengaturan/notifikasi') ?>" class="setting-row linkable setting-form-row">
                <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                <span class="sr-icon"><i class="fa fa-bell-o"></i></span><span class="sr-text"><b>Notifikasi</b><span>Email &amp; push <?= $notifPref ? 'aktif' : 'nonaktif' ?></span></span>
                <label class="switch sr-right"><input type="checkbox" name="enabled" value="1" <?= $notifPref ? 'checked' : '' ?> onchange="this.form.submit()"><span class="track"></span></label>
            </form>
            <form method="post" action="<?= base_url('pengaturan/2fa') ?>" class="setting-row linkable setting-form-row">
                <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                <span class="sr-icon"><i class="fa fa-shield"></i></span><span class="sr-text"><b>Keamanan 2FA</b><span>Tingkatkan keamanan akun</span></span>
                <label class="switch sr-right"><input type="checkbox" name="enabled" value="1" <?= $twofa ? 'checked' : '' ?> onchange="this.form.submit()"><span class="track"></span></label>
            </form>
            <a class="setting-row linkable" href="<?= base_url(ltrim(\App\Core\Auth::homeForRole(), '/')) ?>">
                <span class="sr-icon"><i class="fa fa-home"></i></span><span class="sr-text"><b>Kembali ke Beranda</b><span>Lanjutkan aktivitas di MyLMS</span></span><span class="sr-right">&rsaquo;</span>
            </a>
            <form method="post" action="<?= base_url('logout') ?>" class="setting-row linkable setting-form-row logout-row">
                <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                <span class="sr-icon"><i class="fa fa-sign-out"></i></span>
                <span class="sr-text"><b>Keluar</b><span>Akhiri sesi dan keluar dari akun</span></span>
                <button type="submit" class="sr-right btn-logout">Keluar</button>
            </form>
        </div>
    </div>
</div>
