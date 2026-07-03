<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;

final class SettingsController extends Controller
{
    public function index(): void
    {
        $user = $this->model('User')->find((int) Auth::id());
        $notifPref = (bool) Session::get('notif_pref', true);
        $this->view('pengaturan.index', [
            'title' => 'Pengaturan Akun - MyLMS',
            'user' => $user,
            'notifPref' => $notifPref,
        ]);
    }

    public function password(): void
    {
        $this->verifyCsrf();
        $uid = (int) Auth::id();
        $user = $this->model('User')->find($uid);
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        if (!$user || !password_verify($current, (string) $user['password_hash'])) {
            Session::flash('error', 'Kata sandi lama tidak sesuai.');
            redirect(base_url('pengaturan'));
        }
        if (strlen($new) < 8) {
            Session::flash('error', 'Kata sandi baru minimal 8 karakter.');
            redirect(base_url('pengaturan'));
        }
        if ($new !== $confirm) {
            Session::flash('error', 'Konfirmasi kata sandi belum sama.');
            redirect(base_url('pengaturan'));
        }

        $this->model('User')->updatePassword($uid, password_hash($new, PASSWORD_DEFAULT));
        Session::flash('success', 'Kata sandi berhasil diperbarui.');
        redirect(base_url('pengaturan'));
    }

    public function toggle2fa(): void
    {
        $this->verifyCsrf();
        $enabled = isset($_POST['enabled']) ? 1 : 0;
        $this->model('User')->set2fa((int) Auth::id(), $enabled === 1);
        Session::flash('success', $enabled ? '2FA berhasil diaktifkan.' : '2FA berhasil dinonaktifkan.');
        redirect(base_url('pengaturan'));
    }

    public function toggleNotif(): void
    {
        $this->verifyCsrf();
        $enabled = isset($_POST['enabled']);
        Session::set('notif_pref', $enabled);
        Session::flash('success', $enabled ? 'Notifikasi diaktifkan.' : 'Notifikasi dinonaktifkan.');
        redirect(base_url('pengaturan'));
    }
}
