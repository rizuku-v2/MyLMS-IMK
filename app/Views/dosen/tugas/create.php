<?php
require __DIR__ . '/../partials/nav.php';
$tipeTugas = [
    ['v' => 'individu', 'l' => 'Individu', 'i' => 'fa-user', 'd' => 'Dikerjakan sendiri'],
    ['v' => 'kelompok', 'l' => 'Kelompok', 'i' => 'fa-users', 'd' => 'Dikerjakan tim'],
];
?>
<div class="container">
    <?php require __DIR__ . '/../partials/flash.php'; ?>
    <a class="back-link" href="<?= base_url('dosen/kelas/show?id=' . (int) $kelas['id']) ?>">&larr; Kembali ke kelas</a>
    <h1>Buat Tugas</h1>
    <p class="muted"><?= e($kelas['mk_nama']) ?> &middot; <?= e((string) ($kelas['nama_kelas'] ?? '')) ?></p>

    <form method="post" action="<?= base_url('dosen/tugas/store') ?>" class="stack-form">
        <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
        <input type="hidden" name="kelas_id" value="<?= (int) $kelas['id'] ?>">
        <label>Judul</label>
        <input name="judul" required>
        <label>Instruksi</label>
        <textarea name="instruksi" rows="4"></textarea>
        <label>Pertemuan terkait (opsional)</label>
        <select name="pertemuan_id">
            <option value="0">- Tidak ada -</option>
            <?php foreach ($pertemuan as $p): ?>
                <option value="<?= (int) $p['id'] ?>">Pertemuan <?= (int) $p['urutan'] ?>: <?= e($p['judul']) ?></option>
            <?php endforeach; ?>
        </select>
        <label>Tipe pengerjaan</label>
        <div class="type-cards">
            <?php foreach ($tipeTugas as $ti => $t): ?>
                <label class="type-card">
                    <input type="radio" name="tipe" value="<?= $t['v'] ?>"<?= $ti === 0 ? ' checked' : '' ?>>
                    <span class="tc-ic"><i class="fa <?= $t['i'] ?>"></i></span>
                    <span class="tc-l"><?= $t['l'] ?></span>
                    <span class="tc-d"><?= $t['d'] ?></span>
                </label>
            <?php endforeach; ?>
        </div>
        <label>Bobot (%)</label>
        <input type="number" step="0.01" name="bobot" placeholder="contoh: 15">
        <label>Format berkas</label>
        <input name="format_berkas" placeholder="contoh: pdf, docx">
        <label>Nilai maksimum</label>
        <input type="number" name="skala_max" value="100">
        <label>Deadline</label>
        <input type="datetime-local" name="deadline">
        <label class="checkbox-line"><input type="checkbox" name="is_published" checked> Publikasikan</label>
        <button type="submit">Simpan Tugas</button>
    </form>
</div>
