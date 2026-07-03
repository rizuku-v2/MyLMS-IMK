<?php
/* Sidebar kelas (mahasiswa) - tampil saat berada di dalam sebuah kelas. */
$__k = $kelas;
$__kid = (int) $__k['id'];
$__active = $classActive ?? 'pertemuan';
$__abbr = '';
foreach (preg_split('/\s+/', trim((string) $__k['mk_nama'])) as $__w) {
    if ($__w !== '' && ctype_alpha($__w[0])) { $__abbr .= strtoupper($__w[0]); }
}
$__abbr = $__abbr === '' ? strtoupper(mb_substr((string) $__k['mk_nama'], 0, 2)) : mb_substr($__abbr, 0, 4);
?>
<aside class="class-side">
    <div class="cs-head">
        <span class="cs-badge"><i class="fa fa-graduation-cap"></i></span>
        <span class="cs-title"><b><?= e($__abbr) ?></b><span><?= e((string) ($__k['mk_kode'] ?? '')) ?></span></span>
    </div>
    <nav class="cs-nav">
        <a class="<?= $__active === 'pertemuan' ? 'active' : '' ?>" href="<?= base_url('mahasiswa/kelas/show?id=' . $__kid) ?>"><i class="fa fa-book"></i> Pertemuan</a>
        <a class="<?= $__active === 'tugas' ? 'active' : '' ?>" href="<?= base_url('mahasiswa/kelas/tugas?id=' . $__kid) ?>"><i class="fa fa-file-text-o"></i> Tugas</a>
    </nav>
    <div class="cs-foot">
        <a class="cs-help" href="<?= base_url('pengaturan') ?>"><i class="fa fa-question-circle-o"></i> Bantuan</a>
        <form method="post" action="<?= base_url('logout') ?>" class="cs-logout">
            <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
            <button type="submit"><i class="fa fa-sign-out"></i> Keluar</button>
        </form>
    </div>
</aside>
