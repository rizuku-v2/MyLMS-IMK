<?php
/* Layout utama */
$appName = (string) config('app.name', 'MyLMS');
$pageTitle = $title ?? $appName;
$desc = $metaDescription ?? (string) config('app.description', 'Portal akademik modern untuk mahasiswa dan dosen.');
$currentUrl = base_url(ltrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/'));
// Favicon SVG (topi wisuda) sebagai data URI agar tanpa berkas tambahan.
$favicon = 'data:image/svg+xml,' . rawurlencode(
    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><rect width="24" height="24" rx="5" fill="#3b82f6"/><g fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8 12 4 3 8l9 4 9-4z"/><path d="M6.5 10.5V15c0 .9 2.5 2.2 5.5 2.2S17.5 15.9 17.5 15v-4.5"/></g></svg>'
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($desc) ?>">
    <meta name="author" content="<?= e($appName) ?>">
    <meta name="theme-color" content="#070b14">
    <meta name="color-scheme" content="dark light">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= e($currentUrl) ?>">
    <link rel="icon" type="image/svg+xml" href="<?= $favicon ?>">
    <link rel="apple-touch-icon" href="<?= $favicon ?>">
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($appName) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($desc) ?>">
    <meta property="og:url" content="<?= e($currentUrl) ?>">
    <meta property="og:locale" content="id_ID">
    <!-- Twitter -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($desc) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/vendor/font-awesome.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
</head>
<body>
<?php if (\App\Core\Auth::isImpersonating()): ?>
<div class="imp-banner">
    <span><i class="fa fa-user-secret"></i> Anda beroperasi sebagai <b><?= e((string) \App\Core\Session::get('nama')) ?></b> &mdash; mode admin (<?= e((string) \App\Core\Auth::impersonatorName()) ?>).</span>
    <form method="post" action="<?= base_url('impersonate/stop') ?>">
        <input type="hidden" name="_csrf" value="<?= e(\App\Core\Csrf::token()) ?>">
        <button type="submit">Kembali ke Admin</button>
    </form>
</div>
<?php endif; ?>
<?= $content ?? '' ?>
<script src="<?= asset('assets/vendor/sweetalert2.all.min.js') ?>"></script>
<script src="<?= asset('assets/js/app.js') ?>"></script>
<script>
(function () {
    if (typeof Swal === 'undefined' || !window.__mylmsFlash) return;
    var f = window.__mylmsFlash;
    var Toast = Swal.mixin({
        toast: true, position: 'top-end', showConfirmButton: false,
        timer: 3200, timerProgressBar: true, background: '#111a2e', color: '#e6edf7'
    });
    if (f.success) Toast.fire({ icon: 'success', title: f.success });
    if (f.error) Toast.fire({ icon: 'error', title: f.error });
})();
</script>
</body>
</html>
