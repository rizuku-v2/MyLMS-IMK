<?php $title = $title ?? 'Tugas Saya - MyLMS'; ?>
<?php require __DIR__ . '/../partials/nav.php'; ?>
<div class="container">
    <?php require __DIR__ . '/../partials/flash.php'; ?>
    <div class="breadcrumb"><a href="<?= base_url('mahasiswa/dashboard') ?>">Beranda</a><span class="sep">&rsaquo;</span>Tugas</div>
    <h1>Tugas Saya</h1>
    <p class="page-sub">Pantau status pengumpulan dan nilai seluruh tugas. Klik header tabel untuk mengurutkan data.</p>
    <?php if (empty($tugas)): ?>
        <div class="empty-state compact"><div class="es-icon"><i class="fa fa-file-text-o"></i></div><h3>Belum ada tugas</h3><p>Tugas dari dosen akan muncul di halaman ini.</p></div>
    <?php else: ?>
        <table class="table sortable">
            <thead>
                <tr><th data-type="text">Tugas</th><th data-type="text">Mata Kuliah</th><th data-type="date">Deadline</th><th data-type="status">Status</th><th data-type="num">Nilai</th></tr>
            </thead>
            <tbody>
                <?php foreach ($tugas as $t): ?>
                    <?php $status = ($t['sub_status'] ?? '') === '' ? 'belum' : $t['sub_status']; $rank = ['belum'=>0,'terlambat'=>1,'terkumpul'=>2,'dinilai'=>3][$status] ?? 0; ?>
                    <tr>
                        <td><a href="<?= base_url('mahasiswa/tugas/show?id=' . (int) $t['id']) ?>"><?= e($t['judul']) ?></a></td>
                        <td class="muted"><?= e($t['mk_nama']) ?></td>
                        <td class="muted" data-sort="<?= e((string) ($t['deadline'] ?? '9999-12-31')) ?>"><?= e((string) ($t['deadline'] ?? '-')) ?></td>
                        <td data-sort="<?= $rank ?>"><span class="badge badge-<?= e($status) ?>"><?= e(ucfirst($status)) ?></span></td>
                        <td data-sort="<?= $t['nilai'] !== null ? e((string) $t['nilai']) : '-1' ?>"><?= $t['nilai'] !== null ? e((string) $t['nilai']) : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
