<?php require __DIR__ . '/partials/nav.php'; ?>
<div class="container">
    <?php require __DIR__ . '/../partials/flash.php'; ?>
    <h1>Dashboard Admin</h1>
    <p class="muted">Ringkasan singkat data pada MyLMS.</p>

    <div class="stat-grid">
        <div class="stat-card"><div class="stat-num"><?= (int) $stats['users'] ?></div><div class="stat-label">Total Pengguna</div></div>
        <div class="stat-card"><div class="stat-num"><?= (int) $stats['dosen'] ?></div><div class="stat-label">Dosen</div></div>
        <div class="stat-card"><div class="stat-num"><?= (int) $stats['mahasiswa'] ?></div><div class="stat-label">Mahasiswa</div></div>
        <div class="stat-card"><div class="stat-num"><?= (int) $stats['nonaktif'] ?></div><div class="stat-label">Akun Nonaktif</div></div>
        <div class="stat-card"><div class="stat-num"><?= (int) $stats['mata_kuliah'] ?></div><div class="stat-label">Mata Kuliah</div></div>
        <div class="stat-card"><div class="stat-num"><?= (int) $stats['kelas'] ?></div><div class="stat-label">Kelas</div></div>
        <div class="stat-card"><div class="stat-num"><?= (int) $stats['tugas'] ?></div><div class="stat-label">Tugas</div></div>
        <div class="stat-card"><div class="stat-num"><?= (int) $stats['pengumpulan'] ?></div><div class="stat-label">Pengumpulan</div></div>
    </div>

    <div class="imp-panel">
        <div class="imp-panel-head">
            <div>
                <h2><i class="fa fa-user-secret"></i> Jalankan sebagai Pengguna</h2>
                <p class="muted">Masuk ke sesi dosen atau mahasiswa untuk membuat tugas, mengumpulkan tugas, atau memeriksa tampilan mereka. Anda dapat kembali ke akun admin kapan saja lewat banner di atas halaman.</p>
            </div>
        </div>
        <form method="post" action="<?= base_url('admin/users/impersonate') ?>" class="imp-run-form">
            <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
            <select name="id" required>
                <option value="" disabled selected>Pilih pengguna...</option>
                <?php
                $impGroups = ['dosen' => [], 'mahasiswa' => []];
                foreach (($impersonatable ?? []) as $iu) {
                    $impGroups[$iu['role']][] = $iu;
                }
                ?>
                <?php foreach ($impGroups as $grole => $glist): ?>
                    <?php if (!empty($glist)): ?>
                        <optgroup label="<?= ucfirst($grole) ?>">
                            <?php foreach ($glist as $iu): ?>
                                <option value="<?= (int) $iu['id'] ?>"><?= e((string) $iu['nama_lengkap']) ?> &middot; <?= e((string) $iu['email']) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn-impersonate">Masuk sebagai pengguna</button>
        </form>
    </div>

    <div class="section-head">
        <h2>Pengguna Terbaru</h2>
        <a class="btn-sm" href="<?= base_url('admin/users') ?>">Kelola Pengguna</a>
    </div>
    <table class="table">
        <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($recent as $u): ?>
                <tr>
                    <td><?= e((string) $u['nama_lengkap']) ?></td>
                    <td><?= e((string) $u['email']) ?></td>
                    <td><span class="badge badge-tipe"><?= e((string) $u['role']) ?></span></td>
                    <td><?= ((int) $u['is_active'] === 1) ? '<span class="pill-on">Aktif</span>' : '<span class="pill-off">Nonaktif</span>' ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($recent)): ?>
                <tr><td colspan="4" class="muted">Belum ada pengguna.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
