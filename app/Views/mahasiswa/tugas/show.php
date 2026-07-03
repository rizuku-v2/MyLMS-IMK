<?php
$title = $title ?? 'Detail Tugas - MyLMS';
$status = ($sub['status'] ?? '') === '' ? 'belum' : ($sub['status'] ?? 'belum');
$lewatDeadline = !empty($tugas['deadline']) && strtotime((string) $tugas['deadline']) < time();
$sudahKumpul = $sub !== null && in_array($status, ['terkumpul', 'terlambat', 'dinilai'], true);
$hasClass = !empty($kelas);
if ($hasClass) { $classActive = 'tugas'; }
?>
<?php require __DIR__ . '/../partials/nav.php'; ?>
<div class="class-shell<?= $hasClass ? '' : ' no-side' ?>">
    <?php if ($hasClass) { require __DIR__ . '/../partials/class-sidebar.php'; } ?>
    <div class="class-content">
        <?php require __DIR__ . '/../partials/flash.php'; ?>
        <div class="breadcrumb"><a href="<?= base_url('mahasiswa/tugas') ?>"><?= e((string) ($tugas['mk_nama'] ?? 'Tugas')) ?></a><span class="sep">&rsaquo;</span>Tugas<span class="sep">&rsaquo;</span>Status Pengumpulan</div>
        <h1 style="margin:0 0 1.1rem"><?= e($tugas['judul']) ?></h1>

        <div class="status-banner <?= $sudahKumpul ? 'ok' : 'warn' ?>">
            <span class="sb-check"><i class="fa <?= $sudahKumpul ? 'fa-check-circle' : 'fa-clock-o' ?>"></i></span>
            <div class="sb-main">
                <b><?= $sudahKumpul ? 'Sudah Submit' : 'Belum Dikumpulkan' ?></b>
                <div class="muted small"><?= $sudahKumpul ? 'Dikumpulkan pada ' . e((string) ($sub['submitted_at'] ?? '-')) : 'Segera kumpulkan tugasmu sebelum deadline.' ?></div>
            </div>
            <div class="sb-right">
                <?php if ($sudahKumpul): ?><span class="badge badge-<?= $status === 'terlambat' ? 'terlambat' : 'terkumpul' ?>"><?= $status === 'terlambat' ? 'Terlambat' : 'Tepat Waktu' ?></span><?php endif; ?>
                <?php if (!empty($tugas['deadline'])): ?><div class="muted small">Deadline: <?= e((string) $tugas['deadline']) ?></div><?php endif; ?>
            </div>
        </div>

        <div class="class-grid">
            <div class="class-main">
                <div class="card">
                    <div class="card-title">Instruksi Tugas</div>
                    <p class="muted" style="margin:.2rem 0 1.1rem"><?= $tugas['instruksi'] !== null && $tugas['instruksi'] !== '' ? nl2br(e((string) $tugas['instruksi'])) : 'Tidak ada instruksi khusus.' ?></p>
                    <div class="spec-cards">
                        <div class="spec-card"><span class="k">Bobot</span><b><?= $tugas['bobot'] !== null ? e((string) $tugas['bobot']) . '%' : '-' ?></b></div>
                        <div class="spec-card"><span class="k">Format</span><b><?= e((string) ($tugas['format_berkas'] ?? '-')) ?></b></div>
                        <div class="spec-card"><span class="k">Grup</span><b><?= e(ucfirst((string) ($tugas['tipe'] ?? 'Individu'))) ?></b></div>
                    </div>
                </div>

                <?php if ($sudahKumpul): ?>
                    <div class="card">
                        <div class="card-title">Berkas Terlampir <span class="pill"><?= number_format(((int) ($sub['ukuran_kb'] ?? 0)) / 1024, 1) ?> MB</span></div>
                        <div class="modul-row">
                            <span class="modul-ic"><i class="fa fa-file-pdf-o"></i></span>
                            <span class="modul-info"><b><?= e((string) ($sub['nama_berkas'] ?? 'Berkas')) ?></b><span class="muted small">Dikumpulkan <?= e((string) ($sub['submitted_at'] ?? '-')) ?></span></span>
                            <?php if (!empty($sub['file_url'])): ?><a class="modul-dl" href="<?= base_url((string) $sub['file_url']) ?>" target="_blank" rel="noopener"><i class="fa fa-download"></i></a><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($status !== 'dinilai'): ?>
                    <div class="card submit-card">
                        <div class="card-title"><?= $sudahKumpul ? 'Kumpulkan Ulang' : 'Kumpulkan Tugas' ?></div>
                        <form method="post" action="<?= base_url('mahasiswa/tugas/submit') ?>" enctype="multipart/form-data" class="upload-form">
                            <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                            <input type="hidden" name="tugas_id" value="<?= (int) $tugas['id'] ?>">
                            <label class="file-drop">
                                <i class="fa fa-cloud-upload"></i>
                                <span>Pilih berkas untuk diunggah</span>
                                <span class="muted small">PDF, DOC, PPT, ZIP, atau gambar &middot; maks 10 MB</span>
                                <input type="file" name="berkas" required>
                            </label>
                            <?php if ($lewatDeadline): ?><p class="alert">Sudah melewati deadline. Pengumpulan akan ditandai terlambat.</p><?php endif; ?>
                            <button type="submit" class="btn-primary btn-block"><?= $sudahKumpul ? 'Kumpulkan Ulang' : 'Kumpulkan Sekarang' ?></button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="class-aside">
                <div class="card">
                    <div class="card-title">Penilaian</div>
                    <div class="grade-row"><span class="muted small">Status Nilai</span><b class="<?= $status === 'dinilai' ? 'text-ok' : 'text-warn' ?>"><?= $status === 'dinilai' ? 'Sudah Dinilai' : 'Belum Dinilai' ?></b></div>
                    <div class="grade-row"><span class="muted small">Skala Penilaian</span><b><?= e((string) ($tugas['skala_min'] ?? 0)) ?> - <?= e((string) ($tugas['skala_max'] ?? 100)) ?></b></div>
                    <div class="progress-bar" style="margin:.9rem 0 .5rem"><i style="width:<?= $status === 'dinilai' && ($sub['nilai'] ?? null) !== null ? (int) $sub['nilai'] : 0 ?>%"></i></div>
                    <div class="grade-foot muted small"><?= $status === 'dinilai' ? 'Nilai kamu: ' . e((string) $sub['nilai']) : 'Menunggu Review Dosen' ?></div>
                    <?php if ($status === 'dinilai' && !empty($sub['feedback'])): ?><div class="info-note" style="margin-top:.9rem"><i class="fa fa-comment-o"></i><span><?= nl2br(e((string) $sub['feedback'])) ?></span></div><?php endif; ?>
                </div>
            </aside>
        </div>
    </div>
</div>
