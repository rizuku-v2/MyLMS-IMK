<?php require __DIR__ . '/../partials/nav.php'; ?>
<div class="container">
    <?php require __DIR__ . '/../partials/flash.php'; ?>
    <h1>Kelas Saya</h1>
    <?php if (empty($kelas)): ?>
        <p class="muted">Belum ada kelas yang diampu.</p>
    <?php else: ?>
        <div class="card-list">
            <?php foreach ($kelas as $k): ?>
                <a class="card-item" href="<?= base_url('dosen/kelas/show?id=' . (int) $k['id']) ?>">
                    <div class="card-title"><?= e($k['mk_nama']) ?> <span class="badge"><?= e((string) $k['mk_kode']) ?></span></div>
                    <div class="muted small">
                        <?= e((string) ($k['nama_kelas'] ?? '')) ?>
                        &middot; <?= e((string) $k['tahun_ajaran']) ?> <?= e((string) $k['semester']) ?>
                        &middot; <?= (int) ($k['jml_mahasiswa'] ?? 0) ?> mahasiswa
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
