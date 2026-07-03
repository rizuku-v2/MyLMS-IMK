<?php
$title = $title ?? 'Presensi Mahasiswa - MyLMS';
$month = (int) date('n'); $year = (int) date('Y');
$first = strtotime(sprintf('%04d-%02d-01', $year, $month));
$daysInMonth = (int) date('t', $first);
$startDow = (int) date('w', $first); // 0 Minggu
$mkList = [];
foreach (($rows ?? []) as $r) $mkList[(string) $r['mk_nama']] = true;
ksort($mkList);
?>
<?php require __DIR__ . '/partials/nav.php'; ?>
<div class="shell with-right presensi-shell">
    <aside class="side-panel">
        <div class="side-course"><span class="sc-icon"><i class="fa fa-calendar-check-o"></i></span><span><b>Presensi</b><span>Rekap kehadiran mahasiswa</span></span></div>
        <nav class="side-nav">
            <a class="active" href="#live"><i class="fa fa-bolt"></i> Absen Sekarang</a>
            <a href="#riwayat"><i class="fa fa-list"></i> Riwayat</a>
            <a href="<?= base_url('mahasiswa/kelas') ?>"><i class="fa fa-book"></i> Kelasku</a>
        </nav>
        <div class="side-foot"><a class="back-link" href="<?= base_url('mahasiswa/dashboard') ?>">&larr; Dashboard</a></div>
    </aside>

    <main class="main-col">
        <?php require __DIR__ . '/partials/flash.php'; ?>
        <div class="breadcrumb"><a href="<?= base_url('mahasiswa/dashboard') ?>">Beranda</a><span class="sep">&rsaquo;</span>Presensi</div>
        <div class="section-head" id="live"><div><h1>Presensi Mahasiswa</h1><p class="page-sub">Absen kelas aktif dan pantau statistik kehadiranmu.</p></div></div>

        <?php if ($ongoing): ?>
            <div class="live-attend">
                <div class="la-info">
                    <span class="badge badge-today">Sedang berlangsung</span>
                    <h2><?= e((string) $ongoing['mk_nama']) ?></h2>
                    <p class="muted"><?= e((string) ($ongoing['judul'] ?? 'Pertemuan hari ini')) ?></p>
                    <div class="meeting-meta">
                        <span><i class="fa fa-map-marker"></i> <?= e((string) ($ongoing['ruang'] ?: '-')) ?></span>
                        <span><i class="fa fa-clock-o"></i> <?= e(substr((string) $ongoing['jam_mulai'], 0, 5)) ?>-<?= e(substr((string) $ongoing['jam_selesai'], 0, 5)) ?></span>
                    </div>
                </div>
                <div class="la-timer"><div class="k">Batas waktu</div><div class="t" data-until="<?= e((string) $ongoing['presensi_tutup']) ?>">--:--:--</div></div>
                <form method="post" action="<?= base_url('mahasiswa/presensi') ?>" class="inline-form">
                    <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                    <input type="hidden" name="pertemuan_id" value="<?= (int) $ongoing['pertemuan_id'] ?>">
                    <input type="hidden" name="kelas_id" value="<?= (int) $ongoing['kelas_id'] ?>">
                    <input type="hidden" name="redirect" value="presensi">
                    <button type="submit" class="btn-primary"><i class="fa fa-check"></i> Absen Sekarang</button>
                </form>
            </div>
        <?php else: ?>
            <div class="live-attend empty-live">
                <div class="la-info"><span class="badge badge-belum">Tidak ada sesi aktif</span><h2>Belum ada presensi yang dibuka</h2><p class="muted">Kalau dosen membuka presensi, tombol absen akan muncul di sini.</p></div>
                <?php if ($upcoming): ?><div class="la-timer"><div class="k">Sesi berikutnya</div><div class="t small-timer"><?= e((string) $upcoming['mk_nama']) ?></div><div class="muted small"><?= e((string) $upcoming['presensi_buka']) ?></div></div><?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="stat-grid">
            <div class="stat-card"><span class="stat-num"><?= (int) $hadir ?></span><span class="stat-label">Total Kehadiran</span></div>
            <div class="stat-card"><span class="stat-num"><?= (int) $pct ?>%</span><span class="stat-label">Persentase</span></div>
            <div class="stat-card"><span class="stat-num"><?= (int) $izinSakit ?></span><span class="stat-label">Izin-Sakit</span></div>
        </div>

        <div class="section-head" id="riwayat"><h2>Riwayat Presensi</h2><a class="btn-sm" href="#" onclick="window.print();return false;"><i class="fa fa-download"></i> Unduh Rekap PDF</a></div>
        <?php if (empty($rows)): ?>
            <div class="empty-state"><div class="es-icon"><i class="fa fa-calendar-o"></i></div><h3>Riwayat presensi belum ada</h3><p>Data presensi akan muncul setelah pertemuan dipublikasikan.</p></div>
        <?php else: ?>
            <table class="table sortable" id="riwayat-presensi">
                <thead><tr><th data-type="text">Mata Kuliah</th><th data-type="date">Tanggal</th><th data-type="text">Waktu</th><th data-type="status">Status</th><th data-type="text">Kelas</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $r): $status = (string) ($r['status'] ?? 'belum'); ?>
                    <tr data-mk="<?= e((string) $r['mk_nama']) ?>" data-date="<?= e(substr((string) $r['tanggal'], 0, 10)) ?>">
                        <td><?= e((string) $r['mk_nama']) ?></td>
                        <td data-sort="<?= e((string) $r['tanggal']) ?>"><?= e((string) $r['tanggal']) ?></td>
                        <td><?= e(substr((string) $r['jam_mulai'], 0, 5)) ?>-<?= e(substr((string) $r['jam_selesai'], 0, 5)) ?></td>
                        <td data-sort="<?= e($status) ?>"><span class="badge badge-<?= e($status) ?>"><?= e(ucfirst($status)) ?></span></td>
                        <td class="muted"><?= e((string) $r['nama_kelas']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>

    <div class="right-col">
        <div class="card">
            <div class="card-title"><i class="fa fa-filter"></i> Filter Presensi</div>
            <div class="filter-list" data-filter-group data-filter-target="#riwayat-presensi">
                <button type="button" class="filter-chip active" data-filter-value="all">Semua</button>
                <?php foreach (array_keys($mkList) as $mk): ?><button type="button" class="filter-chip" data-filter-value="<?= e($mk) ?>"><?= e($mk) ?></button><?php endforeach; ?>
            </div>
        </div>
        <div class="card">
            <div class="card-title"><i class="fa fa-calendar"></i> Kalender</div>
            <div class="cal" data-calendar data-calendar-target="#riwayat-presensi">
                <div class="cal-head"><b><?= e(date('F Y', $first)) ?></b><button type="button" class="cal-reset" data-calendar-reset>Semua tanggal</button></div>
                <div class="cal-grid">
                    <?php foreach (['M','S','S','R','K','J','S'] as $h): ?><span class="cg-h"><?= $h ?></span><?php endforeach; ?>
                    <?php for ($i = 0; $i < $startDow; $i++): ?><span class="cg-d empty"></span><?php endfor; ?>
                    <?php for ($d = 1; $d <= $daysInMonth; $d++): $key = sprintf('%04d-%02d-%02d', $year, $month, $d); $hasData = isset($calDays[$key]); ?>
                        <span class="cg-d<?= $hasData ? ' has' : '' ?><?= $key === date('Y-m-d') ? ' today' : '' ?>"<?= $hasData ? ' data-date="' . e($key) . '" role="button" tabindex="0"' : '' ?>><?= $d ?></span>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>
</div>
