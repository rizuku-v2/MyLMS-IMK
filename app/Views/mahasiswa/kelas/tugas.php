<?php
$title = $title ?? 'Tugas Kelas - MyLMS';
$classActive = 'tugas';
?>
<?php require __DIR__ . '/../partials/nav.php'; ?>
<div class="class-shell">
    <?php require __DIR__ . '/../partials/class-sidebar.php'; ?>
    <div class="class-content">
        <?php require __DIR__ . '/../partials/flash.php'; ?>
        <div class="breadcrumb"><a href="<?= base_url('mahasiswa/kelas') ?>">Kelasku</a><span class="sep">&rsaquo;</span><a href="<?= base_url('mahasiswa/kelas/show?id=' . (int) $kelas['id']) ?>"><?= e($kelas['mk_nama']) ?></a><span class="sep">&rsaquo;</span>Tugas</div>
        <div class="section-head"><h1 style="margin:0">Daftar Tugas</h1></div>
        <?php if (empty($tugas)): ?>
            <div class="empty-state compact"><div class="es-icon"><i class="fa fa-file-text-o"></i></div><h3>Belum ada tugas</h3><p>Tugas dari dosen akan muncul di sini.</p></div>
        <?php else: ?>
            <?php foreach ($tugas as $t): ?>
                <?php
                $st = ($t['sub_status'] ?? '') === '' ? 'belum' : (string) $t['sub_status'];
                ?>
                <a class="ptm-card" href="<?= base_url('mahasiswa/tugas/show?id=' . (int) $t['id']) ?>">
                    <span class="ptm-num tugas"><i class="fa fa-file-text-o"></i></span>
                    <span class="ptm-body">
                        <span class="ptm-title"><?= e($t['judul']) ?></span>
                        <span class="ptm-meta">
                            <?php if (!empty($t['deadline'])): ?><span><i class="fa fa-calendar-o"></i> Deadline: <?= e((string) $t['deadline']) ?></span><?php endif; ?>
                            <span class="badge badge-<?= e($st) ?>"><?= e(ucfirst($st)) ?></span>
                            <?php if (($t['nilai'] ?? null) !== null): ?><span class="badge badge-tipe">Nilai: <?= e((string) $t['nilai']) ?></span><?php endif; ?>
                        </span>
                    </span>
                    <span class="ptm-arrow"><i class="fa fa-angle-right"></i></span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
