<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Setting;
use App\Models\ActivityLog;
use App\Config\Database;

class OwnerController {
    public function dashboard(): void {
        // 1. Total Pendapatan
        // 2. Total Transaksi
        // 3. Total Produk
        // 4. Total Pengguna
        // 5. Total Admin
        // 6. Produk Terlaris
        // 7. Grafik Penjualan
        // 8. Laporan Pendapatan
        // 9. Riwayat Transaksi

        $stats = Order::getStatistics();
        $totalProducts = Book::countAllBooks();
        $totalCustomers = User::countCustomers();
        $totalAdmins = User::countAdmins();
        $recentTransactions = Order::getAll([], 8, 0);
        $recentLogs = ActivityLog::getRecent(6);

        require_once __DIR__ . '/../Views/owner/dashboard.php';
    }

    public function admins(): void {
        $admins = User::getAllAdmins();
        require_once __DIR__ . '/../Views/owner/admins.php';
    }

    public function storeAdmin(): void {
        if (!verify_csrf()) {
            set_flash('error', 'Token keamanan tidak valid.');
            redirect('/owner/admins');
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            set_flash('error', 'Nama, email, dan kata sandi admin wajib diisi.');
            redirect('/owner/admins');
        }

        if (User::findByEmail($email)) {
            set_flash('error', 'Email ini sudah terdaftar.');
            redirect('/owner/admins');
        }

        $adminRole = Database::fetch("SELECT id FROM roles WHERE name = 'admin'")['id'] ?? 2;

        User::create([
            'role_id' => $adminRole,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'status' => 'active'
        ]);

        ActivityLog::log($_SESSION['user']['id'], 'CREATE_ADMIN', "Pemilik membuat akun admin baru: {$name} ({$email})");
        set_flash('success', "Akun Admin '{$name}' berhasil ditambahkan.");
        redirect('/owner/admins');
    }

    public function updateAdmin(int $id): void {
        if (!verify_csrf()) {
            set_flash('error', 'Token keamanan tidak valid.');
            redirect('/owner/admins');
        }

        $admin = User::findById($id);
        if (!$admin || $admin['role_name'] !== 'admin') {
            set_flash('error', 'Admin tidak ditemukan.');
            redirect('/owner/admins');
        }

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';

        $data = [
            'name' => $name,
            'phone' => $phone
        ];

        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        User::update($id, $data);
        ActivityLog::log($_SESSION['user']['id'], 'UPDATE_ADMIN', "Memperbarui data admin: {$name}");
        set_flash('success', "Data admin '{$name}' berhasil diperbarui.");
        redirect('/owner/admins');
    }

    public function toggleAdminStatus(int $id): void {
        $admin = User::findById($id);
        if (!$admin || $admin['role_name'] !== 'admin') {
            set_flash('error', 'Admin tidak ditemukan.');
            redirect('/owner/admins');
        }

        User::toggleStatus($id);
        $newStatus = $admin['status'] === 'active' ? 'dinonaktifkan' : 'diaktifkan';
        ActivityLog::log($_SESSION['user']['id'], 'TOGGLE_ADMIN_STATUS', "Status admin {$admin['name']} diubah menjadi {$newStatus}");
        set_flash('info', "Akun admin {$admin['name']} telah {$newStatus}.");
        redirect('/owner/admins');
    }

    public function users(): void {
        $customers = User::getAllCustomers(100, 0);
        require_once __DIR__ . '/../Views/owner/users.php';
    }

    public function toggleUserStatus(int $id): void {
        $user = User::findById($id);
        if (!$user || $user['role_name'] === 'owner') {
            set_flash('error', 'Tidak dapat mengubah status akun ini.');
            redirect('/owner/users');
        }

        User::toggleStatus($id);
        set_flash('info', "Status akun pengguna {$user['name']} berhasil diubah.");
        redirect('/owner/users');
    }

    public function books(): void {
        $books = Book::getAll([], 100, 0);
        $categories = Category::getAll();
        require_once __DIR__ . '/../Views/owner/books.php';
    }

    public function categories(): void {
        $categories = Category::getAll();
        require_once __DIR__ . '/../Views/owner/categories.php';
    }

    public function storeCategory(): void {
        if (!verify_csrf()) {
            set_flash('error', 'Token tidak valid.');
            redirect('/owner/categories');
        }

        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $icon = trim($_POST['icon'] ?? 'book');
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));

        if (empty($name)) {
            set_flash('error', 'Nama kategori wajib diisi.');
            redirect('/owner/categories');
        }

        Category::create([
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'icon' => $icon,
            'is_active' => 1
        ]);

        ActivityLog::log($_SESSION['user']['id'], 'CREATE_CATEGORY', "Membuat kategori baru: {$name}");
        set_flash('success', "Kategori '{$name}' berhasil ditambahkan.");
        redirect('/owner/categories');
    }

    public function stock(): void {
        $books = Database::fetchAll(
            "SELECT b.*, c.name as category_name 
             FROM books b 
             JOIN categories c ON b.category_id = c.id 
             ORDER BY b.stock ASC"
        );
        require_once __DIR__ . '/../Views/owner/stock.php';
    }

    public function updateStock(int $id): void {
        $stock = max(0, (int) ($_POST['stock'] ?? 0));
        Database::execute("UPDATE books SET stock = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?", [$stock, $id]);
        ActivityLog::log($_SESSION['user']['id'], 'UPDATE_STOCK', "Memperbarui stok buku ID {$id} menjadi {$stock}");
        set_flash('success', 'Stok buku berhasil diperbarui.');
        redirect_back('/owner/stock');
    }

    public function orders(): void {
        $filters = [
            'status' => $_GET['status'] ?? 'all',
            'q' => $_GET['q'] ?? ''
        ];
        $orders = Order::getAll($filters, 100, 0);
        require_once __DIR__ . '/../Views/owner/orders.php';
    }

    public function reports(): void {
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');

        $reportOrders = Database::fetchAll(
            "SELECT o.*, u.name as customer_name, p.payment_method 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             LEFT JOIN payments p ON o.id = p.order_id 
             WHERE DATE(o.created_at) BETWEEN ? AND ? 
             ORDER BY o.created_at DESC",
            [$dateFrom, $dateTo]
        );

        $totalIncome = 0;
        $completedCount = 0;
        foreach ($reportOrders as $ro) {
            if ($ro['status'] === 'Selesai') {
                $totalIncome += $ro['total_amount'];
                $completedCount++;
            }
        }

        require_once __DIR__ . '/../Views/owner/reports.php';
    }

    public function settings(): void {
        $settings = Setting::getAll();
        $qrisImageUrl = Setting::getQrisImage();
        require_once __DIR__ . '/../Views/owner/settings.php';
    }

    public function updateSettings(): void {
        if (!verify_csrf()) {
            set_flash('error', 'Token tidak valid.');
            redirect('/owner/settings');
        }

        $data = [
            'site_title'         => trim($_POST['site_title'] ?? 'MENEMACA'),
            'site_tagline'       => trim($_POST['site_tagline'] ?? 'Temukan Makna di Setiap Halaman'),
            'store_email'        => trim($_POST['store_email'] ?? ''),
            'store_phone'        => trim($_POST['store_phone'] ?? ''),
            'store_address'      => trim($_POST['store_address'] ?? ''),
            'bank_bca'           => trim($_POST['bank_bca'] ?? ''),
            'bank_mandiri'       => trim($_POST['bank_mandiri'] ?? ''),
            'bank_bri'           => trim($_POST['bank_bri'] ?? ''),
            'bank_bni'           => trim($_POST['bank_bni'] ?? ''),
            'qris_merchant_name' => trim($_POST['qris_merchant_name'] ?? 'PT Menemaca Literasi Nusantara'),
            'qris_enabled'       => !empty($_POST['qris_enabled']) ? '1' : '0',
            'cod_enabled'        => !empty($_POST['cod_enabled']) ? '1' : '0',
        ];

        // Reset ke QRIS placeholder default jika diminta
        if (!empty($_POST['reset_qris'])) {
            $oldQris = Setting::get('store_qris_image');
            if ($oldQris && str_starts_with($oldQris, '/images/qris/')) {
                $oldAbs = __DIR__ . '/../../public' . $oldQris;
                if (is_file($oldAbs)) {
                    @unlink($oldAbs);
                }
            }
            $data['store_qris_image'] = '/images/qris-menemaca.png';
        }

        // Proses upload gambar QRIS toko jika ada file baru
        if (isset($_FILES['store_qris_image']) && $_FILES['store_qris_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['store_qris_image'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                set_flash('error', 'Terjadi kesalahan saat mengunggah gambar QRIS (kode error: ' . $file['error'] . ').');
                redirect('/owner/settings');
            }

            // Batasi ukuran maks 3 MB
            if ($file['size'] > 3 * 1024 * 1024) {
                set_flash('error', 'Ukuran gambar QRIS terlalu besar. Maksimal 3 MB.');
                redirect('/owner/settings');
            }

            // Validasi ekstensi dan MIME type nyata
            $allowedMimes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp',
            ];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!isset($allowedMimes[$mime]) || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                set_flash('error', 'Format gambar QRIS harus berupa JPG, PNG, atau WEBP yang valid.');
                redirect('/owner/settings');
            }

            $targetDir = __DIR__ . '/../../public/images/qris';
            if (!is_dir($targetDir)) {
                @mkdir($targetDir, 0755, true);
            }

            $newFilename = 'qris-store-' . bin2hex(random_bytes(8)) . '.' . $allowedMimes[$mime];
            $destPath = $targetDir . '/' . $newFilename;

            if (!move_uploaded_file($file['tmp_name'], $destPath)) {
                set_flash('error', 'Gagal menyimpan file gambar QRIS ke server.');
                redirect('/owner/settings');
            }

            // Hapus QRIS kustom lama agar tidak menumpuk
            $oldQris = Setting::get('store_qris_image');
            if ($oldQris && str_starts_with($oldQris, '/images/qris/')) {
                $oldAbs = __DIR__ . '/../../public' . $oldQris;
                if (is_file($oldAbs)) {
                    @unlink($oldAbs);
                }
            }

            $data['store_qris_image'] = '/images/qris/' . $newFilename;
        }

        Setting::updateMany($data);
        ActivityLog::log($_SESSION['user']['id'], 'UPDATE_SETTINGS', "Memperbarui konfigurasi toko dan pengaturan QRIS");
        set_flash('success', 'Pengaturan website & QRIS toko berhasil disimpan.');
        redirect('/owner/settings');
    }

    public function profile(): void {
        $user = User::findById($_SESSION['user']['id']);
        require_once __DIR__ . '/../Views/owner/profile.php';
    }

    public function updateProfile(): void {
        if (!verify_csrf()) {
            set_flash('error', 'Token tidak valid.');
            redirect('/owner/profile');
        }

        $userId = $_SESSION['user']['id'];
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';

        $data = ['name' => $name, 'phone' => $phone];
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        User::update($userId, $data);
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['phone'] = $phone;

        set_flash('success', 'Profil Pemilik berhasil diperbarui.');
        redirect('/owner/profile');
    }

    public function database(): void {
        $dbInfo = Database::getDatabaseInfo();
        require_once __DIR__ . '/../Views/owner/database.php';
    }

    public function databaseBackup(): void {
        $driver = Database::getDriver();
        if ($driver === 'sqlite') {
            $path = Database::getDbPath();
            if (file_exists($path)) {
                header('Content-Type: application/x-sqlite3');
                header('Content-Disposition: attachment; filename="menemaca_' . date('Ymd_His') . '.sqlite"');
                header('Content-Length: ' . filesize($path));
                readfile($path);
                exit;
            }
        }
        
        $dump = Database::generateMysqlDump();
        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="menemaca_backup_' . date('Ymd_His') . '.sql"');
        echo $dump;
        exit;
    }

    public function databaseExportSql(): void {
        $dump = Database::generateMysqlDump();
        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="menemaca_mysql_dump_' . date('Ymd_His') . '.sql"');
        echo $dump;
        exit;
    }

    public function databaseReset(): void {
        if (!verify_csrf()) {
            set_flash('error', 'Token keamanan tidak valid.');
            redirect('/owner/database');
        }

        try {
            require __DIR__ . '/../../database/seeder.php';
            ActivityLog::log($_SESSION['user']['id'], 'DATABASE_RESET', 'Melakukan reset dan re-seed data default toko');
            set_flash('success', 'Database berhasil di-reset dan di-reseed ke data awal!');
        } catch (\Exception $e) {
            set_flash('error', 'Gagal mereset database: ' . $e->getMessage());
        }
        redirect('/owner/database');
    }
}
