<?php require __DIR__ . '/../partials/nav.php'; ?>
<div class="container">
    <?php require __DIR__ . '/../../partials/flash.php'; ?>
    <div class="section-head">
        <h1>Kelola Pengguna</h1>
        <a class="btn-sm" href="<?= base_url('admin/users/create') ?>">+ Tambah Pengguna</a>
    </div>

    <form method="get" action="<?= base_url('admin/users') ?>" class="filter-bar">
        <select name="role">
            <option value="">Semua peran</option>
            <option value="admin"<?= $filterRole === 'admin' ? ' selected' : '' ?>>Admin</option>
            <option value="dosen"<?= $filterRole === 'dosen' ? ' selected' : '' ?>>Dosen</option>
            <option value="mahasiswa"<?= $filterRole === 'mahasiswa' ? ' selected' : '' ?>>Mahasiswa</option>
        </select>
        <input name="q" value="<?= e($q) ?>" placeholder="Cari nama, email, username">
        <button type="submit" class="btn-sm">Filter</button>
    </form>

    <table class="table">
        <thead><tr><th>Nama</th><th>Email</th><th>Username</th><th>Peran</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e((string) $u['nama_lengkap']) ?></td>
                    <td><?= e((string) $u['email']) ?></td>
                    <td><?= e((string) $u['username']) ?></td>
                    <td><span class="badge badge-tipe"><?= e((string) $u['role']) ?></span></td>
                    <td><?= ((int) $u['is_active'] === 1) ? '<span class="pill-on">Aktif</span>' : '<span class="pill-off">Nonaktif</span>' ?></td>
                    <td class="row-actions">
                        <a class="btn-sm" href="<?= base_url('admin/users/edit?id=' . (int) $u['id']) ?>">Edit</a>
                        <?php if ($u['role'] !== 'admin' && (int) $u['is_active'] === 1): ?>
                        <form method="post" action="<?= base_url('admin/users/impersonate') ?>" class="inline-form">
                            <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <button type="submit" class="btn-sm btn-impersonate">Masuk sebagai</button>
                        </form>
                        <?php endif; ?>
                        <form method="post" action="<?= base_url('admin/users/toggle') ?>" class="inline-form">
                            <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <button type="submit" class="btn-sm btn-ghost"><?= ((int) $u['is_active'] === 1) ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($users)): ?>
                <tr><td colspan="6" class="muted">Tidak ada pengguna yang cocok.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
