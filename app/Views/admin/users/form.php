<?php require __DIR__ . '/../partials/nav.php'; ?>
<?php $isEdit = ($mode ?? 'create') === 'edit'; ?>
<div class="container">
    <?php require __DIR__ . '/../../partials/flash.php'; ?>
    <a class="back-link" href="<?= base_url('admin/users') ?>">&larr; Kelola Pengguna</a>
    <h1><?= $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna' ?></h1>

    <form method="post" action="<?= base_url($isEdit ? 'admin/users/update' : 'admin/users/store') ?>" class="stack-form">
        <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
        <?php if ($isEdit): ?><input type="hidden" name="id" value="<?= (int) $user['id'] ?>"><?php endif; ?>

        <label>Nama lengkap</label>
        <input name="nama_lengkap" value="<?= e((string) $user['nama_lengkap']) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= e((string) $user['email']) ?>" required>

        <label>Username</label>
        <input name="username" value="<?= e((string) $user['username']) ?>" required>

        <label>Peran</label>
        <select name="role">
            <?php foreach (['admin' => 'Admin', 'dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa'] as $val => $lbl): ?>
                <option value="<?= $val ?>"<?= ($user['role'] ?? '') === $val ? ' selected' : '' ?>><?= $lbl ?></option>
            <?php endforeach; ?>
        </select>

        <label>No. telepon (opsional)</label>
        <input name="no_telepon" value="<?= e((string) ($user['no_telepon'] ?? '')) ?>">

        <label>Password <?= $isEdit ? '(kosongkan jika tidak diubah)' : '(minimal 6 karakter)' ?></label>
        <input type="password" name="password" <?= $isEdit ? '' : 'required' ?>>

        <label class="checkbox-line"><input type="checkbox" name="is_active" <?= ((int) ($user['is_active'] ?? 1) === 1) ? 'checked' : '' ?>> Akun aktif</label>

        <button type="submit"><?= $isEdit ? 'Simpan perubahan' : 'Tambah pengguna' ?></button>
    </form>
</div>
