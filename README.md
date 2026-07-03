# MyLMS

Learning Management System (LMS) berbasis PHP dengan arsitektur MVC ringan tanpa framework berat. Satu pintu login untuk admin, dosen, dan mahasiswa; peran dideteksi otomatis dari kolom `role`.

> Tema gelap modern, responsif, dan siap dikembangkan (scalable).

## Fitur utama

- **Autentikasi**: login username/email + kata sandi, proteksi brute force (kunci sementara), dan tombol SSO Google/Microsoft (OAuth 2.0, aktif bila kredensial diisi).
- **Reset kata sandi**: halaman lupa kata sandi dengan tema mandiri (CSS disisipkan inline sehingga tidak pernah gagal tampil).
- **Peran Mahasiswa**: dashboard, daftar kelas, detail kelas, pertemuan, materi, presensi, daftar tugas, pengumpulan tugas, profil + KTM.
- **Peran Dosen**: dashboard, kelas, pertemuan & materi, rekap presensi, buat/nilai tugas.
- **Peran Admin**: dashboard statistik, kelola pengguna (CRUD + aktif/nonaktif), dan **Impersonasi** ("Masuk sebagai" dosen/mahasiswa untuk membuat atau mengumpulkan tugas atas nama mereka, lalu kembali ke akun admin lewat banner).
- **Forum & Notifikasi**: diskusi per kelas dan notifikasi lonceng.
- **Keamanan**: proteksi CSRF di semua form POST, PDO prepared statements, cookie sesi httponly + samesite, folder `storage/` di luar document root.

## Kebutuhan

- PHP 8.1 atau lebih baru (ext-pdo_mysql)
- MySQL / MariaDB (mis. via XAMPP)

## Cara menjalankan (XAMPP)

1. Salin folder proyek ke `C:\xampp\htdocs\mylms`.
2. Buat database, lalu impor `database/migrations/mylms.sql` melalui phpMyAdmin. Untuk data contoh tambahan, impor juga `database/seeders/phase2_demo.sql`.
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan kredensial database (`DB_*`).
4. Buka `http://localhost/mylms/public/`.

Untuk produksi, arahkan document root web server langsung ke folder `public/` agar folder `app/` dan `storage/` tidak dapat diakses publik.

## Akun uji coba

Semua akun demo memakai kata sandi: **`password`**

| Peran | Email |
|-----------|--------------------------|
| Admin | admin@univ.ac.id |
| Dosen | septia@univ.ac.id |
| Mahasiswa | felix@univ.ac.id |

(ada 22 akun contoh; lihat `database/migrations/mylms.sql`).

## Impersonasi admin (uji cepat)

1. Login sebagai `admin@univ.ac.id`.
2. Di Dashboard Admin, gunakan panel **"Jalankan sebagai Pengguna"**, atau buka **Kelola Pengguna** lalu klik **"Masuk sebagai"** pada baris dosen/mahasiswa.
3. Kamu kini beroperasi sebagai pengguna itu (mis. membuat tugas sebagai dosen atau mengumpulkan tugas sebagai mahasiswa).
4. Klik **"Kembali ke Admin"** pada banner di atas halaman untuk mengakhiri.

## SSO (opsional)

Isi `GOOGLE_CLIENT_ID/SECRET/REDIRECT_URI` dan/atau `MICROSOFT_CLIENT_ID/SECRET/REDIRECT_URI` di `.env`. Bila kosong, tombol SSO tetap tampil namun menampilkan pesan "belum dikonfigurasi" tanpa error.

## Struktur proyek

```
app/
  Config/       konfigurasi (app, database, session, env loader)
  Core/         kerangka inti: Router, PDO, Auth, Session, View, Middleware
  Controllers/  Admin, Dosen, Mahasiswa, + Auth/Forum/Notifikasi/Settings
  Models/       lapisan data (PDO)
  Views/        template (layouts, partials, per-peran)
  Helpers/      fungsi global (base_url, asset, e, config, ...)
  routes/       web.php (definisi rute)
public/         document root: front controller + aset (css/js/vendor)
storage/        uploads, logs, cache (di luar document root)
database/       migrasi & seeder SQL
```

## Catatan teknis

- `base_url()`/`asset()` mendeteksi lokasi otomatis dari request; set `APP_URL` di `.env` untuk memaksa.
- Penanda versi build tampil di pojok halaman login/reset dan di komentar HTML `<head>` untuk memudahkan verifikasi versi yang aktif.
- Semua tombol memakai kelas eksplisit (`.btn-primary`, `.btn-sm`, `.btn-ghost`, `.btn-amber`, `.btn-logout`); gaya tombol submit default dibungkus `:where()` agar tidak menimpa tombol ber-kelas.
