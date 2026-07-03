<?php

namespace App\Controllers\Dosen;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;

final class PertemuanController extends Controller
{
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
            Session::flash('error', 'Judul pertemuan wajib diisi.');
            $this->back($kelasId);
            return;
        }

        $pertemuan = $this->model('Pertemuan');
        $pertemuan->create([
            'kelas_id' => $kelasId,
            'urutan' => $pertemuan->nextUrutan($kelasId),
            'judul' => $judul,
            'deskripsi' => self::nv($_POST['deskripsi'] ?? ''),
            'tanggal' => self::nv($_POST['tanggal'] ?? ''),
            'jam_mulai' => self::nv($_POST['jam_mulai'] ?? ''),
            'jam_selesai' => self::nv($_POST['jam_selesai'] ?? ''),
            'ruang' => self::nv($_POST['ruang'] ?? ''),
            'presensi_buka' => self::ndt($_POST['presensi_buka'] ?? ''),
            'presensi_tutup' => self::ndt($_POST['presensi_tutup'] ?? ''),
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
        ]);

        Session::flash('success', 'Pertemuan berhasil ditambahkan.');
        $this->back($kelasId);
    }

    private static function nv(string $v): ?string
    {
        $v = trim($v);
        return $v === '' ? null : $v;
    }

    private static function ndt(string $v): ?string
    {
        $v = trim($v);
        if ($v === '') {
            return null;
        }
        return str_replace('T', ' ', $v);
    }

    private function back(int $kelasId): void
    {
        redirect(base_url('dosen/kelas/show?id=' . $kelasId));
    }
}
