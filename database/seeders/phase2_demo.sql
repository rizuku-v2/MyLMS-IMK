-- =====================================================================
-- MyLMS - Data demo Fase 2 (mahasiswa)
-- Jalankan SETELAH mengimpor mylms.sql.
-- Aman dijalankan ulang karena memakai INSERT IGNORE.
-- Mengisi pertemuan, materi, dan tugas untuk kelas IMK - A (id 1).
-- =====================================================================
USE mylms;

INSERT IGNORE INTO pertemuan
    (id, kelas_id, urutan, judul, deskripsi, tanggal, jam_mulai, jam_selesai, ruang, presensi_buka, presensi_tutup, is_published)
VALUES
    (1, 1, 1, 'Pengantar IMK', 'Konsep dasar interaksi manusia dan komputer serta ruang lingkupnya.', '2025-09-01', '08:00:00', '10:30:00', 'Lab Multimedia 2', '2025-09-01 07:45:00', '2030-12-31 23:59:00', 1),
    (2, 1, 2, 'Prinsip Usability', 'Sepuluh heuristik Nielsen dan teknik evaluasi usability.', '2025-09-08', '08:00:00', '10:30:00', 'Lab Multimedia 2', '2025-09-08 07:45:00', '2030-12-31 23:59:00', 1),
    (3, 1, 3, 'Desain Antarmuka', 'Pola desain antarmuka, wireframe, dan prototyping.', '2025-09-15', '08:00:00', '10:30:00', 'Lab Multimedia 2', NULL, NULL, 1);

INSERT IGNORE INTO materi
    (id, pertemuan_id, judul, tipe, file_url, uploaded_by)
VALUES
    (1, 1, 'Slide Pengantar IMK', 'pdf', 'https://example.com/materi/imk-01.pdf', 2),
    (2, 1, 'Video Orientasi Mata Kuliah', 'video', 'https://example.com/materi/imk-intro', 2),
    (3, 2, 'Slide Usability Heuristics', 'pdf', 'https://example.com/materi/imk-02.pdf', 2),
    (4, 3, 'Template Wireframe', 'dokumen', 'https://example.com/materi/wireframe-template', 2);

INSERT IGNORE INTO tugas
    (id, kelas_id, pertemuan_id, dibuat_oleh, judul, instruksi, bobot, format_berkas, tipe, skala_min, skala_max, deadline, is_published)
VALUES
    (1, 1, 2, 2, 'Analisis Usability Aplikasi', 'Pilih satu aplikasi mobile, lakukan evaluasi dengan sepuluh heuristik Nielsen, lalu tulis laporan tiga sampai lima halaman dalam format PDF.', 20.00, 'pdf', 'individu', 0, 100, '2030-12-31 23:59:00', 1),
    (2, 1, 3, 2, 'Wireframe Fitur Aplikasi', 'Buat wireframe low fidelity untuk satu fitur aplikasi pilihanmu. Unggah dalam format PDF atau PNG.', 15.00, 'pdf,png', 'individu', 0, 100, '2025-09-20 23:59:00', 1);
