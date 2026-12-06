<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use App\Config\Database;
use App\Security;
use App\Throttle;

class AuthController {
    /** Hash bcrypt palsu: dipakai agar waktu respons sama baik email ada maupun tidak (anti user-enumeration) */
    private const DUMMY_HASH = '$2y$12$WXFRgj1/lc2IuYW5wO6NSOlG1X/IOmUY8VWycfhHkABph.s.au.B2';

    private const PORTALS = ['customer', 'admin', 'owner'];
    private const PORTAL_LABEL = ['customer' => 'Pelanggan', 'admin' => 'Admin', 'owner' => 'Pemilik'];

    private const LOGIN_MAX_PER_EMAIL = 5;
    private const LOGIN_MAX_PER_IP    = 20;
    private const LOGIN_WINDOW        = 900;   // 15 menit
    private const REGISTER_MAX_PER_IP = 5;
    private const REGISTER_WINDOW     = 3600;  // 1 jam

    // ------------------------------------------------------------------
    // LOGIN
    // ------------------------------------------------------------------
    public function showLogin(): void {
        \App\Middleware\AuthMiddleware::requireGuest();
        $oldEmail = $_SESSION['old']['email'] ?? '';
        unset($_SESSION['old']);
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function login(): void {
        if (!verify_csrf()) {
            set_flash('error', 'Sesi formulir kedaluwarsa. Silakan muat ulang halaman dan coba lagi.');
            redirect('/login');
        }

        // Honeypot: kolom tersembunyi yang hanya diisi bot
        if (!empty($_POST['website'])) {
            set_flash('error', 'Permintaan tidak dapat diproses.');
            redirect('/login');
        }

        $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $ip       = Security::clientIp();
        $_SESSION['old'] = ['email' => $email];

        if ($email === '' || $password === '' || strlen($email) > 150 || strlen($password) > 200) {
            set_flash('error', 'Email dan kata sandi wajib diisi.');
            redirect('/login');
        }

        // 1) Anti brute-force: cek blokir SEBELUM memeriksa kata sandi
        $wait = max(
            Throttle::blockedFor('login', 'e:' . $email, self::LOGIN_MAX_PER_EMAIL, self::LOGIN_WINDOW),
            Throttle::blockedFor('login', 'i:' . $ip, self::LOGIN_MAX_PER_IP, self::LOGIN_WINDOW)
        );
        if ($wait > 0) {
            ActivityLog::log(null, 'LOGIN_BLOCKED', "Percobaan masuk diblokir sementara untuk {$email}.");
            set_flash('error', 'Terlalu banyak percobaan gagal. Demi keamanan, coba lagi dalam ' . Security::minutes($wait) . ' menit.');
            redirect('/login');
        }

        // 2) Verifikasi kata sandi (selalu dijalankan, walau email tidak ada)
        $user = User::findByEmail($email);
        $hash = $user['password'] ?? self::DUMMY_HASH;
        $valid = password_verify($password, $hash) && $user !== null;

        if (!$valid) {
            Throttle::hit('login', 'e:' . $email);
            Throttle::hit('login', 'i:' . $ip);
            ActivityLog::log($user ? (int) $user['id'] : null, 'LOGIN_FAILED', "Gagal masuk untuk {$email}.");

            $left = self::LOGIN_MAX_PER_EMAIL - Throttle::count('login', 'e:' . $email, self::LOGIN_WINDOW);
            $msg = 'Email atau kata sandi yang Anda masukkan salah.';
            if ($left > 0 && $left <= 2) {
                $msg .= " Sisa percobaan: {$left} kali sebelum akun dikunci sementara.";
            } elseif ($left <= 0) {
                $msg = 'Terlalu banyak percobaan gagal. Demi keamanan, coba lagi dalam ' . Security::minutes(self::LOGIN_WINDOW) . ' menit.';
            }
            set_flash('error', $msg);
            redirect('/login');
        }

        // 3) Kata sandi benar → periksa status akun
        if (($user['status'] ?? '') !== 'active') {
            ActivityLog::log((int) $user['id'], 'LOGIN_DENIED', 'Akun nonaktif mencoba masuk.');
            set_flash('error', 'Akun Anda sedang dinonaktifkan. Silakan hubungi pemilik toko.');
            redirect('/login');
        }

        // 4) Sukses → bersihkan counter, ganti ID sesi (anti session fixation), isi sesi baru
        Throttle::clear('login', 'e:' . $email);
        self::startUserSession($user);

        // Upgrade hash lama ke cost yang lebih kuat bila perlu; hapus token "ingat saya" lama
        $update = ['remember_token' => null];
        if (password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 12])) {
            $update['password'] = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        }
        User::update((int) $user['id'], $update);

        ActivityLog::log((int) $user['id'], 'LOGIN', "Pengguna {$user['name']} ({$user['role_name']}) berhasil masuk.");
        set_flash('success', "Selamat datang kembali, {$user['name']}!");

        redirect(self::homeFor($user['role_name']));
    }

    // ------------------------------------------------------------------
    // REGISTRASI (hanya membuat akun PELANGGAN)
    // ------------------------------------------------------------------
    public function showRegister(): void {
        \App\Middleware\AuthMiddleware::requireGuest();
        $old = $_SESSION['old_register'] ?? [];
        unset($_SESSION['old_register']);
        require_once __DIR__ . '/../Views/auth/register.php';
    }

    public function register(): void {
        if (!verify_csrf()) {
            set_flash('error', 'Sesi formulir kedaluwarsa. Silakan muat ulang halaman dan coba lagi.');
            redirect('/register');
        }
        if (!empty($_POST['website'])) { // honeypot
            set_flash('error', 'Permintaan tidak dapat diproses.');
            redirect('/register');
        }

        $name     = trim(preg_replace('/\s+/', ' ', (string) ($_POST['name'] ?? '')));
        $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
        $phone    = trim((string) ($_POST['phone'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['password_confirmation'] ?? '');
        $_SESSION['old_register'] = ['name' => $name, 'email' => $email, 'phone' => $phone];

        $wait = Throttle::blockedFor('register', 'i:' . Security::clientIp(), self::REGISTER_MAX_PER_IP, self::REGISTER_WINDOW);
        if ($wait > 0) {
            set_flash('error', 'Terlalu banyak pendaftaran dari perangkat ini. Coba lagi dalam ' . Security::minutes($wait) . ' menit.');
            redirect('/register');
        }

        $error = null;
        if ($name === '' || $email === '' || $password === '') {
            $error = 'Semua kolom yang berbintang wajib diisi.';
        } elseif (mb_strlen($name) < 3 || mb_strlen($name) > 100) {
            $error = 'Nama harus 3–100 karakter.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $error = 'Format email tidak valid.';
        } elseif ($phone !== '' && !preg_match('/^[0-9+\-\s()]{8,20}$/', $phone)) {
            $error = 'Nomor telepon tidak valid (gunakan 8–20 digit).';
        } elseif ($password !== $confirm) {
            $error = 'Konfirmasi kata sandi tidak cocok.';
        } else {
            $error = Security::passwordError($password, $email, $name);
        }
        if ($error) {
            set_flash('error', $error);
            redirect('/register');
        }

        Throttle::hit('register', 'i:' . Security::clientIp());

        if (User::findByEmail($email)) {
            set_flash('error', 'Email ini sudah terdaftar. Silakan masuk menggunakan akun Anda.');
            redirect('/register');
        }

        // Pendaftaran publik HANYA bisa menjadi pelanggan
        $customerRole = Database::fetch("SELECT id FROM roles WHERE name = 'customer'")['id'] ?? 3;

        $userId = User::create([
            'role_id'  => $customerRole,
            'name'     => $name,
            'email'    => $email,
            'phone'    => $phone,
            'password' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            'avatar'   => '/images/logo-mark.svg',
            'status'   => 'active'
        ]);

        $user = User::findById($userId);
        self::startUserSession($user);
        unset($_SESSION['old_register']);

        ActivityLog::log($userId, 'REGISTER', "Akun pelanggan baru dibuat: {$name} ({$email})");
        set_flash('success', 'Pendaftaran berhasil! Selamat datang di MENEMACA.');
        redirect('/');
    }

    // ------------------------------------------------------------------
    // LOGOUT (POST + CSRF; GET hanya mengalihkan)
    // ------------------------------------------------------------------
    public function logout(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
            redirect(is_logged_in() ? '/' : '/login');
        }
        $userId = $_SESSION['user']['id'] ?? null;
        if ($userId) {
            ActivityLog::log((int) $userId, 'LOGOUT', 'Pengguna keluar dari sistem.');
        }
        Security::logoutNow('Anda telah berhasil keluar.', 'info');
        redirect('/login');
    }

    // ------------------------------------------------------------------
    // Util
    // ------------------------------------------------------------------
    private static function startUserSession(array $user): void {
        session_regenerate_id(true);                         // anti session fixation
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // token CSRF baru setelah login
        unset($_SESSION['old']);
        $_SESSION['user'] = [
            'id'           => (int) $user['id'],
            'role_id'      => (int) $user['role_id'],
            'role_name'    => $user['role_name'],
            'role_display' => $user['role_display'],
            'name'         => $user['name'],
            'email'        => $user['email'],
            'phone'        => $user['phone'],
            'avatar'       => $user['avatar']
        ];
        $_SESSION['login_at']      = time();
        $_SESSION['last_activity'] = time();
        $_SESSION['ua']            = Security::uaHash();
    }

    public static function homeFor(string $role): string {
        return match ($role) {
            'owner' => '/owner/dashboard',
            'admin' => '/admin/dashboard',
            default => '/',
        };
    }
}
