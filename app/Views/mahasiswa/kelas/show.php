<?php
$title = $title ?? 'Detail Kelas - MyLMS';
$totalPert = count($pertemuan);
$hadir = 0;
foreach ($pertemuan as $__p) { if (isset($presensi[(int) $__p['id']])) { $hadir++; } }
$pct = $totalPert > 0 ? (int) round($hadir / $totalPert * 100) : 0;
$today = date('Y-m-d');
$todayPert = [];
foreach ($pertemuan as $__p) {
    if (!empty($__p['tanggal']) && substr((string) $__p['tanggal'], 0, 10) === $today) { $todayPert[] = $__p; }
}
$classActive = 'pertemuan';
?>
<?php require __DIR__ . '/../partials/nav.php'; ?>
<div class="class-shell">
    <?php require __DIR__ . '/../partials/class-sidebar.php'; ?>
    <div class="class-content">
        <?php require __DIR__ . '/../partials/flash.php'; ?>
        <div class="breadcrumb"><a href="<?= base_url('mahasiswa/kelas') ?>">Kelasku</a><span class="sep">&rsaquo;</span><?= e($kelas['mk_nama']) ?></div>
        <div class="class-grid">
            <div class="class-main">
                <div class="section-head">
                    <h1 style="margin:0">Daftar Pertemuan</h1>
                    <span class="pill">Semua Materi</span>
                </div>
                <?php if (empty($pertemuan)): ?>
                    <div class="empty-state compact"><div class="es-icon"><i class="fa fa-book"></i></div><h3>Belum ada pertemuan</h3><p>Pertemuan dari dosen akan muncul di sini.</p></div>
                <?php else: ?>
                    <?php foreach ($pertemuan as $p): ?>
                        <?php
                        $pid = (int) $p['id'];
                        $pres = $presensi[$pid] ?? null;
                        $isToday = !empty($p['tanggal']) && substr((string) $p['tanggal'], 0, 10) === $today;
                        ?>
                        <a class="ptm-card<?= $isToday ? ' is-today' : '' ?>" href="<?= base_url('mahasiswa/pertemuan/show?id=' . $pid) ?>">
                            <span class="ptm-num"><span class="k">PTM</span><span class="n"><?= str_pad((string) (int) $p['urutan'], 2, '0', STR_PAD_LEFT) ?></span></span>
                            <span class="ptm-body">
                                <span class="ptm-title"><?= e($p['judul']) ?><?php if ($pres !== null): ?> <span class="check" title="Sudah presensi">&#10003;</span><?php endif; ?><?php if ($isToday): ?> <span class="badge badge-today">Hari ini</span><?php endif; ?></span>
                                <?php if (!empty($p['deskripsi'])): ?><span class="ptm-desc"><?= e($p['deskripsi']) ?></span><?php endif; ?>
                                <span class="ptm-meta">
                                    <?php if (!empty($p['tanggal'])): ?><span><i class="fa fa-calendar-o"></i> <?= e(substr((string) $p['tanggal'], 0, 10)) ?></span><?php endif; ?>
                                    <?php if (!empty($p['jam_mulai'])): ?><span><i class="fa fa-clock-o"></i> <?= e(substr((string) $p['jam_mulai'], 0, 5)) ?><?= !empty($p['jam_selesai']) ? ' - ' . e(substr((string) $p['jam_selesai'], 0, 5)) : '' ?></span><?php endif; ?>
                                    <?php if (!empty($p['ruang'])): ?><span><i class="fa fa-map-marker"></i> <?= e((string) $p['ruang']) ?></span><?php endif; ?>
                                </span>
                            </span>
                            <span class="ptm-arrow"><i class="fa fa-angle-right"></i></span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <aside class="class-aside">
                <div class="card">
                    <div class="card-title">Course Progress</div>
                    <div class="progress-row"><span class="muted small">Completion Rate</span><b><?= $pct ?>%</b></div>
                    <div class="progress-bar"><i style="width:<?= $pct ?>%"></i></div>
                    <div class="info-note">
                        <i class="fa fa-info-circle"></i>
                        <span><?php if (!empty($todayPert)): $tp = $todayPert[0]; ?>Anda memiliki <?= count($todayPert) ?> pertemuan hari ini<?= !empty($tp['jam_mulai']) ? ' pukul ' . e(substr((string) $tp['jam_mulai'], 0, 5)) . ' WIB' : '' ?>.<?php else: ?>Tidak ada pertemuan hari ini.<?php endif; ?></span>
                    </div>
                </div>
                <div class="card dosen-card">
                    <span class="dc-label">Dosen Pengampu</span>
                    <b><?= e($kelas['dosen_nama']) ?></b>
                    <span class="muted small"><?= (int) $kelas['sks'] ?> SKS &middot; <?= e((string) ($kelas['nama_kelas'] ?? '')) ?></span>
                </div>
            </aside>
        </div>
    </div>
</div>
