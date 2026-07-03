<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;

final class ForumController extends Controller
{
    public function index(): void
    {
        $uid = (int) Auth::id();
        $role = (string) Auth::role();
        $kelasId = (int) ($_GET['kelas_id'] ?? 0);

        $kelas = $this->model('Kelas')->findAccessible($kelasId, $uid, $role);
        if ($kelas === null) {
            $this->notFound();
            return;
        }

        $topik = $this->model('ForumTopik')->forKelas($kelasId);
        $this->view('forum.index', [
            'title' => 'Forum Diskusi - MyLMS',
            'kelas' => $kelas,
            'topik' => $topik,
        ]);
    }

    public function show(): void
    {
        $uid = (int) Auth::id();
        $role = (string) Auth::role();
        $topikId = (int) ($_GET['id'] ?? 0);

        $topik = $this->model('ForumTopik')->find($topikId);
        if ($topik === null) {
            $this->notFound();
            return;
        }
        $kelas = $this->model('Kelas')->findAccessible((int) $topik['kelas_id'], $uid, $role);
        if ($kelas === null) {
            $this->notFound();
            return;
        }

        $balasan = $this->model('ForumBalasan')->forTopik($topikId);
        $this->view('forum.show', [
            'title' => ($topik['judul'] ?: 'Diskusi') . ' - MyLMS',
            'topik' => $topik,
            'balasan' => $balasan,
            'kelas' => $kelas,
        ]);
    }

    public function storeTopik(): void
    {
        $this->verifyCsrf();
        $uid = (int) Auth::id();
        $role = (string) Auth::role();
        $kelasId = (int) ($_POST['kelas_id'] ?? 0);

        $kelas = $this->model('Kelas')->findAccessible($kelasId, $uid, $role);
        if ($kelas === null) {
            $this->notFound();
            return;
        }

        $isi = trim((string) ($_POST['isi'] ?? ''));
        if ($isi === '') {
            Session::flash('error', 'Isi diskusi wajib diisi.');
            redirect(base_url('forum?kelas_id=' . $kelasId));
            return;
        }
        $judul = trim((string) ($_POST['judul'] ?? ''));
        $kategori = trim((string) ($_POST['kategori'] ?? ''));

        $topikId = $this->model('ForumTopik')->create([
            'kelas_id' => $kelasId,
            'pertemuan_id' => null,
            'dibuat_oleh' => $uid,
            'judul' => $judul === '' ? null : $judul,
            'isi' => $isi,
            'kategori' => $kategori === '' ? null : $kategori,
        ]);

        $this->notifyKelasMembers(
            $kelasId,
            $uid,
            'forum',
            'Diskusi baru di ' . $kelas['mk_nama'],
            $judul !== '' ? $judul : mb_substr($isi, 0, 80),
            'forum/topik?id=' . $topikId
        );

        Session::flash('success', 'Diskusi berhasil dibuat.');
        redirect(base_url('forum/topik?id=' . $topikId));
    }

    public function storeBalasan(): void
    {
        $this->verifyCsrf();
        $uid = (int) Auth::id();
        $role = (string) Auth::role();
        $topikId = (int) ($_POST['topik_id'] ?? 0);

        $topik = $this->model('ForumTopik')->find($topikId);
        if ($topik === null) {
            $this->notFound();
            return;
        }
        $kelas = $this->model('Kelas')->findAccessible((int) $topik['kelas_id'], $uid, $role);
        if ($kelas === null) {
            $this->notFound();
            return;
        }
        if ((int) $topik['is_locked'] === 1) {
            Session::flash('error', 'Diskusi ini telah dikunci.');
            redirect(base_url('forum/topik?id=' . $topikId));
            return;
        }

        $isi = trim((string) ($_POST['isi'] ?? ''));
        if ($isi === '') {
            Session::flash('error', 'Balasan tidak boleh kosong.');
            redirect(base_url('forum/topik?id=' . $topikId));
            return;
        }

        $this->model('ForumBalasan')->create([
            'topik_id' => $topikId,
            'parent_id' => null,
            'dibuat_oleh' => $uid,
            'isi' => $isi,
        ]);

        $ownerId = (int) $topik['dibuat_oleh'];
        if ($ownerId !== $uid) {
            $this->model('Notifikasi')->create(
                $ownerId,
                'Balasan baru pada diskusi Anda',
                mb_substr($isi, 0, 80),
                'forum',
                'forum/topik?id=' . $topikId
            );
        }

        Session::flash('success', 'Balasan terkirim.');
        redirect(base_url('forum/topik?id=' . $topikId));
    }

    private function notifyKelasMembers(
        int $kelasId,
        int $exceptUserId,
        string $tipe,
        string $judul,
        ?string $isi,
        string $link
    ): void {
        $recipients = [];
        $kelasRow = $this->model('Kelas')->find($kelasId);
        if ($kelasRow) {
            $recipients[] = (int) $kelasRow['dosen_id'];
        }
        foreach ($this->model('Kelas')->studentsForKelas($kelasId) as $s) {
            $recipients[] = (int) $s['id'];
        }

        $notif = $this->model('Notifikasi');
        foreach (array_unique($recipients) as $rid) {
            if ($rid !== $exceptUserId) {
                $notif->create($rid, $judul, $isi, $tipe, $link);
            }
        }
    }
}
