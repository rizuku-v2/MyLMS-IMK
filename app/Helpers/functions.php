<?php

if (!function_exists('env')) {
    function env(string $key, ?string $default = null): ?string
    {
        $value = getenv($key);
        return $value === false ? $default : $value;
    }
}

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        static $cache = [];
        [$file, $path] = array_pad(explode('.', $key, 2), 2, null);
        if (!isset($cache[$file])) {
            $cache[$file] = require BASE_PATH . "/app/Config/{$file}.php";
        }
        $data = $cache[$file];
        if ($path === null) {
            return $data;
        }
        foreach (explode('.', $path) as $segment) {
            if (is_array($data) && array_key_exists($segment, $data)) {
                $data = $data[$segment];
            } else {
                return $default;
            }
        }
        return $data;
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('base_url')) {
    function base_url(string $path = ''): string
    {
        // Jika APP_URL diisi manual di .env, hormati nilai itu.
        $explicit = trim((string) env('APP_URL', ''));
        if ($explicit !== '') {
            return rtrim($explicit, '/') . '/' . ltrim($path, '/');
        }
        // Selain itu, deteksi otomatis dari request agar aset & tautan selalu
        // benar di mana pun proyek dipasang (subfolder, port, atau host apa pun).
        $https = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
            || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
        $scheme = $https ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $dir = rtrim($dir, '/');
        return $scheme . '://' . $host . $dir . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    // Seperti base_url(), tapi menambahkan ?v=<waktu-modifikasi-file> agar
    // browser selalu mengambil versi terbaru (anti-cache basi).
    function asset(string $path): string
    {
        $file = BASE_PATH . '/public/' . ltrim($path, '/');
        $version = is_file($file) ? (string) filemtime($file) : (string) time();
        return base_url($path) . '?v=' . $version;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }
}
