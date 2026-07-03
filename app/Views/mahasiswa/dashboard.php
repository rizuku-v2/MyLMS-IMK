<?php
$title = $title ?? 'Dashboard Mahasiswa - MyLMS';
$accents = ['acc-blue', 'acc-violet', 'acc-amber', 'acc-green', 'acc-cyan', 'acc-pink'];
?>
<?php require __DIR__ . '/partials/nav.php'; ?>
<div class="container">
    <?php require __DIR__ . '/partials/flash.php'; ?>
    <div class="section-head">
        <div>
            <h1>Halo, <?= e(\App\Core\Session::get('nama')) ?></h1>
            <p class="muted" style="margin:0">Selamat datang kembali di MyLMS.</p>
        </div>
    </div>

    <div class="attendance-banner">
        <span class="ab-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
        <span class="ab-text"><b>Presensi Otomatis</b><span>Geofencing aktif</span></span>
        <label class="switch"><input type="checkbox" checked disabled><span class="track"></span></label>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-num"><?= (int) ($totalKelas ?? 0) ?></span>
            <span class="stat-label">Kelas diikuti</span>
        </div>
        <div class="stat-card">
            <span class="stat-num"><?= (int) ($totalTugasBelum ?? 0) ?></span>
            <span class="stat-label">Tugas belum dikumpulkan</span>
        </div>
    </div>

    <div class="section-head"><h2 style="margin-top:0">Kelasku</h2><a class="btn-sm" href="<?= base_url('mahasiswa/kelas') ?>">Lihat semua</a></div>
    <?php if (empty($kelas)): ?>
        <p class="muted">Belum ada kelas yang diikuti.</p>
    <?php else: ?>
        <div class="course-grid">
            <?php foreach ($kelas as $i => $k): ?>
                <a class="course-card" href="<?= base_url('mahasiswa/kelas/show?id=' . (int) $k['id']) ?>">
                    <span class="accent <?= $accents[$i % count($accents)] ?>"></span>
                    <div class="cc-top">
                        <span class="cc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg></span>
                    </div>
                    <div class="cc-name"><?= e($k['mk_nama']) ?></div>
                    <div class="cc-lect"><?= e($k['dosen_nama']) ?></div>
                    <div class="cc-foot">
                        <span><span class="k">Ruang</span><?= e((string) ($k['ruang'] ?? '-')) ?></span>
                        <span><span class="k">Waktu</span><?= e(ucfirst((string) ($k['hari'] ?? '-'))) ?>, <?= e(substr((string) ($k['jam_mulai'] ?? ''), 0, 5)) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2>Tugas terdekat</h2>
    <?php if (empty($tugasBelum)): ?>
        <p class="muted">Tidak ada tugas yang menunggu. Mantap!</p>
    <?php else: ?>
        <ul class="tugas-list">
            <?php foreach ($tugasBelum as $t): ?>
                <li>
                    <a href="<?= base_url('mahasiswa/tugas/show?id=' . (int) $t['id']) ?>"><?= e($t['judul']) ?></a>
                    <span class="muted small"><?= e($t['mk_nama']) ?><?= !empty($t['deadline']) ? ' &middot; ' . e($t['deadline']) : '' ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
