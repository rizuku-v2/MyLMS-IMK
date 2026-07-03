<?php

namespace App\Controllers\Mahasiswa;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;

final class TugasController extends Controller
{
    private const MAX_BYTES = 10485760; // 10 MB
    private const ALLOWED_EXT = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'zip', 'rar', 'png', 'jpg', 'jpeg'];

    public function index(): void
    {
        $tugas = $this->model('Tugas')->forMahasiswa((int) Auth::id());
        $this->view('mahasiswa.tugas.index', [
            'title' => 'Tugas Saya - MyLMS',
            'tugas' => $tugas,
        ]);
    }

    public function show(): void
    {
        $uid = (int) Auth::id();
        $tugasId = (int) ($_GET['id'] ?? 0);

        $tugas = $this->model('Tugas')->findForMahasiswa($tugasId, $uid);
        if ($tugas === null) {
            $this->notFound();
            return;
        }

        $sub = $this->model('TugasPengumpulan')->forMahasiswa($tugasId, $uid);
        $kelas = $this->model('Kelas')->findForMahasiswa((int) $tugas['kelas_id'], $uid);
        $this->view('mahasiswa.tugas.show', [
            'title' => $tugas['judul'] . ' - MyLMS',
            'tugas' => $tugas,
            'sub' => $sub,
            'kelas' => $kelas,
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();

        $uid = (int) Auth::id();
        $tugasId = (int) ($_POST['tugas_id'] ?? 0);

        $tugas = $this->model('Tugas')->findForMahasiswa($tugasId, $uid);
        if ($tugas === null) {
            $this->notFound();
            return;
        }

        $existing = $this->model('TugasPengumpulan')->forMahasiswa($tugasId, $uid);
        if ($existing !== null && $existing['status'] === 'dinilai') {
            Session::flash('error', 'Tugas sudah dinilai dan tidak dapat dikumpulkan ulang.');
            $this->backToTugas($tugasId);
            return;
        }

        $file = $_FILES['berkas'] ?? null;
        if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            Session::flash('error', 'Berkas wajib diunggah.');
            $this->backToTugas($tugasId);
            return;
        }
        if ((int) $file['size'] > self::MAX_BYTES) {
            Session::flash('error', 'Ukuran berkas melebihi batas 10 MB.');
            $this->backToTugas($tugasId);
            return;
        }

        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXT, true)) {
            Session::flash('error', 'Format berkas tidak diizinkan.');
            $this->backToTugas($tugasId);
            return;
        }

        $dir = BASE_PATH . '/storage/uploads/tugas';
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            Session::flash('error', 'Gagal menyiapkan folder penyimpanan.');
            $this->backToTugas($tugasId);
            return;
        }

        $safeName = 'tugas' . $tugasId . '_mhs' . $uid . '_' . time() . '.' . $ext;
        $destination = $dir . '/' . $safeName;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            Session::flash('error', 'Gagal menyimpan berkas.');
            $this->backToTugas($tugasId);
            return;
        }

        $terlambat = !empty($tugas['deadline']) && time() > strtotime((string) $tugas['deadline']);
        $this->model('TugasPengumpulan')->submit(
            $tugasId,
            $uid,
            'storage/uploads/tugas/' . $safeName,
            (string) $file['name'],
            (int) ceil((int) $file['size'] / 1024),
            $terlambat
        );

        // Beri tahu dosen pengampu bahwa ada pengumpulan baru.
        $kelasRow = $this->model('Kelas')->find((int) $tugas['kelas_id']);
        if ($kelasRow) {
            $this->model('Notifikasi')->create(
                (int) $kelasRow['dosen_id'],
                'Pengumpulan tugas baru',
                (string) Session::get('nama') . ' - ' . $tugas['judul'],
                'tugas',
                'dosen/tugas/show?id=' . $tugasId
            );
        }

        Session::flash(
            'success',
            $terlambat
                ? 'Tugas berhasil dikumpulkan, tetapi tercatat terlambat.'
                : 'Tugas berhasil dikumpulkan.'
        );
        $this->backToTugas($tugasId);
    }

    private function backToTugas(int $tugasId): void
    {
        redirect(base_url('mahasiswa/tugas/show?id=' . $tugasId));
    }
}
