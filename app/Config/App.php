<?php
namespace App\Config {

    class App {
        const APP_NAME = 'MENEMACA';
        const TAGLINE = 'Temukan Makna di Setiap Halaman';
        
        // Design System Colors
        const COLOR_FOREST_GREEN = '#234638';
        const COLOR_CREAM = '#F8F5EF';
        const COLOR_WHITE = '#FFFFFF';
        const COLOR_SAGE_GREEN = '#A8B7A0';
        const COLOR_WARM_GRAY = '#EAE8E2';
        const COLOR_CHARCOAL = '#292D2B';

        public static function baseUrl(): string {
            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['SERVER_PORT'] ?? 80) == 443) ? "https://" : "http://";
            $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';
            return $protocol . $host;
        }
    }

}

namespace {

    // Global Helper Functions
    if (!function_exists('url')) {
        function url(string $path = ''): string {
            $path = ltrim($path, '/');
            return (defined('BASE_PATH') ? BASE_PATH : '') . '/' . $path;
        }
    }

    if (!function_exists('asset')) {
        function asset(string $path = ''): string {
            $path = ltrim($path, '/');
            return (defined('BASE_PATH') ? BASE_PATH : '') . '/' . $path;
        }
    }

    if (!function_exists('rupiah')) {
        function rupiah(float|int $amount): string {
            return 'Rp ' . number_format($amount, 0, ',', '.');
        }
    }

    if (!function_exists('e')) {
        function e(?string $string): string {
            return htmlspecialchars((string) $string, ENT_QUOTES, 'UTF-8');
        }
    }

    if (!function_exists('csrf_token')) {
        function csrf_token(): string {
            if (empty($_SESSION['csrf_token'])) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
            return $_SESSION['csrf_token'];
        }
    }

    if (!function_exists('csrf_field')) {
        function csrf_field(): string {
            return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
        }
    }

    if (!function_exists('verify_csrf')) {
        function verify_csrf(): bool {
            $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
            return !empty($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
        }
    }

    if (!function_exists('auth')) {
        function auth(): ?array {
            return $_SESSION['user'] ?? null;
        }
    }

    if (!function_exists('is_logged_in')) {
        function is_logged_in(): bool {
            return !empty($_SESSION['user']);
        }
    }

    if (!function_exists('is_owner')) {
        function is_owner(): bool {
            return is_logged_in() && (($_SESSION['user']['role_name'] ?? '') === 'owner');
        }
    }

    if (!function_exists('is_admin')) {
        function is_admin(): bool {
            return is_logged_in() && in_array($_SESSION['user']['role_name'] ?? '', ['admin', 'owner']);
        }
    }

    if (!function_exists('is_customer')) {
        function is_customer(): bool {
            return is_logged_in() && (($_SESSION['user']['role_name'] ?? '') === 'customer');
        }
    }

    if (!function_exists('set_flash')) {
        function set_flash(string $type, string $message): void {
            $_SESSION['flash'][$type] = $message;
        }
    }

    if (!function_exists('get_flash')) {
        function get_flash(string $type): ?string {
            if (!empty($_SESSION['flash'][$type])) {
                $msg = $_SESSION['flash'][$type];
                unset($_SESSION['flash'][$type]);
                return $msg;
            }
            return null;
        }
    }

    if (!function_exists('redirect')) {
        function redirect(string $path): void {
            if (preg_match('#^https?://#i', $path)) {
                $targetHost = parse_url($path, PHP_URL_HOST);
                $currentHost = explode(':', $_SERVER['HTTP_HOST'] ?? '')[0];
                if ($targetHost && $currentHost && strcasecmp($targetHost, $currentHost) === 0) {
                    header('Location: ' . $path);
                    exit;
                }
                header('Location: ' . url('/'));
                exit;
            }
            header('Location: ' . url($path));
            exit;
        }
    }

    if (!function_exists('redirect_back')) {
        function redirect_back(string $fallback = '/'): void {
            $referer = $_SERVER['HTTP_REFERER'] ?? '';
            if (!empty($referer) && preg_match('#^https?://#i', $referer)) {
                $targetHost = parse_url($referer, PHP_URL_HOST);
                $currentHost = explode(':', $_SERVER['HTTP_HOST'] ?? '')[0];
                if ($targetHost && $currentHost && strcasecmp($targetHost, $currentHost) === 0) {
                    header('Location: ' . $referer);
                    exit;
                }
            }
            redirect($fallback);
        }
    }

    if (!function_exists('json_response')) {
        function json_response(array $data, int $statusCode = 200): void {
            http_response_code($statusCode);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }
    }

    if (!function_exists('order_status_badge')) {
        function order_status_badge(string $status): string {
            $classes = [
                'Menunggu Pembayaran' => 'bg-amber-100 text-amber-800 border-amber-200',
                'Menunggu Verifikasi Admin' => 'bg-sky-100 text-sky-800 border-sky-200',
                'Pembayaran Dikonfirmasi' => 'bg-blue-100 text-blue-800 border-blue-200',
                'Diproses' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                'Dikemas' => 'bg-purple-100 text-purple-800 border-purple-200',
                'Dikirim' => 'bg-teal-100 text-teal-800 border-teal-200',
                'Selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'Dibatalkan' => 'bg-rose-100 text-rose-800 border-rose-200',
            ];
            $class = $classes[$status] ?? 'bg-gray-100 text-gray-800 border-gray-200';
            return '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border ' . $class . '">' . htmlspecialchars($status) . '</span>';
        }
    }

}
