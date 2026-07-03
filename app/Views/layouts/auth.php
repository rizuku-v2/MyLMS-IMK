<?php
/* Layout khusus halaman autentikasi (login & reset password). Standalone,
   tanpa navbar aplikasi, memuat app.css (variabel tema) + auth.css. */
$appName = (string) config('app.name', 'MyLMS');
$pageTitle = $title ?? $appName;
$desc = $metaDescription ?? (string) config('app.description', 'Portal akademik modern untuk mahasiswa dan dosen.');
$currentUrl = base_url(ltrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/'));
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
    <meta name="color-scheme" content="dark">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= e($currentUrl) ?>">
    <link rel="icon" type="image/svg+xml" href="<?= $favicon ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($appName) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($desc) ?>">
    <meta property="og:url" content="<?= e($currentUrl) ?>">
    <meta property="og:locale" content="id_ID">
    <meta name="twitter:card" content="summary">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php
    // Muat CSS via <link> (dengan cache-busting) SEKALIGUS sisipkan inline
    // sebagai jaring pengaman. Jika path aset salah di server tertentu,
    // versi inline memastikan halaman tetap bertema. auth.css sudah mandiri
    // (punya variabel :root sendiri) sehingga tidak bergantung pada app.css.
    $authCssFile = BASE_PATH . '/public/assets/css/auth.css';
    $authCss = is_file($authCssFile) ? file_get_contents($authCssFile) : '';
    ?>
    <link rel="stylesheet" href="<?= asset('assets/css/auth.css') ?>">
    <?php if ($authCss !== ''): ?><style id="auth-inline-css"><?= $authCss ?></style><?php endif; ?>
    <!-- MyLMS build: <?= e((string) config('app.build', 'dev')) ?> | css: <?= e(asset('assets/css/auth.css')) ?> -->
</head>
<body>
<?= $content ?? '' ?>
<div class="auth-build">MyLMS build <?= e((string) config('app.build', 'dev')) ?></div>
</body>
</html>
