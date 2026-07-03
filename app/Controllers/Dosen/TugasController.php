<?php

namespace App\Controllers\Dosen;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;

final class TugasController extends Controller
{
    public function create(): void
    {
        $uid = (int) Auth::id();
        $kelasId = (int) ($_GET['kelas_id'] ?? 0);

        $kelas = $this->model('Kelas')->findForDosen($kelasId, $uid);
        if ($kelas === null) {
            $this->notFound();
            return;
        }

        $pertemuan = $this->model('Pertemuan')->forKelas($kelasId, true);

        $this->view('dosen.tugas.create', [
            'title' => 'Buat Tugas - MyLMS',
            'kelas' => $kelas,
            'pertemuan' => $pertemuan,
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $uid = (int) Auth::id();
        $kelasId = (int) ($_POST['kelas_id'] ?? 0);

        $kelas = $this->model('Kelas')->findForDosen($kelasId, $uid);
        if ($kelas === null) {
            $this->notFound();
            return;
        }

        $judul = trim((string) ($_POST['judul'] ?? ''));
        if ($judul === '') {
            Session::flash('error', 'Judul tugas wajib diisi.');
            redirect(base_url('dosen/tugas/create?kelas_id=' . $kelasId));
            return;
        }

        $pertemuanId = (int) ($_POST['pertemuan_id'] ?? 0);
        $instruksi = trim((string) ($_POST['instruksi'] ?? ''));
        $formatBerkas = trim((string) ($_POST['format_berkas'] ?? ''));
        $tipe = ($_POST['tipe'] ?? 'individu') === 'kelompok' ? 'kelompok' : 'individu';
        $deadline = trim((string) ($_POST['deadline'] ?? ''));
        $publish = isset($_POST['is_published']) ? 1 : 0;

        $newId = $this->model('Tugas')->create([
            'kelas_id' => $kelasId,
            'pertemuan_id' => $pertemuanId > 0 ? $pertemuanId : null,
            'dibuat_oleh' => $uid,
            'judul' => $judul,
            'instruksi' => $instruksi === '' ? null : $instruksi,
            'bobot' => is_numeric($_POST['bobot'] ?? '') ? (float) $_POST['bobot'] : null,
            'format_berkas' => $formatBerkas === '' ? null : $formatBerkas,
            'tipe' => $tipe,
            'skala_min' => 0,
            'skala_max' => is_numeric($_POST['skala_max'] ?? '') ? (int) $_POST['skala_max'] : 100,
            'deadline' => $deadline === '' ? null : str_replace('T', ' ', $deadline),
            'is_published' => $publish,
        ]);

        // Beri tahu mahasiswa hanya jika tugas langsung dipublikasikan.
        if ($publish === 1) {
            $notif = $this->model('Notifikasi');
            foreach ($this->model('Kelas')->studentsForKelas($kelasId) as $s) {
                $notif->create(
                    (int) $s['id'],
                    'Tugas baru: ' . $judul,
                    (string) $kelas['mk_nama'],
                    'tugas',
                    'mahasiswa/tugas/show?id=' . $newId
                );
            }
        }

        Session::flash('success', 'Tugas berhasil dibuat.');
        redirect(base_url('dosen/tugas/show?id=' . $newId));
    }

    public function show(): void
    {
        $uid = (int) Auth::id();
        $tugasId = (int) ($_GET['id'] ?? 0);

        $tugas = $this->model('Tugas')->findForDosen($tugasId, $uid);
        if ($tugas === null) {
            $this->notFound();
            return;
        }

        $submissions = $this->model('TugasPengumpulan')->forTugas($tugasId);

        $this->view('dosen.tugas.show', [
            'title' => $tugas['judul'] . ' - MyLMS',
            'tugas' => $tugas,
            'submissions' => $submissions,
        ]);
    }

    public function grade(): void
    {
        $this->verifyCsrf();
        $uid = (int) Auth::id();
        $tugasId = (int) ($_POST['tugas_id'] ?? 0);

        $tugas = $this->model('Tugas')->findForDosen($tugasId, $uid);
        if ($tugas === null) {
            $this->notFound();
            return;
        }

        $mahasiswaId = (int) ($_POST['mahasiswa_id'] ?? 0);
        if ($mahasiswaId <= 0 || !is_numeric($_POST['nilai'] ?? '')) {
            Session::flash('error', 'Nilai tidak valid.');
            redirect(base_url('dosen/tugas/show?id=' . $tugasId));
            return;
        }

        $nilai = (float) $_POST['nilai'];
        $max = (float) ($tugas['skala_max'] ?? 100);
        if ($nilai < 0) {
            $nilai = 0.0;
        }
        if ($nilai > $max) {
            $nilai = $max;
        }

        $feedback = trim((string) ($_POST['feedback'] ?? ''));
        $this->model('TugasPengumpulan')->grade(
            $tugasId,
            $mahasiswaId,
            $nilai,
            $feedback === '' ? null : $feedback,
            $uid
        );

        $this->model('Notifikasi')->create(
            $mahasiswaId,
            'Tugas dinilai: ' . $tugas['judul'],
            'Nilai Anda: ' . $nilai,
            'tugas',
            'mahasiswa/tugas/show?id=' . $tugasId
        );

        Session::flash('success', 'Nilai berhasil disimpan.');
        redirect(base_url('dosen/tugas/show?id=' . $tugasId));
    }
}
