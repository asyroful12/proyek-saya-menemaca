<?php
namespace App;

use App\Config\Database;

/**
 * MENEMACA - Modul Keamanan
 * - Header HTTP aman
 * - Validasi & pengerasan sesi (timeout, sidik jari browser)
 * - Pembatas percobaan (anti brute-force) untuk login & registrasi
 * - Aturan kekuatan kata sandi
 */
class Security {
    /** Batas waktu tidak aktif (detik) */
    public const IDLE_STAFF    = 1800;   // Owner & Admin: 30 menit
    public const IDLE_CUSTOMER = 14400;  // Pelanggan: 4 jam
    /** Umur maksimum sesi sejak login (detik) */
    public const ABSOLUTE_LIFETIME = 43200; // 12 jam

    public static function isHttps(): bool {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
            || (($_SERVER['SERVER_PORT'] ?? 80) == 443);
    }

    public static function clientIp(): string {
        return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
    }

    public static function uaHash(): string {
        return hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
    }

    /** Header keamanan dasar untuk semua respons */
    public static function sendHeaders(string $path): void {
        if (headers_sent()) return;
        header_remove('X-Powered-By');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
        if (self::isHttps()) {
            header('Strict-Transport-Security: max-age=15552000');
        }
        // Halaman sensitif tidak boleh disimpan cache (tombol Back tak menampilkan data lagi)
        if (preg_match('#^/(login|register|owner|admin|profil|alamat|pesanan|checkout)(/|$)#', $path)) {
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
        }
    }

    /** Dipanggil di setiap request: cek timeout & kesesuaian browser */
    public static function enforceSession(): void {
        if (empty($_SESSION['user'])) return;

        $now   = time();
        $role  = $_SESSION['user']['role_name'] ?? 'customer';
        $idle  = in_array($role, ['owner', 'admin'], true) ? self::IDLE_STAFF : self::IDLE_CUSTOMER;
        $last  = (int) ($_SESSION['last_activity'] ?? 0);
        $start = (int) ($_SESSION['login_at'] ?? 0);

        if (!$last || !$start) { // sesi lama tanpa metadata: paksa login ulang
            self::logoutNow('Silakan masuk kembali untuk melanjutkan.', 'info');
            return;
        }
        if (($now - $last) > $idle) {
            self::logoutNow('Sesi Anda berakhir karena tidak ada aktivitas. Silakan masuk kembali.', 'info');
            return;
        }
        if (($now - $start) > self::ABSOLUTE_LIFETIME) {
            self::logoutNow('Sesi Anda telah habis masa berlakunya. Silakan masuk kembali.', 'info');
            return;
        }
        if (!hash_equals((string) ($_SESSION['ua'] ?? ''), self::uaHash())) {
            self::logoutNow('Sesi tidak valid terdeteksi. Silakan masuk kembali.', 'error');
            return;
        }
        // perbarui aktivitas (maks 1x/30 detik agar ringan)
        if (($now - $last) > 30) {
            $_SESSION['last_activity'] = $now;
        }
    }

    /** Hancurkan sesi sepenuhnya & mulai sesi bersih */
    public static function logoutNow(?string $message = null, string $type = 'info'): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        session_start();
        session_regenerate_id(true);
        if ($message) {
            $_SESSION['flash'][$type] = $message;
        }
    }

    /** Kembalikan pesan error jika kata sandi lemah, atau null jika sudah kuat */
    public static function passwordError(string $password, string $email = '', string $name = ''): ?string {
        if (strlen($password) < 8) return 'Kata sandi minimal 8 karakter.';
        if (strlen($password) > 72) return 'Kata sandi maksimal 72 karakter.';
        if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            return 'Kata sandi harus mengandung huruf dan angka.';
        }
        $lower = strtolower($password);
        $common = ['password', 'password1', '12345678', '123456789', 'qwerty123', 'qwertyuiop', 'iloveyou1',
                   'admin123', 'owner123', 'budi123', 'menemaca1', 'menemaca123', 'abc12345', 'kata sandi1'];
        if (in_array($lower, $common, true)) return 'Kata sandi terlalu umum dan mudah ditebak. Gunakan kombinasi yang lebih unik.';
        $local = strtolower(explode('@', $email)[0] ?? '');
        if (strlen($local) >= 4 && str_contains($lower, $local)) return 'Kata sandi tidak boleh mengandung bagian dari email Anda.';
        $first = strtolower(preg_split('/\s+/', trim($name))[0] ?? '');
        if (strlen($first) >= 4 && str_contains($lower, $first)) return 'Kata sandi tidak boleh mengandung nama Anda.';
        return null;
    }

    public static function minutes(int $seconds): int {
        return max(1, (int) ceil($seconds / 60));
    }
}
