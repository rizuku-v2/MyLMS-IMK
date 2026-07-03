<?php

namespace App\Controllers\Dosen;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;

final class MateriController extends Controller
{
    private const TIPE = ['pdf', 'video', 'tautan', 'dokumen', 'lainnya'];

    public function store(): void
    {
        $this->verifyCsrf();
        $uid = (int) Auth::id();
        $pertemuanId = (int) ($_POST['pertemuan_id'] ?? 0);

        $pertemuan = $this->model('Pertemuan')->findForDosen($pertemuanId, $uid);
        if ($pertemuan === null) {
            $this->notFound();
            return;
        }
        $kelasId = (int) $pertemuan['kelas_id'];

        $judul = trim((string) ($_POST['judul'] ?? ''));
        if ($judul === '') {
            Session::flash('error', 'Judul materi wajib diisi.');
            redirect(base_url('dosen/kelas/show?id=' . $kelasId));
            return;
        }

        $tipe = (string) ($_POST['tipe'] ?? 'lainnya');
        if (!in_array($tipe, self::TIPE, true)) {
            $tipe = 'lainnya';
        }

        $fileUrl = trim((string) ($_POST['file_url'] ?? ''));

        $this->model('Materi')->create([
            'pertemuan_id' => $pertemuanId,
            'judul' => $judul,
            'tipe' => $tipe,
            'file_url' => $fileUrl === '' ? null : $fileUrl,
            'uploaded_by' => $uid,
        ]);

        Session::flash('success', 'Materi berhasil ditambahkan.');
        redirect(base_url('dosen/kelas/show?id=' . $kelasId));
    }
}
