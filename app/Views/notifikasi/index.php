<?php require __DIR__ . '/../partials/topnav.php'; ?>
<div class="container">
    <?php require __DIR__ . '/../partials/flash.php'; ?>
    <div class="section-head"><div><h1>Notifikasi</h1><p class="page-sub">Pusat informasi aktivitas kelas, tugas, forum, dan sistem.</p></div></div>
    <?php if (empty($items)): ?>
        <div class="empty-state">
            <div class="es-icon"><i class="fa fa-bell-slash-o"></i></div>
            <h3>Notifikasi tidak ada</h3>
            <p>Belum ada informasi baru untuk akunmu. Nanti pengumuman, tugas, forum, dan status presensi akan muncul di sini.</p>
            <a class="btn-sm" href="<?= base_url(ltrim(\App\Core\Auth::homeForRole(), '/')) ?>">Kembali ke Beranda</a>
        </div>
    <?php else: ?>
        <div class="notif-list">
            <?php foreach ($items as $n): $unread = (int) $n['is_read'] === 0; ?>
                <?php if (!empty($n['link_url'])): ?><a class="notif-item<?= $unread ? ' notif-unread' : '' ?>" href="<?= base_url((string) $n['link_url']) ?>">
                <?php else: ?><div class="notif-item<?= $unread ? ' notif-unread' : '' ?>"><?php endif; ?>
                    <div class="card-title"><?= e($n['judul']) ?> <span class="badge badge-tipe"><?= e((string) $n['tipe']) ?></span></div>
                    <?php if (!empty($n['isi'])): ?><div class="muted small"><?= e((string) $n['isi']) ?></div><?php endif; ?>
                    <div class="muted small"><?= e((string) $n['created_at']) ?></div>
                <?= !empty($n['link_url']) ? '</a>' : '</div>' ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
