<?php

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;

final class UserController extends Controller
{
    private const ROLES = ['admin', 'dosen', 'mahasiswa'];

    public function index(): void
    {
        $role = (string) ($_GET['role'] ?? '');
        $q = trim((string) ($_GET['q'] ?? ''));
        if ($role !== '' && !in_array($role, self::ROLES, true)) {
            $role = '';
        }

        $users = $this->model('Pengguna')->list($role === '' ? null : $role, $q);
        $this->view('admin.users.index', [
            'title' => 'Kelola Pengguna - MyLMS',
            'users' => $users,
            'filterRole' => $role,
            'q' => $q,
        ]);
    }

    public function create(): void
    {
        $this->view('admin.users.form', [
            'title' => 'Tambah Pengguna - MyLMS',
            'mode' => 'create',
            'user' => ['id' => 0, 'email' => '', 'username' => '', 'role' => 'mahasiswa',
                       'nama_lengkap' => '', 'no_telepon' => '', 'is_active' => 1],
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();
        $data = $this->readInput();
        $errors = $this->validate($data, 0, true);

        if ($errors !== []) {
            Session::flash('error', implode(' ', $errors));
            redirect(base_url('admin/users/create'));
            return;
        }

        $data['password_hash'] = password_hash((string) $_POST['password'], PASSWORD_BCRYPT);
        $this->model('Pengguna')->createUser($data);
        Session::flash('success', 'Pengguna baru berhasil ditambahkan.');
        redirect(base_url('admin/users'));
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $user = $this->model('Pengguna')->findUser($id);
        if ($user === null) {
            $this->notFound();
            return;
        }
        $this->view('admin.users.form', [
            'title' => 'Edit Pengguna - MyLMS',
            'mode' => 'edit',
            'user' => $user,
        ]);
    }

    public function update(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $user = $this->model('Pengguna')->findUser($id);
        if ($user === null) {
            $this->notFound();
            return;
        }

        $data = $this->readInput();
        $errors = $this->validate($data, $id, false);
        if ($errors !== []) {
            Session::flash('error', implode(' ', $errors));
            redirect(base_url('admin/users/edit?id=' . $id));
            return;
        }

        // Cegah admin menonaktifkan akunnya sendiri.
        if ($id === (int) Auth::id()) {
            $data['is_active'] = 1;
        }

        $this->model('Pengguna')->updateUser($id, $data);

        $newPassword = (string) ($_POST['password'] ?? '');
        if ($newPassword !== '') {
            if (mb_strlen($newPassword) < 6) {
                Session::flash('error', 'Password minimal 6 karakter, kata sandi tidak diubah.');
                redirect(base_url('admin/users/edit?id=' . $id));
                return;
            }
            $this->model('Pengguna')->setPassword($id, password_hash($newPassword, PASSWORD_BCRYPT));
        }

        Session::flash('success', 'Data pengguna berhasil diperbarui.');
        redirect(base_url('admin/users'));
    }

    public function toggle(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $user = $this->model('Pengguna')->findUser($id);
        if ($user === null) {
            $this->notFound();
            return;
        }
        if ($id === (int) Auth::id()) {
            Session::flash('error', 'Kamu tidak dapat menonaktifkan akunmu sendiri.');
            redirect(base_url('admin/users'));
            return;
        }
        $this->model('Pengguna')->setActive($id, (int) $user['is_active'] === 0);
        Session::flash('success', 'Status pengguna diperbarui.');
        redirect(base_url('admin/users'));
    }

    public function impersonate(): void
    {
        $this->verifyCsrf();
        $id = (int) ($_POST['id'] ?? 0);
        $user = $this->model('Pengguna')->findUser($id);
        if ($user === null) {
            $this->notFound();
            return;
        }
        if ((int) $user['is_active'] !== 1) {
            Session::flash('error', 'Tidak dapat masuk sebagai pengguna nonaktif.');
            redirect(base_url('admin/users'));
            return;
        }
        if ($user['role'] === 'admin') {
            Session::flash('error', 'Tidak dapat masuk sebagai sesama admin.');
            redirect(base_url('admin/users'));
            return;
        }
        Auth::startImpersonation($user);
        Session::flash(
            'success',
            'Kini kamu beroperasi sebagai ' . $user['nama_lengkap'] . ' (' . $user['role'] . ').'
        );
        redirect(base_url(ltrim(Auth::homeForRole(), '/')));
    }

    private function readInput(): array
    {
        $role = (string) ($_POST['role'] ?? 'mahasiswa');
        if (!in_array($role, self::ROLES, true)) {
            $role = 'mahasiswa';
        }
        $telepon = trim((string) ($_POST['no_telepon'] ?? ''));
        return [
            'email' => trim((string) ($_POST['email'] ?? '')),
            'username' => trim((string) ($_POST['username'] ?? '')),
            'role' => $role,
            'nama_lengkap' => trim((string) ($_POST['nama_lengkap'] ?? '')),
            'no_telepon' => $telepon === '' ? null : $telepon,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
        ];
    }

    private function validate(array $d, int $id, bool $isCreate): array
    {
        $errors = [];
        if ($d['nama_lengkap'] === '') {
            $errors[] = 'Nama lengkap wajib diisi.';
        }
        if ($d['email'] === '' || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email tidak valid.';
        } elseif ($this->model('Pengguna')->emailUsed($d['email'], $id)) {
            $errors[] = 'Email sudah dipakai pengguna lain.';
        }
        if ($d['username'] === '') {
            $errors[] = 'Username wajib diisi.';
        } elseif ($this->model('Pengguna')->usernameUsed($d['username'], $id)) {
            $errors[] = 'Username sudah dipakai pengguna lain.';
        }
        if ($isCreate) {
            $pw = (string) ($_POST['password'] ?? '');
            if (mb_strlen($pw) < 6) {
                $errors[] = 'Password minimal 6 karakter.';
            }
        }
        return $errors;
    }
}
