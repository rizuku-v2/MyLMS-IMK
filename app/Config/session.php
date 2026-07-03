<?php

// Konfigurasi sesi. Berkas ini wajib ada karena Session::start() memanggil
// config('session.name'), yang memuat app/Config/session.php.
return [
    'name' => env('SESSION_NAME', 'mylms_session'),
    'lifetime' => (int) env('SESSION_LIFETIME', '7200'),
];
