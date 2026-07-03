<?php
use App\Core\Session;
$title = 'Masuk - MyLMS';
$metaDescription = 'Masuk ke MyLMS, portal akademik untuk mahasiswa dan dosen. Login dengan email kampus atau akun Google dan Microsoft.';
$providers = $providers ?? [];
$icons = [
    'google' => '<svg viewBox="0 0 24 24"><path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.4-1.6 4.2-5.5 4.2-3.3 0-6-2.7-6-6.1s2.7-6.1 6-6.1c1.9 0 3.1.8 3.9 1.5l2.7-2.6C17 6.4 14.7 5.4 12 5.4 6.9 5.4 2.8 9.5 2.8 14.6S6.9 23.8 12 23.8c6.9 0 9.2-4.9 9.2-7.4 0-.5 0-.8-.1-1.2H12z"/></svg>',
    'microsoft' => '<svg viewBox="0 0 23 23"><path fill="#F35325" d="M1 1h10v10H1z"/><path fill="#81BC06" d="M12 1h10v10H12z"/><path fill="#05A6F0" d="M1 12h10v10H1z"/><path fill="#FFBA08" d="M12 12h10v10H12z"/></svg>',
];
$check = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>';
?>
<div class="auth">
    <div class="auth-card auth-card--split">
        <aside class="auth-brand">
            <div class="auth-logo">
                <span class="mark"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1 2.5 2.5 6 2.5s6-1.5 6-2.5v-5"/></svg></span>
                MyLMS
            </div>
            <h2>Satu portal untuk seluruh perjalanan akademikmu.</h2>
            <p class="auth-lead">Kelola kelas, materi, presensi, tugas, dan diskusi dalam satu tempat yang aman dan modern.</p>
            <ul class="auth-points">
                <li><?= $check ?> Kelas, materi, dan presensi terpusat</li>
                <li><?= $check ?> Pengumpulan tugas rapi dan terlacak</li>
                <li><?= $check ?> Forum diskusi dan notifikasi real-time</li>
            </ul>
            <div class="auth-partner">Portal Akademik Institusi</div>
        </aside>
        <form class="auth-form" method="post" action="<?= base_url('login') ?>">
            <h1 class="auth-title">Selamat datang kembali</h1>
            <p class="auth-subtitle">Masuk untuk melanjutkan ke dashboard Anda.</p>
            <?php if ($error = Session::flash('error')): ?>
                <div class="auth-alert auth-alert--error"><?= e($error) ?></div>
            <?php endif; ?>
            <?php if ($ok = Session::flash('success')): ?>
                <div class="auth-alert auth-alert--success"><?= e($ok) ?></div>
            <?php endif; ?>
            <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
            <div class="auth-field">
                <label>Username atau Email</label>
                <div class="auth-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6 12 13 2 6"/></svg>
                    <input type="text" name="login" placeholder="nama@kampus.ac.id" required autofocus autocomplete="username">
                </div>
            </div>
            <div class="auth-field">
                <div class="auth-label-row"><label>Kata Sandi</label><a class="auth-forgot" href="<?= base_url('lupa-password') ?>">Lupa sandi?</a></div>
                <div class="auth-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <input type="password" name="password" id="pw" placeholder="Masukkan kata sandi" required autocomplete="current-password">
                    <button type="button" class="toggle" aria-label="Tampilkan sandi" onclick="var p=document.getElementById('pw');p.type=p.type==='password'?'text':'password';">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="auth-btn">Masuk &rarr;</button>

            <?php if (!empty($providers)): ?>
                <div class="auth-divider">ATAU LANJUTKAN DENGAN</div>
                <div class="auth-sso">
                    <?php foreach ($providers as $p): ?>
                        <a class="auth-sso-btn" href="<?= e($p['url']) ?>"><?= $icons[$p['key']] ?? '' ?><span><?= e($p['label']) ?></span></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="auth-foot">Portal Akademik Institusi &copy; <?= date('Y') ?></div>
        </form>
    </div>
</div>
