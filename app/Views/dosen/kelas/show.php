<?php
require __DIR__ . '/../partials/nav.php';
$tipeMateri = [
    ['v' => 'pdf', 'l' => 'PDF', 'i' => 'fa-file-pdf-o', 'd' => 'Dokumen PDF'],
    ['v' => 'video', 'l' => 'Video', 'i' => 'fa-play-circle-o', 'd' => 'Rekaman / tautan video'],
    ['v' => 'tautan', 'l' => 'Tautan', 'i' => 'fa-link', 'd' => 'Link eksternal'],
    ['v' => 'dokumen', 'l' => 'Dokumen', 'i' => 'fa-file-word-o', 'd' => 'Word / Slide'],
    ['v' => 'lainnya', 'l' => 'Lainnya', 'i' => 'fa-file-o', 'd' => 'Berkas lain'],
];
?>
<div class="container">
    <?php require __DIR__ . '/../partials/flash.php'; ?>
    <a class="back-link" href="<?= base_url('dosen/kelas') ?>">&larr; Kelas Saya</a>
    <h1><?= e($kelas['mk_nama']) ?> <span class="badge"><?= e((string) $kelas['mk_kode']) ?></span></h1>
    <p class="muted">
        <?= e((string) ($kelas['nama_kelas'] ?? '')) ?>
        &middot; <?= count($mahasiswa) ?> mahasiswa
        &middot; <?= (int) $kelas['sks'] ?> SKS
    </p>
    <a class="btn-sm" href="<?= base_url('forum?kelas_id=' . (int) $kelas['id']) ?>">Forum Diskusi</a>

    <h2>Pertemuan &amp; Materi</h2>
    <?php foreach ($pertemuan as $p): $pid = (int) $p['id']; $materiList = $materiByPertemuan[$pid] ?? []; ?>
        <div class="pertemuan">
            <div class="pertemuan-head">
                <h3>
                    Pertemuan <?= (int) $p['urutan'] ?>: <?= e($p['judul']) ?>
                    <?php if ((int) $p['is_published'] !== 1): ?><span class="badge badge-belum">Draf</span><?php endif; ?>
                </h3>
                <a class="btn-sm" href="<?= base_url('dosen/presensi?pertemuan_id=' . $pid) ?>">Rekap Presensi</a>
            </div>
            <?php if (!empty($p['tanggal'])): ?>
                <p class="muted small">Tanggal: <?= e((string) $p['tanggal']) ?></p>
            <?php endif; ?>
            <?php if (!empty($materiList)): ?>
                <ul class="materi-list">
                    <?php foreach ($materiList as $m): ?>
                        <li>
                            <span class="badge badge-tipe"><?= e((string) $m['tipe']) ?></span>
                            <?php if (!empty($m['file_url'])): ?>
                                <a href="<?= e((string) $m['file_url']) ?>" target="_blank" rel="noopener"><?= e($m['judul']) ?></a>
                            <?php else: ?>
                                <?= e($m['judul']) ?>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="muted small">Belum ada materi.</p>
            <?php endif; ?>
            <details class="add-box">
                <summary>+ Tambah materi</summary>
                <form method="post" action="<?= base_url('dosen/materi/store') ?>" class="stack-form">
                    <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                    <input type="hidden" name="pertemuan_id" value="<?= $pid ?>">
                    <label class="small muted">Tipe materi</label>
                    <div class="type-cards">
                        <?php foreach ($tipeMateri as $ti => $t): ?>
                            <label class="type-card">
                                <input type="radio" name="tipe" value="<?= $t['v'] ?>"<?= $ti === 0 ? ' checked' : '' ?>>
                                <span class="tc-ic"><i class="fa <?= $t['i'] ?>"></i></span>
                                <span class="tc-l"><?= $t['l'] ?></span>
                                <span class="tc-d"><?= $t['d'] ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <input name="judul" placeholder="Judul materi" required>
                    <input name="file_url" placeholder="URL berkas atau tautan (opsional)">
                    <button type="submit">Simpan materi</button>
                </form>
            </details>
        </div>
    <?php endforeach; ?>
    <?php if (empty($pertemuan)): ?>
        <p class="muted">Belum ada pertemuan.</p>
    <?php endif; ?>

    <details class="add-box">
        <summary>+ Tambah pertemuan</summary>
        <form method="post" action="<?= base_url('dosen/pertemuan/store') ?>" class="stack-form">
            <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
            <input type="hidden" name="kelas_id" value="<?= (int) $kelas['id'] ?>">
            <input name="judul" placeholder="Judul pertemuan" required>
            <textarea name="deskripsi" rows="2" placeholder="Deskripsi (opsional)"></textarea>
            <label class="small muted">Tanggal</label>
            <input type="date" name="tanggal">
            <label class="small muted">Jam mulai &amp; selesai</label>
            <input type="time" name="jam_mulai">
            <input type="time" name="jam_selesai">
            <input name="ruang" placeholder="Ruang (opsional)">
            <label class="small muted">Presensi buka &amp; tutup</label>
            <input type="datetime-local" name="presensi_buka">
            <input type="datetime-local" name="presensi_tutup">
            <label class="checkbox-line"><input type="checkbox" name="is_published" checked> Publikasikan</label>
            <button type="submit">Simpan pertemuan</button>
        </form>
    </details>

    <h2>Tugas</h2>
    <a class="btn-sm" href="<?= base_url('dosen/tugas/create?kelas_id=' . (int) $kelas['id']) ?>">+ Buat Tugas</a>
    <?php if (empty($tugas)): ?>
        <p class="muted">Belum ada tugas.</p>
    <?php else: ?>
        <ul class="tugas-list">
            <?php foreach ($tugas as $t): ?>
                <li>
                    <a href="<?= base_url('dosen/tugas/show?id=' . (int) $t['id']) ?>"><?= e($t['judul']) ?></a>
                    <?php if ((int) $t['is_published'] !== 1): ?><span class="badge badge-belum">Draf</span><?php endif; ?>
                    <?php if (!empty($t['deadline'])): ?>
                        <span class="muted small">Deadline: <?= e((string) $t['deadline']) ?></span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
