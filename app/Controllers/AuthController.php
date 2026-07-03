<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Session;
use App\Models\User;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect(base_url(ltrim(Auth::homeForRole(), '/')));
        }
        $this->view('auth.login', [
            'csrf' => Csrf::token(),
            'providers' => $this->providers(),
        ], 'layouts.auth');
    }

    public function login(): void
    {
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            Session::flash('error', 'Sesi tidak valid, silakan coba lagi.');
            redirect(base_url('login'));
        }

        $login = trim($_POST['login'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        if (Auth::attempt($login, $password)) {
            // Auto-detect peran: arahkan ke beranda sesuai role.
            redirect(base_url(ltrim(Auth::homeForRole(), '/')));
        }

        Session::flash('error', 'Email atau kata sandi salah.');
        redirect(base_url('login'));
    }

    public function logout(): void
    {
        Auth::logout();
        redirect(base_url('login'));
    }

    // ==== Lupa kata sandi ====
    public function showForgot(): void
    {
        $this->view('auth.forgot', ['csrf' => Csrf::token()], 'layouts.auth');
    }

    // Hentikan mode impersonasi admin dan kembali ke akun admin.
    public function stopImpersonate(): void
    {
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            redirect(base_url('login'));
        }
        if (Auth::stopImpersonation()) {
            Session::flash('success', 'Kembali ke akun admin.');
            redirect(base_url('admin/dashboard'));
        }
        redirect(base_url(ltrim(Auth::homeForRole(), '/')));
    }

    public function sendForgot(): void
    {
        if (!Csrf::check($_POST['_csrf'] ?? null)) {
            Session::flash('error', 'Sesi tidak valid, silakan coba lagi.');
            redirect(base_url('lupa-password'));
        }
        // Selalu tampilkan pesan yang sama demi keamanan (tidak membocorkan
        // apakah email terdaftar atau tidak).
        Session::flash('success', 'Jika email terdaftar, tautan pemulihan telah dikirim. Silakan cek kotak masuk.');
        redirect(base_url('login'));
    }

    // ==== Login SSO (OAuth 2.0) ====
    public function googleRedirect(): void { $this->ssoRedirect('google'); }
    public function googleCallback(): void { $this->ssoCallback('google'); }
    public function microsoftRedirect(): void { $this->ssoRedirect('microsoft'); }
    public function microsoftCallback(): void { $this->ssoCallback('microsoft'); }

    /** Daftar provider untuk ditampilkan sebagai tombol di halaman login. */
    private function providers(): array
    {
        $out = [];
        foreach ((array) config('app.oauth', []) as $key => $cfg) {
            $out[] = [
                'key' => $key,
                'label' => $cfg['label'] ?? ucfirst((string) $key),
                'url' => base_url('auth/' . $key . '/redirect'),
            ];
        }
        return $out;
    }

    private function oauthConfig(string $provider): ?array
    {
        $cfg = config('app.oauth.' . $provider);
        if (!is_array($cfg) || empty($cfg['client_id']) || empty($cfg['client_secret']) || empty($cfg['redirect'])) {
            return null;
        }
        return $cfg;
    }

    private function ssoRedirect(string $provider): void
    {
        if (Auth::check()) {
            redirect(base_url(ltrim(Auth::homeForRole(), '/')));
        }
        $cfg = $this->oauthConfig($provider);
        if ($cfg === null) {
            Session::flash('error', 'Login ' . $this->providerLabel($provider) . ' belum dikonfigurasi. Silakan masuk memakai email dan kata sandi.');
            redirect(base_url('login'));
        }

        $state = bin2hex(random_bytes(16));
        Session::set('oauth_state', $state);
        Session::set('oauth_provider', $provider);

        $query = http_build_query([
            'client_id' => $cfg['client_id'],
            'redirect_uri' => $cfg['redirect'],
            'response_type' => 'code',
            'scope' => $cfg['scope'],
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);
        redirect($cfg['auth_url'] . '?' . $query);
    }

    private function ssoCallback(string $provider): void
    {
        $cfg = $this->oauthConfig($provider);
        if ($cfg === null) {
            Session::flash('error', 'Login ' . $this->providerLabel($provider) . ' belum dikonfigurasi.');
            redirect(base_url('login'));
        }

        $state = (string) ($_GET['state'] ?? '');
        $expected = (string) Session::get('oauth_state', '');
        Session::remove('oauth_state');
        if ($state === '' || $expected === '' || !hash_equals($expected, $state)) {
            Session::flash('error', 'Verifikasi SSO gagal. Silakan coba lagi.');
            redirect(base_url('login'));
        }

        if (!empty($_GET['error'])) {
            Session::flash('error', 'Login ' . $this->providerLabel($provider) . ' dibatalkan.');
            redirect(base_url('login'));
        }

        $code = (string) ($_GET['code'] ?? '');
        if ($code === '') {
            Session::flash('error', 'Kode otorisasi tidak ditemukan.');
            redirect(base_url('login'));
        }

        $email = $this->fetchEmail($cfg, $code);
        if ($email === null) {
            Session::flash('error', 'Gagal mengambil data akun dari ' . $this->providerLabel($provider) . '.');
            redirect(base_url('login'));
        }

        $user = (new User())->findByEmail($email);
        if ($user === null || (int) $user['is_active'] !== 1) {
            Session::flash('error', 'Akun ' . $email . ' belum terdaftar atau tidak aktif di MyLMS.');
            redirect(base_url('login'));
        }

        Auth::login($user);
        redirect(base_url(ltrim(Auth::homeForRole(), '/')));
    }

    /** Tukar authorization code menjadi email pengguna. Mengembalikan null bila gagal. */
    private function fetchEmail(array $cfg, string $code): ?string
    {
        if (!function_exists('curl_init')) {
            return null;
        }
        // 1) Tukar code -> access token
        $token = $this->httpPost($cfg['token_url'], [
            'code' => $code,
            'client_id' => $cfg['client_id'],
            'client_secret' => $cfg['client_secret'],
            'redirect_uri' => $cfg['redirect'],
            'grant_type' => 'authorization_code',
        ]);
        $accessToken = is_array($token) ? ($token['access_token'] ?? null) : null;
        if (!is_string($accessToken) || $accessToken === '') {
            return null;
        }
        // 2) Ambil profil pengguna
        $profile = $this->httpGet($cfg['userinfo_url'], $accessToken);
        $email = is_array($profile) ? ($profile['email'] ?? null) : null;
        return is_string($email) && $email !== '' ? strtolower($email) : null;
    }

    private function httpPost(string $url, array $fields): ?array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($fields),
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
            CURLOPT_TIMEOUT => 15,
        ]);
        $res = curl_exec($ch);
        $ok = $res !== false && (int) curl_getinfo($ch, CURLINFO_HTTP_CODE) < 400;
        curl_close($ch);
        if (!$ok) {
            return null;
        }
        $data = json_decode((string) $res, true);
        return is_array($data) ? $data : null;
    }

    private function httpGet(string $url, string $bearer): ?array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => ['Accept: application/json', 'Authorization: Bearer ' . $bearer],
            CURLOPT_TIMEOUT => 15,
        ]);
        $res = curl_exec($ch);
        $ok = $res !== false && (int) curl_getinfo($ch, CURLINFO_HTTP_CODE) < 400;
        curl_close($ch);
        if (!$ok) {
            return null;
        }
        $data = json_decode((string) $res, true);
        return is_array($data) ? $data : null;
    }

    private function providerLabel(string $provider): string
    {
        return (string) (config('app.oauth.' . $provider . '.label') ?? ucfirst($provider));
    }
}
