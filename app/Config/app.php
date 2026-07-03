<?php

// Konfigurasi aplikasi. Dipisah dari config.php lama karena helper config()
// memuat berkas berdasarkan segmen pertama kunci, mis. config('app.url')
// akan memuat berkas app/Config/app.php ini.
return [
    'name' => env('APP_NAME', 'MyLMS'),
    // Penanda build agar mudah memastikan versi mana yang sedang aktif di server.
    'build' => 'fixed10',
    'env' => env('APP_ENV', 'production'),
    'debug' => env('APP_DEBUG', 'false') === 'true',
    // Sesuaikan jika lokasi proyek berbeda. Kosongkan untuk memakai .env.
    'url' => env('APP_URL', 'http://localhost/mylms/public'),

    // Deskripsi singkat untuk metadata SEO (dipakai di <meta description>, OG, dsb).
    'description' => env(
        'APP_DESCRIPTION',
        'MyLMS adalah portal akademik modern untuk mahasiswa dan dosen: kelas, pertemuan, materi, presensi, tugas, dan forum diskusi dalam satu tempat.'
    ),

    // ==== Login SSO (OAuth 2.0) ====
    // Isi kredensial di .env untuk mengaktifkan. Bila kosong, tombol SSO tetap
    // tampil namun akan menampilkan pesan "belum dikonfigurasi" (tanpa crash).
    'oauth' => [
        'google' => [
            'label' => 'Google',
            'client_id' => env('GOOGLE_CLIENT_ID', ''),
            'client_secret' => env('GOOGLE_CLIENT_SECRET', ''),
            'redirect' => env('GOOGLE_REDIRECT_URI', ''),
            'scope' => 'openid email profile',
            'auth_url' => 'https://accounts.google.com/o/oauth2/v2/auth',
            'token_url' => 'https://oauth2.googleapis.com/token',
            'userinfo_url' => 'https://openidconnect.googleapis.com/v1/userinfo',
        ],
        'microsoft' => [
            'label' => 'Microsoft',
            'client_id' => env('MICROSOFT_CLIENT_ID', ''),
            'client_secret' => env('MICROSOFT_CLIENT_SECRET', ''),
            'redirect' => env('MICROSOFT_REDIRECT_URI', ''),
            'scope' => 'openid email profile User.Read',
            'auth_url' => 'https://login.microsoftonline.com/common/oauth2/v2.0/authorize',
            'token_url' => 'https://login.microsoftonline.com/common/oauth2/v2.0/token',
            'userinfo_url' => 'https://graph.microsoft.com/oidc/userinfo',
        ],
    ],
];
