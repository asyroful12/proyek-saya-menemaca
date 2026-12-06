<?php
namespace App\Middleware;

class AuthMiddleware {
    public static function requireLogin(): void {
        if (!is_logged_in()) {
            set_flash('error', 'Silakan masuk ke akun Anda terlebih dahulu.');
            redirect('/login');
        }
        self::syncWithDatabase();
    }

    /**
     * Cocokkan sesi dengan data terbaru di database pada setiap akses halaman terproteksi.
     * - Akun yang dinonaktifkan/dihapus langsung ditendang keluar.
     * - Perubahan peran (mis. admin diturunkan) langsung berlaku, tanpa menunggu login ulang.
     */
    private static function syncWithDatabase(): void {
        $u = \App\Models\User::findById((int) ($_SESSION['user']['id'] ?? 0));
        if (!$u || ($u['status'] ?? '') !== 'active') {
            \App\Security::logoutNow('Akun Anda tidak aktif atau sesi tidak valid. Silakan hubungi pemilik toko.', 'error');
            redirect('/login');
        }
        $_SESSION['user']['role_id']      = (int) $u['role_id'];
        $_SESSION['user']['role_name']    = $u['role_name'];
        $_SESSION['user']['role_display'] = $u['role_display'];
        $_SESSION['user']['name']         = $u['name'];
        $_SESSION['user']['email']        = $u['email'];
    }

    public static function requireOwner(): void {
        self::requireLogin();
        if (!is_owner()) {
            set_flash('error', 'Akses ditolak. Halaman ini hanya dapat diakses oleh Pemilik (Owner).');
            redirect('/');
        }
    }

    public static function requireAdmin(): void {
        self::requireLogin();
        if (!is_admin()) {
            set_flash('error', 'Akses ditolak. Halaman ini hanya dapat diakses oleh Administrator atau Pemilik.');
            redirect('/');
        }
    }

    public static function requireCustomer(): void {
        self::requireLogin();
        if (!is_customer()) {
            set_flash('error', 'Akses khusus untuk pelanggan.');
            redirect('/');
        }
    }

    public static function requireGuest(): void {
        if (is_logged_in()) {
            redirect(\App\Controllers\AuthController::homeFor($_SESSION['user']['role_name'] ?? ''));
        }
    }
}
