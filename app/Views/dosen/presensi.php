<?php require __DIR__ . '/partials/nav.php'; ?>
<div class="container">
    <?php require __DIR__ . '/partials/flash.php'; ?>
    <a class="back-link" href="<?= base_url('dosen/kelas/show?id=' . (int) $pertemuan['kelas_id']) ?>">&larr; Kembali ke kelas</a>
    <h1>Rekap Presensi</h1>
    <p class="muted">Pertemuan <?= (int) $pertemuan['urutan'] ?>: <?= e($pertemuan['judul']) ?></p>

    <form method="post" action="<?= base_url('dosen/presensi') ?>">
        <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
        <input type="hidden" name="pertemuan_id" value="<?= (int) $pertemuan['id'] ?>">
        <table class="table">
            <thead>
                <tr><th>NIM</th><th>Nama</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($roster as $r): $cur = $r['status'] ?? 'alpa'; if ($cur === null || $cur === '') { $cur = 'alpa'; } ?>
                    <tr>
                        <td class="muted"><?= e((string) ($r['nim'] ?? '-')) ?></td>
                        <td><?= e($r['nama_lengkap']) ?></td>
                        <td>
                            <select name="status[<?= (int) $r['mahasiswa_id'] ?>]">
                                <?php foreach (['hadir', 'izin', 'sakit', 'alpa'] as $opt): ?>
                                    <option value="<?= $opt ?>" <?= $cur === $opt ? 'selected' : '' ?>><?= ucfirst($opt) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($roster)): ?>
                    <tr><td colspan="3" class="muted">Belum ada mahasiswa terdaftar.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php if (!empty($roster)): ?>
            <button type="submit">Simpan Presensi</button>
        <?php endif; ?>
    </form>
</div>
