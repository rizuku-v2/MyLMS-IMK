<?php

namespace App\Core;

use App\Models\User;

final class Auth
{
    public static function attempt(string $login, string $password): bool
    {
        $userModel = new User();
        $user = $userModel->findByLogin($login);

        if ($user === null || (int) $user['is_active'] !== 1) {
            return false;
        }
        if (!empty($user['locked_until']) && strtotime($user['locked_until']) > time()) {
            return false;
        }
        if (!password_verify($password, $user['password_hash'])) {
            $userModel->incrementFailedAttempts((int) $user['id']);
            return false;
        }
        $userModel->resetFailedAttempts((int) $user['id']);
        self::login($user);
        return true;
    }

    public static function login(array $user): void
    {
        session_regenerate_id(true);
        Session::set('user_id', (int) $user['id']);
        Session::set('role', $user['role']);
        Session::set('nama', $user['nama_lengkap']);
    }

    public static function check(): bool { return Session::has('user_id'); }
    public static function id(): ?int { return Session::get('user_id'); }
    public static function role(): ?string { return Session::get('role'); }
    public static function is(string $role): bool { return self::role() === $role; }
    public static function logout(): void { Session::destroy(); }

    // ==== Impersonasi (admin "masuk sebagai" pengguna lain) ====
    public static function startImpersonation(array $target): void
    {
        // Simpan identitas admin asli agar dapat dipulihkan.
        Session::set('impersonator_id', (int) self::id());
        Session::set('impersonator_nama', (string) Session::get('nama'));
        Session::set('impersonator_role', (string) self::role());
        // Alihkan identitas aktif ke pengguna target.
        Session::set('user_id', (int) $target['id']);
        Session::set('role', $target['role']);
        Session::set('nama', $target['nama_lengkap']);
    }

    public static function stopImpersonation(): bool
    {
        $adminId = Session::get('impersonator_id');
        if ($adminId === null) {
            return false;
        }
        $admin = (new User())->find((int) $adminId);
        Session::remove('impersonator_id');
        Session::remove('impersonator_nama');
        Session::remove('impersonator_role');
        if ($admin === null) {
            self::logout();
            return false;
        }
        Session::set('user_id', (int) $admin['id']);
        Session::set('role', $admin['role']);
        Session::set('nama', $admin['nama_lengkap']);
        return true;
    }

    public static function isImpersonating(): bool { return Session::has('impersonator_id'); }
    public static function impersonatorName(): ?string { return Session::get('impersonator_nama'); }

    public static function homeForRole(): string
    {
        return match (Session::get('role')) {
            'dosen' => '/dosen/dashboard',
            'admin' => '/admin/dashboard',
            default => '/mahasiswa/dashboard',
        };
    }
}
