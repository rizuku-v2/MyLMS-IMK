<?php
use App\Core\Session;
$title = 'Lupa Kata Sandi - MyLMS';
$metaDescription = 'Pulihkan akses akun MyLMS Anda. Masukkan email kampus untuk menerima tautan pemulihan kata sandi.';
?>
<div class="auth">
    <div class="auth-card auth-card--single">
        <form class="auth-form" method="post" action="<?= base_url('lupa-password') ?>">
            <a class="back-top" href="<?= base_url('login') ?>">&larr; Kembali ke halaman masuk</a>
            <div class="auth-logo" style="margin-bottom:16px">
                <span class="mark"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c0 1 2.5 2.5 6 2.5s6-1.5 6-2.5v-5"/></svg></span>
                MyLMS
            </div>
            <h1 class="auth-title">Lupa kata sandi?</h1>
            <p class="auth-subtitle">Masukkan email kampus Anda. Kami akan mengirim tautan untuk mengatur ulang kata sandi.</p>
            <?php if ($error = Session::flash('error')): ?>
                <div class="auth-alert auth-alert--error"><?= e($error) ?></div>
            <?php endif; ?>
            <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
            <div class="auth-field">
                <label>Email</label>
                <div class="auth-input">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 6 12 13 2 6"/></svg>
                    <input type="email" name="email" placeholder="nama@kampus.ac.id" required autofocus autocomplete="email">
                </div>
            </div>
            <button type="submit" class="auth-btn">Kirim tautan pemulihan</button>
            <div class="auth-foot">Ingat kata sandimu? <a href="<?= base_url('login') ?>">Masuk di sini</a></div>
        </form>
    </div>
</div>
