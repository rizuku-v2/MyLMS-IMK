<?php
$title = $title ?? 'Kelasku - MyLMS';
$accents = ['acc-blue', 'acc-violet', 'acc-amber', 'acc-green', 'acc-cyan', 'acc-pink'];
$icons = ['fa-code', 'fa-users', 'fa-user-circle-o', 'fa-bar-chart', 'fa-paint-brush', 'fa-terminal', 'fa-lightbulb-o', 'fa-book'];
$today = strtolower(date('l'));
$mapHari = ['monday' => 'senin', 'tuesday' => 'selasa', 'wednesday' => 'rabu', 'thursday' => 'kamis', 'friday' => 'jumat', 'saturday' => 'sabtu', 'sunday' => 'minggu'];
$todayId = $mapHari[$today] ?? '';
$urgentIds = $urgentIds ?? [];
?>
<?php require __DIR__ . '/../partials/nav.php'; ?>
<div class="container">
    <?php require __DIR__ . '/../partials/flash.php'; ?>
    <div class="attendance-banner">
        <span class="ab-icon"><i class="fa fa-calendar-check-o"></i></span>
        <span class="ab-text"><b>Auto Attendance</b><span>Geofencing aktif</span></span>
        <label class="switch"><input type="checkbox" checked disabled><span class="track"></span></label>
    </div>
    <?php if (empty($kelas)): ?>
        <div class="empty-state"><div class="es-icon"><i class="fa fa-graduation-cap"></i></div><h3>Belum ada kelas</h3><p>Kelas yang kamu ikuti akan tampil di sini.</p></div>
    <?php else: ?>
        <div class="course-grid">
            <?php foreach ($kelas as $i => $k): ?>
                <?php
                $kid = (int) $k['id'];
                $isToday = $todayId !== '' && strtolower((string) ($k['hari'] ?? '')) === $todayId;
                $isUrgent = in_array($kid, $urgentIds, true);
                ?>
                <a class="course-card" href="<?= base_url('mahasiswa/kelas/show?id=' . $kid) ?>">
                    <span class="accent <?= $accents[$i % count($accents)] ?>"></span>
                    <div class="cc-top">
                        <span class="cc-icon"><i class="fa <?= $icons[$i % count($icons)] ?>"></i></span>
                        <?php if ($isUrgent): ?><span class="cc-badge urgent">Urgent Tugas</span><?php elseif ($isToday): ?><span class="cc-badge today">Hari ini</span><?php endif; ?>
                    </div>
                    <div class="cc-name"><?= e($k['mk_nama']) ?></div>
                    <div class="cc-lect"><?= e($k['dosen_nama']) ?></div>
                    <div class="cc-foot">
                        <span><span class="k">Ruang</span><?= e((string) ($k['ruang'] ?? '-')) ?></span>
                        <span class="cc-time"><span class="k">Waktu</span><?= e(ucfirst((string) ($k['hari'] ?? '-'))) ?>, <?= e(substr((string) ($k['jam_mulai'] ?? ''), 0, 5)) ?></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
