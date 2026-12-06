<?php
/**
 * MENEMACA - Front Controller & Router
 * E-Commerce Toko Buku Online "Temukan Makna di Setiap Halaman"
 */

$sessionDir = __DIR__ . '/../storage/sessions';
if (!is_dir($sessionDir)) {
    @mkdir($sessionDir, 0700, true);
}
@session_save_path($sessionDir);

// --- Pengerasan sesi & cookie ---
$__https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
@ini_set('session.use_strict_mode', '1');     // tolak ID sesi buatan penyerang
@ini_set('session.use_only_cookies', '1');
@ini_set('session.use_trans_sid', '0');
@ini_set('session.cookie_httponly', '1');     // cookie tak bisa dibaca JavaScript
@ini_set('session.gc_maxlifetime', '43200');
session_name('MENEMACA_SID');
session_set_cookie_params([
    'lifetime' => 0,                          // hilang saat browser ditutup
    'path'     => '/',
    'secure'   => $__https,                   // otomatis aktif di HTTPS
    'httponly' => true,
    'samesite' => 'Lax',                      // mitigasi CSRF lintas situs
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoloader for App\* namespaces
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});


// ------------------------------------------------------------------
// Deteksi BASE PATH otomatis (agar jalan di localhost:8000, virtual host,
// maupun subfolder Apache seperti http://localhost/MENEMACA/public)
// ------------------------------------------------------------------
(function () {
    $base = '';
    if (PHP_SAPI !== 'cli-server') {
        $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        if ($dir !== '/' && $dir !== '.' && $dir !== '') {
            if (stripos($uriPath, $dir) === 0) {
                $base = $dir;                      // diakses via /MENEMACA/public/...
            } else {
                $parent = str_replace('\\', '/', dirname($dir));   // diakses via /MENEMACA/... (rewrite root)
                if ($parent !== '/' && $parent !== '.' && stripos($uriPath, $parent) === 0) {
                    $base = $parent;
                }
            }
        }
    }
    $base = rtrim($base, '/');
    define('BASE_PATH', $base);
    // JS kecil: simpan base path & bungkus fetch() agar path absolut ("/api/..") tetap benar
    define('MENEMACA_HEAD_JS', 'window.APP_BASE=__B__;(function(){var f=window.fetch;if(!f)return;window.fetch=function(u,o){if(typeof u==="string"&&u.charAt(0)==="/"&&u.charAt(1)!=="/"){u=window.APP_BASE+u;}return f.call(this,u,o);};})();');

    // Buang base path dari REQUEST_URI supaya router & penanda menu aktif tetap bekerja
    if ($base !== '' && stripos($_SERVER['REQUEST_URI'] ?? '', $base) === 0) {
        $rest = substr($_SERVER['REQUEST_URI'], strlen($base));
        $_SERVER['REQUEST_URI'] = ($rest === '' || $rest[0] === '?') ? '/' . $rest : $rest;
    }

    // Tambahkan base path ke semua link/form/src absolut ("/katalog" -> "/MENEMACA/public/katalog")
    if ($base !== '') {
        ob_start(function ($html) use ($base) {
            $b = $base;
            $html = preg_replace('#(\b(?:href|action|src|poster)\s*=\s*)(["\'])/(?!/)#i', '$1$2' . $b . '/', $html);
            $html = preg_replace('#(location(?:\.href)?\s*=\s*)(["\'`])/(?!/)#i', '$1$2' . $b . '/', $html);
            $html = preg_replace('#(\burl\()(["\']?)/(?!/)#i', '$1$2' . $b . '/', $html);
            $html = preg_replace('#<head([^>]*)>#i', '<head$1><script>' . str_replace('__B__', json_encode($b), MENEMACA_HEAD_JS) . '</script>', $html, 1);
            return $html;
        });
    } else {
        ob_start(function ($html) {
            return preg_replace('#<head([^>]*)>#i', '<head$1><script>' . str_replace('__B__', '""', MENEMACA_HEAD_JS) . '</script>', $html, 1);
        });
    }
})();

// Require global helpers & database
require_once __DIR__ . '/../app/Config/App.php';
require_once __DIR__ . '/../app/Config/Database.php';

\App\Security::sendHeaders(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
\App\Security::enforceSession();

use App\Router;
use App\Middleware\AuthMiddleware;
use App\Controllers\HomeController;
use App\Controllers\BookController;
use App\Controllers\CartController;
use App\Controllers\WishlistController;
use App\Controllers\CheckoutController;
use App\Controllers\OrderController;
use App\Controllers\AuthController;
use App\Controllers\OwnerController;
use App\Controllers\AdminController;
use App\Controllers\ProfileController;

// ==========================================
// 1. PUBLIC STOREFRONT ROUTES
// ==========================================
Router::get('/', [HomeController::class, 'index']);
Router::get('/promo', [HomeController::class, 'promo']);
Router::get('/blog', [HomeController::class, 'blog']);
Router::get('/katalog', [BookController::class, 'index']);
Router::get('/buku/{slug}', [BookController::class, 'show']);
Router::get('/api/search', [BookController::class, 'searchLive']);

// Cart & Wishlist
Router::get('/keranjang', [CartController::class, 'index']);
Router::post('/keranjang/tambah', [CartController::class, 'add']);
Router::post('/keranjang/update', [CartController::class, 'update']);
Router::post('/keranjang/hapus', [CartController::class, 'remove']);
Router::post('/keranjang/kosongkan', [CartController::class, 'clear']);
Router::get('/api/cart/count', [CartController::class, 'count']);

Router::get('/wishlist', [WishlistController::class, 'index']);
Router::post('/wishlist/toggle', [WishlistController::class, 'toggle']);
Router::get('/api/wishlist/count', [WishlistController::class, 'count']);

// Checkout & Orders
Router::get('/checkout', [CheckoutController::class, 'index']);
Router::post('/checkout/proses', [CheckoutController::class, 'process']);
Router::post('/checkout/kupon', [CheckoutController::class, 'applyCoupon']);

Router::get('/pesanan', [OrderController::class, 'index']);
Router::get('/pesanan/{orderNumber}', [OrderController::class, 'show']);
Router::post('/pesanan/{orderNumber}/konfirmasi', [OrderController::class, 'confirmPayment']);
Router::get('/pesanan/{orderNumber}/bukti', [OrderController::class, 'viewProof']);
Router::get('/pesanan/{orderNumber}/unduh-ebook/{bookId}', [OrderController::class, 'downloadEbook']);
Router::post('/pesanan/{orderNumber}/batal', [OrderController::class, 'cancel']);
Router::post('/pesanan/ulasan', [OrderController::class, 'addReview']);

// Customer Profile & Address Book
Router::get('/profil', [ProfileController::class, 'index']);
Router::post('/profil', [ProfileController::class, 'update']);
Router::get('/alamat', [ProfileController::class, 'addresses']);
Router::post('/alamat/tambah', [ProfileController::class, 'storeAddress']);
Router::get('/alamat/hapus/{id}', [ProfileController::class, 'deleteAddress']);

// ==========================================
// 2. AUTHENTICATION ROUTES
// ==========================================
Router::get('/login', [AuthController::class, 'showLogin']);
Router::post('/login', [AuthController::class, 'login']);
Router::get('/register', [AuthController::class, 'showRegister']);
Router::post('/register', [AuthController::class, 'register']);
Router::get('/logout', [AuthController::class, 'logout']);   // GET hanya mengalihkan (aman)
Router::post('/logout', [AuthController::class, 'logout']);  // logout sebenarnya: POST + CSRF

// ==========================================
// 3. OWNER (PEMILIK) ROUTES
// ==========================================
Router::get('/owner/dashboard', [OwnerController::class, 'dashboard'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/admins', [OwnerController::class, 'admins'], [[AuthMiddleware::class, 'requireOwner']]);
Router::post('/owner/admins/tambah', [OwnerController::class, 'storeAdmin'], [[AuthMiddleware::class, 'requireOwner']]);
Router::post('/owner/admins/edit/{id}', [OwnerController::class, 'updateAdmin'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/admins/status/{id}', [OwnerController::class, 'toggleAdminStatus'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/users', [OwnerController::class, 'users'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/users/status/{id}', [OwnerController::class, 'toggleUserStatus'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/books', [OwnerController::class, 'books'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/categories', [OwnerController::class, 'categories'], [[AuthMiddleware::class, 'requireOwner']]);
Router::post('/owner/categories/tambah', [OwnerController::class, 'storeCategory'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/stock', [OwnerController::class, 'stock'], [[AuthMiddleware::class, 'requireOwner']]);
Router::post('/owner/stock/update/{id}', [OwnerController::class, 'updateStock'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/orders', [OwnerController::class, 'orders'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/reports', [OwnerController::class, 'reports'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/settings', [OwnerController::class, 'settings'], [[AuthMiddleware::class, 'requireOwner']]);
Router::post('/owner/settings', [OwnerController::class, 'updateSettings'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/database', [OwnerController::class, 'database'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/database/backup', [OwnerController::class, 'databaseBackup'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/database/export-sql', [OwnerController::class, 'databaseExportSql'], [[AuthMiddleware::class, 'requireOwner']]);
Router::post('/owner/database/reset', [OwnerController::class, 'databaseReset'], [[AuthMiddleware::class, 'requireOwner']]);
Router::get('/owner/profile', [OwnerController::class, 'profile'], [[AuthMiddleware::class, 'requireOwner']]);
Router::post('/owner/profile', [OwnerController::class, 'updateProfile'], [[AuthMiddleware::class, 'requireOwner']]);

// ==========================================
// 4. ADMIN ROUTES
// ==========================================
Router::get('/admin/dashboard', [AdminController::class, 'dashboard'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::get('/admin/books', [AdminController::class, 'books'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::get('/admin/books/create', [AdminController::class, 'createBook'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::post('/admin/books/tambah', [AdminController::class, 'storeBook'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::get('/admin/books/edit/{id}', [AdminController::class, 'editBook'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::post('/admin/books/edit/{id}', [AdminController::class, 'updateBook'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::get('/admin/books/delete/{id}', [AdminController::class, 'deleteBook'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::get('/admin/categories', [AdminController::class, 'categories'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::get('/admin/stock', [AdminController::class, 'stock'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::post('/admin/stock/update/{id}', [AdminController::class, 'updateStock'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::get('/admin/orders', [AdminController::class, 'orders'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::post('/admin/orders/verifikasi/{id}', [AdminController::class, 'verifyPayment'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::post('/admin/orders/status/{id}', [AdminController::class, 'updateOrderStatus'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::get('/admin/users', [AdminController::class, 'users'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::get('/admin/reviews', [AdminController::class, 'reviews'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::post('/admin/reviews/status/{id}', [AdminController::class, 'updateReviewStatus'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::get('/admin/profile', [AdminController::class, 'profile'], [[AuthMiddleware::class, 'requireAdmin']]);
Router::post('/admin/profile', [AdminController::class, 'updateProfile'], [[AuthMiddleware::class, 'requireAdmin']]);

// Dispatch Request
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
Router::dispatch($uri, $method);
