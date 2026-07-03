<?php require __DIR__ . '/partials/nav.php'; ?>
<div class="container">
    <?php require __DIR__ . '/partials/flash.php'; ?>
    <h1>Halo, <?= e((string) \App\Core\Session::get('nama')) ?></h1>
    <p class="muted">Panel pengelolaan kelas, materi, presensi, dan tugas.</p>

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-num"><?= (int) ($totalKelas ?? 0) ?></span>
            <span class="stat-label">Kelas diampu</span>
        </div>
        <div class="stat-card">
            <span class="stat-num"><?= (int) ($totalMahasiswa ?? 0) ?></span>
            <span class="stat-label">Total mahasiswa</span>
        </div>
    </div>

    <div class="quick-actions">
        <a class="btn-sm" href="<?= base_url('dosen/kelas') ?>">Kelas Saya</a>
        <a class="btn-sm" href="<?= base_url('notifikasi') ?>">Notifikasi</a>
    </div>

    <h2>Kelas yang diampu</h2>
    <?php if (empty($kelas)): ?>
        <p class="muted">Belum ada kelas yang diampu.</p>
    <?php else: ?>
        <div class="card-list">
            <?php foreach ($kelas as $k): ?>
                <a class="card-item" href="<?= base_url('dosen/kelas/show?id=' . (int) $k['id']) ?>">
                    <div class="card-title"><?= e($k['mk_nama']) ?> <span class="badge"><?= e((string) $k['mk_kode']) ?></span></div>
                    <div class="muted small">
                        <?= e((string) ($k['nama_kelas'] ?? '')) ?>
                        &middot; <?= (int) ($k['jml_mahasiswa'] ?? 0) ?> mahasiswa
                        &middot; <?= (int) $k['sks'] ?> SKS
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
