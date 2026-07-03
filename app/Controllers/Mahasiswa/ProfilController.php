<?php

namespace App\Controllers\Mahasiswa;

use App\Core\Auth;
use App\Core\Controller;
use App\Services\Ktm;

final class ProfilController extends Controller
{
    public function show(): void
    {
        $profil = $this->model('MahasiswaProfile')->withUser((int) Auth::id());
        $this->view('mahasiswa.profil', [
            'title' => 'Profil Saya - MyLMS',
            'profil' => $profil,
        ]);
    }

    public function ktmPdf(): void
    {
        $d = $this->ktmData();
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="ktm-' . preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $d['nim']) . '.pdf"');
        echo Ktm::pdf($d);
        exit;
    }

    public function ktmImage(): void
    {
        $img = Ktm::image($this->ktmData());
        header('Content-Type: ' . $img['mime']);
        header('Content-Disposition: inline; filename="ktm.png"');
        echo $img['body'];
        exit;
    }

    public function vcard(): void
    {
        $d = $this->ktmData();
        $v = "BEGIN:VCARD\r\nVERSION:3.0\r\nFN:" . $d['nama'] . "\r\nORG:MyLMS University;" . $d['program_studi'] . "\r\nTITLE:Mahasiswa\r\nNOTE:NIM " . $d['nim'] . "\r\nEMAIL:" . $d['email'] . "\r\nEND:VCARD\r\n";
        header('Content-Type: text/vcard; charset=utf-8');
        header('Content-Disposition: attachment; filename="profil-' . preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $d['nim']) . '.vcf"');
        echo $v;
        exit;
    }

    private function ktmData(): array
    {
        $p = $this->model('MahasiswaProfile')->withUser((int) Auth::id()) ?? [];
        return [
            'nama' => (string) ($p['nama_lengkap'] ?? '-'),
            'nim' => (string) ($p['nim'] ?? '-'),
            'email' => (string) ($p['email'] ?? '-'),
            'program_studi' => (string) ($p['program_studi'] ?? '-'),
            'semester' => (string) ($p['semester'] ?? '-'),
            'status' => (string) ($p['status_akademik'] ?? '-'),
        ];
    }
}
