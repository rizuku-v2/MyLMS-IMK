<?php
$title = $title ?? 'Profil Saya - MyLMS';
$nama = (string) ($profil['nama_lengkap'] ?? '');
$inisial = $nama !== '' ? strtoupper(mb_substr($nama, 0, 1)) : 'U';
$shareText = trim($nama . ' - ' . (string) ($profil['nim'] ?? '') . ' - ' . (string) ($profil['program_studi'] ?? ''));
?>
<?php require __DIR__ . '/partials/nav.php'; ?>
<div class="container">
    <?php require __DIR__ . '/partials/flash.php'; ?>
    <div class="breadcrumb"><a href="<?= base_url('mahasiswa/dashboard') ?>">Beranda</a><span class="sep">&rsaquo;</span>Profil</div>
    <?php if (empty($profil)): ?>
        <div class="empty-state"><div class="es-icon"><i class="fa fa-user-o"></i></div><h3>Data profil tidak ditemukan</h3><p>Hubungi admin akademik untuk melengkapi profil mahasiswa.</p></div>
    <?php else: ?>
        <div class="profile-hero">
            <div class="profile-photo"><?= e($inisial) ?></div>
            <div class="profile-id">
                <div class="pid-badges">
                    <?php if (!empty($profil['status_akademik'])): ?><span class="badge badge-aktif badge-dot">Hari ini <?= e((string) $profil['status_akademik']) ?></span><?php endif; ?>
                    <?php if (!empty($profil['semester'])): ?><span class="badge badge-tipe">Semester <?= e((string) $profil['semester']) ?></span><?php endif; ?>
                </div>
                <h1><?= e($nama) ?></h1>
                <div class="pid-meta">
                    <span>&#127891; <?= e((string) ($profil['nim'] ?? '-')) ?></span>
                    <span>&#128218; <?= e((string) ($profil['program_studi'] ?? '-')) ?></span>
                </div>
                <div class="pid-univ">&#127963; Universitas Indraprasta PGRI</div>
            </div>
            <div class="profile-side">
                <div class="profile-stats">
                    <div class="ps"><div class="k">Status Akademik</div><div class="v v-ok"><?= e((string) ($profil['status_akademik'] ?? '-')) ?></div><div class="s">Semester Ganjil</div></div>
                    <div class="ps"><div class="k">IP Kumulatif</div><div class="v"><?= e((string) ($profil['ip_kumulatif'] ?? '-')) ?> <span class="s-inline">/ 4.0</span></div></div>
                    <div class="ps"><div class="k">Total SKS</div><div class="v"><?= e((string) ($profil['total_sks'] ?? '-')) ?> <span class="s-inline">/ 144</span></div></div>
                </div>
                <div class="ktm-actions">
                    <div class="dropdown" data-dropdown>
                        <button type="button" class="btn-primary" data-dropdown-toggle><i class="fa fa-id-card-o"></i> Cetak KTM <i class="fa fa-angle-down"></i></button>
                        <div class="dropdown-menu" data-dropdown-menu>
                            <a href="<?= base_url('mahasiswa/ktm/pdf') ?>"><i class="fa fa-file-pdf-o"></i> Format PDF</a>
                            <a href="<?= base_url('mahasiswa/ktm/image') ?>" target="_blank"><i class="fa fa-file-image-o"></i> Format Gambar</a>
                        </div>
                    </div>
                    <button type="button" class="btn-ghost" data-share data-share-title="Profil Mahasiswa MyLMS" data-share-text="<?= e($shareText) ?>" data-share-url="<?= base_url('mahasiswa/profil') ?>"><i class="fa fa-share-alt"></i> Bagikan</button>
                </div>
            </div>
        </div>

        <div class="profile-cols">
            <div class="card">
                <div class="card-title">Informasi Pribadi <a class="card-title-link" href="<?= base_url('pengaturan') ?>">Ubah Data</a></div>
                <div class="info-grid">
                    <div><div class="k">Email Institusi</div><div class="v"><?= e((string) ($profil['email'] ?? '-')) ?> <span class="verified" title="Terverifikasi">&#10003;</span></div></div>
                    <div><div class="k">Nomor Telepon</div><div class="v"><?= e((string) ($profil['no_telepon'] ?? '-')) ?></div></div>
                    <div class="span-2"><div class="k">Alamat Domisili</div><div class="v"><?= e((string) ($profil['alamat'] ?? '-')) ?></div></div>
                    <div><div class="k">Tanggal Lahir</div><div class="v"><?= e((string) ($profil['tanggal_lahir'] ?? '-')) ?></div></div>
                    <div><div class="k">Jenis Kelamin</div><div class="v"><?= e((string) ($profil['jenis_kelamin'] ?? '-')) ?></div></div>
                </div>
            </div>
            <div class="card">
                <div class="card-title">Pengaturan Akun</div>
                <a class="setting-row linkable" href="<?= base_url('pengaturan') ?>"><span class="sr-icon"><i class="fa fa-lock"></i></span><span class="sr-text"><b>Ubah Kata Sandi</b><span>Kelola keamanan akunmu</span></span><span class="sr-right">&rsaquo;</span></a>
                <a class="setting-row linkable" href="<?= base_url('pengaturan') ?>"><span class="sr-icon"><i class="fa fa-bell-o"></i></span><span class="sr-text"><b>Notifikasi</b><span>Email &amp; push aktif</span></span><span class="sr-right pill-on">On</span></a>
                <a class="setting-row linkable" href="<?= base_url('pengaturan') ?>"><span class="sr-icon"><i class="fa fa-shield"></i></span><span class="sr-text"><b>Keamanan 2FA</b><span>Tingkatkan keamanan akun</span></span><span class="sr-right badge badge-belum">Off</span></a>
                <form method="post" action="<?= base_url('logout') ?>" class="setting-row linkable setting-form-row logout-row">
                    <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                    <span class="sr-icon"><i class="fa fa-sign-out"></i></span>
                    <span class="sr-text"><b>Keluar</b><span>Akhiri sesi dan kembali ke halaman masuk</span></span>
                    <button type="submit" class="sr-right btn-logout">Keluar</button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>
