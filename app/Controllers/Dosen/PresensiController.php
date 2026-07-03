<?php

namespace App\Controllers\Dosen;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;

final class PresensiController extends Controller
{
    private const STATUS = ['hadir', 'izin', 'sakit', 'alpa'];

    public function show(): void
    {
        $uid = (int) Auth::id();
        $pertemuanId = (int) ($_GET['pertemuan_id'] ?? 0);

        $pertemuan = $this->model('Pertemuan')->findForDosen($pertemuanId, $uid);
        if ($pertemuan === null) {
            $this->notFound();
            return;
        }

        $roster = $this->model('Presensi')
            ->rosterForPertemuan($pertemuanId, (int) $pertemuan['kelas_id']);

        $this->view('dosen.presensi', [
            'title' => 'Rekap Presensi - MyLMS',
            'pertemuan' => $pertemuan,
            'roster' => $roster,
        ]);
    }

    public function update(): void
    {
        $this->verifyCsrf();
        $uid = (int) Auth::id();
        $pertemuanId = (int) ($_POST['pertemuan_id'] ?? 0);

        $pertemuan = $this->model('Pertemuan')->findForDosen($pertemuanId, $uid);
        if ($pertemuan === null) {
            $this->notFound();
            return;
        }

        $statuses = $_POST['status'] ?? [];
        $presensi = $this->model('Presensi');
        if (is_array($statuses)) {
            foreach ($statuses as $mahasiswaId => $status) {
                if (in_array($status, self::STATUS, true)) {
                    $presensi->setStatus($pertemuanId, (int) $mahasiswaId, (string) $status);
                }
            }
        }

        Session::flash('success', 'Presensi kelas berhasil diperbarui.');
        redirect(base_url('dosen/presensi?pertemuan_id=' . $pertemuanId));
    }
}
