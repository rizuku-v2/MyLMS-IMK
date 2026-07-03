<?php

use App\Core\Router;
use App\Core\Middleware\AuthMiddleware;
use App\Core\Middleware\RoleMiddleware;
use App\Controllers\AuthController;
use App\Controllers\ForumController;
use App\Controllers\NotifikasiController;
use App\Controllers\SettingsController;
use App\Controllers\Admin\DashboardController as AdminDashboard;
use App\Controllers\Admin\UserController as AdminUser;
use App\Controllers\Mahasiswa\DashboardController as MahasiswaDashboard;
use App\Controllers\Mahasiswa\KelasController as MahasiswaKelas;
use App\Controllers\Mahasiswa\PresensiController as MahasiswaPresensi;
use App\Controllers\Mahasiswa\TugasController as MahasiswaTugas;
use App\Controllers\Mahasiswa\ProfilController as MahasiswaProfil;
use App\Controllers\Dosen\DashboardController as DosenDashboard;
use App\Controllers\Dosen\KelasController as DosenKelas;
use App\Controllers\Dosen\PertemuanController as DosenPertemuan;
use App\Controllers\Dosen\MateriController as DosenMateri;
use App\Controllers\Dosen\PresensiController as DosenPresensi;
use App\Controllers\Dosen\TugasController as DosenTugas;

return function (Router $router): void {
    $router->get('/', [AuthController::class, 'showLogin']);
    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->post('/logout', [AuthController::class, 'logout']);
    $router->get('/lupa-password', [AuthController::class, 'showForgot']);
    $router->post('/lupa-password', [AuthController::class, 'sendForgot']);

    // Login SSO (OAuth 2.0)
    $router->get('/auth/google/redirect', [AuthController::class, 'googleRedirect']);
    $router->get('/auth/google/callback', [AuthController::class, 'googleCallback']);
    $router->get('/auth/microsoft/redirect', [AuthController::class, 'microsoftRedirect']);
    $router->get('/auth/microsoft/callback', [AuthController::class, 'microsoftCallback']);

    $mhs = [[RoleMiddleware::class, 'mahasiswa']];
    $router->get('/mahasiswa/dashboard', [MahasiswaDashboard::class, 'index'], $mhs);
    $router->get('/mahasiswa/kelas', [MahasiswaKelas::class, 'index'], $mhs);
    $router->get('/mahasiswa/kelas/show', [MahasiswaKelas::class, 'show'], $mhs);
    $router->get('/mahasiswa/kelas/tugas', [MahasiswaKelas::class, 'tugas'], $mhs);
    $router->get('/mahasiswa/pertemuan/show', [MahasiswaKelas::class, 'pertemuan'], $mhs);
    $router->get('/mahasiswa/presensi', [MahasiswaPresensi::class, 'index'], $mhs);
    $router->post('/mahasiswa/presensi', [MahasiswaPresensi::class, 'store'], $mhs);
    $router->get('/mahasiswa/tugas', [MahasiswaTugas::class, 'index'], $mhs);
    $router->get('/mahasiswa/tugas/show', [MahasiswaTugas::class, 'show'], $mhs);
    $router->post('/mahasiswa/tugas/submit', [MahasiswaTugas::class, 'store'], $mhs);
    $router->get('/mahasiswa/profil', [MahasiswaProfil::class, 'show'], $mhs);
    $router->get('/mahasiswa/profil/vcard', [MahasiswaProfil::class, 'vcard'], $mhs);
    $router->get('/mahasiswa/ktm/pdf', [MahasiswaProfil::class, 'ktmPdf'], $mhs);
    $router->get('/mahasiswa/ktm/image', [MahasiswaProfil::class, 'ktmImage'], $mhs);

    $dsn = [[RoleMiddleware::class, 'dosen']];
    $router->get('/dosen/dashboard', [DosenDashboard::class, 'index'], $dsn);
    $router->get('/dosen/kelas', [DosenKelas::class, 'index'], $dsn);
    $router->get('/dosen/kelas/show', [DosenKelas::class, 'show'], $dsn);
    $router->post('/dosen/pertemuan/store', [DosenPertemuan::class, 'store'], $dsn);
    $router->post('/dosen/materi/store', [DosenMateri::class, 'store'], $dsn);
    $router->get('/dosen/presensi', [DosenPresensi::class, 'show'], $dsn);
    $router->post('/dosen/presensi', [DosenPresensi::class, 'update'], $dsn);
    $router->get('/dosen/tugas/create', [DosenTugas::class, 'create'], $dsn);
    $router->post('/dosen/tugas/store', [DosenTugas::class, 'store'], $dsn);
    $router->get('/dosen/tugas/show', [DosenTugas::class, 'show'], $dsn);
    $router->post('/dosen/tugas/grade', [DosenTugas::class, 'grade'], $dsn);

    $auth = [[AuthMiddleware::class]];
    $router->get('/forum', [ForumController::class, 'index'], $auth);
    $router->get('/forum/topik', [ForumController::class, 'show'], $auth);
    $router->post('/forum/topik/store', [ForumController::class, 'storeTopik'], $auth);
    $router->post('/forum/balasan/store', [ForumController::class, 'storeBalasan'], $auth);
    $router->post('/impersonate/stop', [AuthController::class, 'stopImpersonate'], $auth);
    $router->get('/notifikasi', [NotifikasiController::class, 'index'], $auth);
    $router->get('/pengaturan', [SettingsController::class, 'index'], $auth);
    $router->post('/pengaturan/password', [SettingsController::class, 'password'], $auth);
    $router->post('/pengaturan/2fa', [SettingsController::class, 'toggle2fa'], $auth);
    $router->post('/pengaturan/notifikasi', [SettingsController::class, 'toggleNotif'], $auth);

    $adm = [[RoleMiddleware::class, 'admin']];
    $router->get('/admin/dashboard', [AdminDashboard::class, 'index'], $adm);
    $router->get('/admin/users', [AdminUser::class, 'index'], $adm);
    $router->get('/admin/users/create', [AdminUser::class, 'create'], $adm);
    $router->post('/admin/users/store', [AdminUser::class, 'store'], $adm);
    $router->get('/admin/users/edit', [AdminUser::class, 'edit'], $adm);
    $router->post('/admin/users/update', [AdminUser::class, 'update'], $adm);
    $router->post('/admin/users/toggle', [AdminUser::class, 'toggle'], $adm);
    $router->post('/admin/users/impersonate', [AdminUser::class, 'impersonate'], $adm);
};
