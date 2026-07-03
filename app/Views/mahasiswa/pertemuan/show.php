<?php
$title = $title ?? 'Pertemuan - MyLMS';
$classActive = 'pertemuan';
$icons = ['pdf' => 'fa-file-pdf-o', 'video' => 'fa-play-circle-o', 'tautan' => 'fa-link', 'dokumen' => 'fa-file-word-o', 'lainnya' => 'fa-file-o'];
?>
<?php require __DIR__ . '/../partials/nav.php'; ?>
<div class="class-shell">
    <?php require __DIR__ . '/../partials/class-sidebar.php'; ?>
    <div class="class-content">
        <?php require __DIR__ . '/../partials/flash.php'; ?>
        <div class="breadcrumb"><a href="<?= base_url('mahasiswa/kelas') ?>">Kelasku</a><span class="sep">&rsaquo;</span><a href="<?= base_url('mahasiswa/kelas/show?id=' . (int) $kelas['id']) ?>"><?= e($kelas['mk_nama']) ?></a><span class="sep">&rsaquo;</span>Pertemuan <?= (int) $pertemuan['urutan'] ?></div>
        <span class="pill pill-amber">Modul &amp; Aktivitas</span>
        <h1 style="margin:.35rem 0 1.1rem"><?= e($pertemuan['judul']) ?></h1>
        <div class="class-grid">
            <div class="class-main">
                <div class="card">
                    <div class="card-title">Modul Pertemuan</div>
                    <?php if (empty($materi)): ?>
                        <p class="muted small" style="margin:0">Belum ada modul untuk pertemuan ini.</p>
                    <?php else: ?>
                        <?php foreach ($materi as $m): $ic = $icons[strtolower((string) $m['tipe'])] ?? 'fa-file-o'; ?>
                            <div class="modul-row">
                                <span class="modul-ic"><i class="fa <?= $ic ?>"></i></span>
                                <span class="modul-info"><b><?= e($m['judul']) ?></b><span class="muted small">Pertemuan <?= (int) $pertemuan['urutan'] ?> &middot; <?= e(strtoupper((string) $m['tipe'])) ?></span></span>
                                <?php if (!empty($m['file_url'])): ?><a class="modul-dl" href="<?= e((string) $m['file_url']) ?>" target="_blank" rel="noopener" title="Unduh"><i class="fa fa-download"></i></a><?php endif; ?>
                            </div>
                            <?php if (!empty($m['file_url'])): ?>
                                <a class="btn-primary btn-block" href="<?= e((string) $m['file_url']) ?>" target="_blank" rel="noopener"><i class="fa fa-eye"></i> Baca Modul Sekarang</a>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php if (!empty($tugasPert)): $tsub = ($tugasPert['sub_status'] ?? '') === '' ? 'belum' : (string) $tugasPert['sub_status']; ?>
                    <div class="card">
                        <div class="card-title"><i class="fa fa-file-text-o"></i> Tugas <?= e(ucfirst((string) ($tugasPert['tipe'] ?? 'individu'))) ?></div>
                        <div class="tugas-status-row">
                            <span><span class="k">Status</span><b class="<?= $tsub === 'belum' ? 'text-warn' : 'text-ok' ?>"><?= $tsub === 'belum' ? 'Belum Mengumpulkan' : ucfirst($tsub) ?></b></span>
                            <span class="ta-right"><span class="k">Deadline Tugas</span><b><?= e((string) ($tugasPert['deadline'] ?? '-')) ?></b></span>
                        </div>
                        <a class="btn-amber btn-block" href="<?= base_url('mahasiswa/tugas/show?id=' . (int) $tugasPert['id']) ?>"><i class="fa fa-external-link"></i> Lihat Tugas</a>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="class-aside">
                <div class="card">
                    <div class="card-title"><i class="fa fa-comments-o"></i> Forum Diskusi <span class="pill pill-violet">Aktif</span></div>
                    <p class="muted small" style="margin:.2rem 0 1rem">Diskusikan materi pertemuan ini bersama teman sekelas dan dosen.</p>
                    <a class="btn-ghost btn-block" href="<?= base_url('forum?kelas_id=' . (int) $kelas['id']) ?>"><i class="fa fa-plus-square-o"></i> Ikuti Diskusi</a>
                </div>
                <div class="mini-cards">
                    <div class="mini-card"><span class="mc-ic"><i class="fa fa-map-marker"></i></span><span class="k">Ruang</span><b><?= e((string) ($pertemuan['ruang'] ?? '-')) ?></b></div>
                    <div class="mini-card"><span class="mc-ic"><i class="fa fa-clock-o"></i></span><span class="k">Waktu</span><b><?= !empty($pertemuan['jam_mulai']) ? e(substr((string) $pertemuan['jam_mulai'], 0, 5)) . ' - ' . e(substr((string) ($pertemuan['jam_selesai'] ?? ''), 0, 5)) : '-' ?></b></div>
                </div>
            </aside>
        </div>
    </div>
</div>
