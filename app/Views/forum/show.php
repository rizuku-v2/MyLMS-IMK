<?php require __DIR__ . '/../partials/topnav.php'; ?>
<?php $penT = (string) $topik['penulis']; $iniT = $penT !== '' ? strtoupper(mb_substr($penT, 0, 1)) : '?'; ?>
<div class="container">
    <?php require __DIR__ . '/../partials/flash.php'; ?>
    <div class="breadcrumb"><a href="<?= base_url('forum?kelas_id=' . (int) $topik['kelas_id']) ?>">Forum Diskusi</a><span class="sep">&rsaquo;</span>Diskusi</div>

    <div class="forum-topic" style="cursor:default">
        <span class="topic-avatar"><?= e($iniT) ?></span>
        <div class="topic-body">
            <div class="topic-head">
                <b><?= e($penT) ?></b>
                <span class="role-pill">Mahasiswa</span>
                <?php if (!empty($topik['kategori'])): ?><span class="badge badge-tipe"><?= e((string) $topik['kategori']) ?></span><?php endif; ?>
                <span class="muted small"><?= e((string) $topik['created_at']) ?></span>
            </div>
            <?php if ($topik['judul'] !== null && $topik['judul'] !== ''): ?><h2 style="margin:8px 0"><?= e($topik['judul']) ?></h2><?php endif; ?>
            <div class="muted" style="margin-top:6px"><?= nl2br(e((string) $topik['isi'])) ?></div>
        </div>
    </div>

    <h2><?= count($balasan) ?> Balasan</h2>
    <div class="balasan-list">
        <?php foreach ($balasan as $b): ?>
            <?php $penB = (string) $b['penulis']; $iniB = $penB !== '' ? strtoupper(mb_substr($penB, 0, 1)) : '?'; ?>
            <div class="balasan">
                <div class="balasan-head">
                    <span class="topic-avatar" style="width:32px;height:32px;font-size:.8rem"><?= e($iniB) ?></span>
                    <strong><?= e($penB) ?></strong>
                    <span class="role-pill"><?= e(ucfirst((string) $b['penulis_role'])) ?></span>
                    <span class="muted small"><?= e((string) $b['created_at']) ?></span>
                </div>
                <div class="muted"><?= nl2br(e((string) $b['isi'])) ?></div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($balasan)): ?><p class="muted">Belum ada balasan.</p><?php endif; ?>
    </div>

    <?php if ((int) $topik['is_locked'] === 1): ?>
        <p class="muted">Diskusi ini telah dikunci dan tidak menerima balasan baru.</p>
    <?php else: ?>
        <form method="post" action="<?= base_url('forum/balasan/store') ?>" class="upload-form">
            <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
            <input type="hidden" name="topik_id" value="<?= (int) $topik['id'] ?>">
            <textarea name="isi" rows="3" placeholder="Tulis balasan" required></textarea>
            <button type="submit">Kirim balasan</button>
        </form>
    <?php endif; ?>
</div>
