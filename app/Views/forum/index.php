<?php require __DIR__ . '/../partials/topnav.php'; ?>
<?php $role = \App\Core\Auth::role(); $kelasShow = $role === 'dosen' ? 'dosen/kelas/show' : 'mahasiswa/kelas/show'; ?>
<div class="shell with-right">
    <main class="main-col">
        <?php require __DIR__ . '/../partials/flash.php'; ?>
        <div class="breadcrumb"><a href="<?= base_url($kelasShow . '?id=' . (int) $kelas['id']) ?>"><?= e($kelas['mk_nama']) ?></a><span class="sep">&rsaquo;</span>Forum Diskusi</div>
        <h1>Forum Diskusi</h1>
        <p class="page-sub">Tanya jawab dan diskusi seputar materi <?= e($kelas['mk_nama']) ?>.</p>

        <details class="add-box">
            <summary>+ Mulai diskusi baru</summary>
            <form method="post" action="<?= base_url('forum/topik/store') ?>" class="stack-form">
                <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
                <input type="hidden" name="kelas_id" value="<?= (int) $kelas['id'] ?>">
                <input name="judul" placeholder="Judul (opsional)">
                <input name="kategori" placeholder="Kategori (opsional)">
                <textarea name="isi" rows="3" placeholder="Tulis pertanyaan atau topik diskusi" required></textarea>
                <button type="submit">Kirim diskusi</button>
            </form>
        </details>

        <?php if (empty($topik)): ?>
            <p class="muted">Belum ada diskusi. Jadilah yang pertama memulai.</p>
        <?php else: ?>
            <?php foreach ($topik as $t): ?>
                <?php $pen = (string) $t['penulis']; $ini = $pen !== '' ? strtoupper(mb_substr($pen, 0, 1)) : '?'; ?>
                <a class="forum-topic" href="<?= base_url('forum/topik?id=' . (int) $t['id']) ?>">
                    <span class="topic-avatar"><?= e($ini) ?></span>
                    <div class="topic-body">
                        <div class="topic-head">
                            <b><?= e($pen) ?></b>
                            <?php if ((int) $t['is_locked'] === 1): ?><span class="badge badge-belum">Terkunci</span><?php else: ?><span class="badge badge-aktif badge-dot">Aktif</span><?php endif; ?>
                        </div>
                        <div class="topic-text"><?= e(($t['judul'] !== null && $t['judul'] !== '') ? $t['judul'] : 'Diskusi') ?></div>
                        <div class="topic-meta">&#128337; <?= e((string) $t['created_at']) ?> &middot; <?= (int) $t['jml_balasan'] ?> balasan</div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

    <div class="right-col">
        <div class="rules-card">
            <h3><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg> Aturan Forum</h3>
            <ul class="rules-list">
                <li><span class="rc">&#10003;</span> Gunakan bahasa yang sopan dan profesional.</li>
                <li><span class="rc">&#10003;</span> Gunakan judul/kategori yang sesuai dengan topik.</li>
                <li><span class="rc">&#10003;</span> Dilarang membagikan jawaban tugas secara langsung.</li>
            </ul>
        </div>
    </div>
</div>
