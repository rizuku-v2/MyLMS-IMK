<?php require __DIR__ . '/../partials/nav.php'; ?>
<div class="container">
    <?php require __DIR__ . '/../partials/flash.php'; ?>
    <a class="back-link" href="<?= base_url('dosen/kelas/show?id=' . (int) $tugas['kelas_id']) ?>">&larr; Kembali ke kelas</a>
    <h1><?= e($tugas['judul']) ?>
        <?php if ((int) $tugas['is_published'] !== 1): ?><span class="badge badge-belum">Draf</span><?php endif; ?>
    </h1>
    <p class="muted">
        <?= e((string) $tugas['mk_nama']) ?>
        &middot; Deadline: <?= e((string) ($tugas['deadline'] ?? '-')) ?>
        &middot; Nilai maks: <?= (int) ($tugas['skala_max'] ?? 100) ?>
    </p>
    <?php if (!empty($tugas['instruksi'])): ?>
        <div class="card"><?= nl2br(e((string) $tugas['instruksi'])) ?></div>
    <?php endif; ?>

    <h2>Pengumpulan Mahasiswa</h2>
    <table class="table">
        <thead>
            <tr><th>NIM</th><th>Nama</th><th>Status</th><th>Berkas</th><th>Nilai</th><th>Penilaian</th></tr>
        </thead>
        <tbody>
            <?php foreach ($submissions as $s): $st = $s['status'] ?? 'belum'; if ($st === null || $st === '') { $st = 'belum'; } ?>
                <tr>
                    <td class="muted"><?= e((string) ($s['nim'] ?? '-')) ?></td>
                    <td><?= e($s['nama_lengkap']) ?></td>
                    <td><span class="badge badge-<?= e($st) ?>"><?= e(ucfirst($st)) ?></span></td>
                    <td class="small">
                        <?php if (!empty($s['file_url'])): ?>
                            <a href="<?= e((string) $s['file_url']) ?>" target="_blank" rel="noopener"><?= e((string) ($s['nama_berkas'] ?? 'Unduh')) ?></a>
                        <?php else: ?>
                            <span class="muted">-</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $s['nilai'] !== null ? e((string) $s['nilai']) : '-' ?></td>
                    <td>
                        <form method="post" action="<?= base_url('dosen/tugas/grade') ?>" class="grade-form">
                            <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                            <input type="hidden" name="tugas_id" value="<?= (int) $tugas['id'] ?>">
                            <input type="hidden" name="mahasiswa_id" value="<?= (int) $s['mahasiswa_id'] ?>">
                            <input type="number" step="0.01" name="nilai" value="<?= $s['nilai'] !== null ? e((string) $s['nilai']) : '' ?>" placeholder="Nilai" required>
                            <input name="feedback" value="<?= e((string) ($s['feedback'] ?? '')) ?>" placeholder="Feedback">
                            <button type="submit" class="btn-sm">Nilai</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($submissions)): ?>
                <tr><td colspan="6" class="muted">Belum ada mahasiswa terdaftar.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
