<?php
namespace App\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use App\Models\Review;
use App\Models\ActivityLog;
use App\Config\Database;

class AdminController {
    public function dashboard(): void {
        $totalProducts = Book::countAllBooks();
        $availableProducts = Book::countAvailableBooks();
        $lowStockProducts = Book::countLowStock(20);
        
        $stats = Order::getStatistics();
        $recentOrders = Order::getAll([], 6, 0);
        $lowStockList = Book::getLowStockBooks(20);

        require_once __DIR__ . '/../Views/admin/dashboard.php';
    }

    public function books(): void {
        $filters = [
            'q' => $_GET['q'] ?? '',
            'category' => $_GET['kategori'] ?? ''
        ];
        $books = Book::getAll($filters, 100, 0);
        $categories = Category::getAll();
        require_once __DIR__ . '/../Views/admin/books.php';
    }

    public function createBook(): void {
        $categories = Category::getAllActive();
        require_once __DIR__ . '/../Views/admin/book_create.php';
    }

    public function storeBook(): void {
        if (!verify_csrf()) {
            set_flash('error', 'Token keamanan tidak valid.');
            redirect('/admin/books/create');
        }

        $title = trim($_POST['title'] ?? '');
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $author = trim($_POST['author'] ?? '');
        $publisher = trim($_POST['publisher'] ?? '');
        $publicationYear = (int) ($_POST['publication_year'] ?? date('Y'));
        $isbn = trim($_POST['isbn'] ?? '');
        $pages = (int) ($_POST['pages'] ?? 200);
        $language = trim($_POST['language'] ?? 'Bahasa Indonesia');
        $weight = (int) ($_POST['weight_gram'] ?? 350);
        $format = trim($_POST['format'] ?? 'Soft Cover');
        $normalPrice = (float) ($_POST['normal_price'] ?? 0);
        $discountPercent = (int) ($_POST['discount_percent'] ?? 0);
        $stock = (int) ($_POST['stock'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $coverImage = trim($_POST['cover_image'] ?? 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=600&q=80');

        if (empty($title) || empty($author) || empty($publisher) || empty($isbn) || $normalPrice <= 0) {
            set_flash('error', 'Harap isi semua kolom informasi buku wajib dengan benar.');
            redirect('/admin/books/create');
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        // Check uniqueness of slug
        $existing = Book::findBySlug($slug);
        if ($existing) {
            $slug .= '-' . rand(100, 999);
        }

        $price = round($normalPrice * (1 - ($discountPercent / 100)));

        $bookId = Book::create([
            'category_id' => $categoryId,
            'title' => $title,
            'slug' => $slug,
            'author' => $author,
            'publisher' => $publisher,
            'publication_year' => $publicationYear,
            'isbn' => $isbn,
            'pages' => $pages,
            'language' => $language,
            'weight_gram' => $weight,
            'format' => $format,
            'normal_price' => $normalPrice,
            'discount_percent' => $discountPercent,
            'price' => $price,
            'stock' => $stock,
            'description' => $description,
            'cover_image' => $coverImage,
            'is_featured' => !empty($_POST['is_featured']) ? 1 : 0,
            'is_bestseller' => !empty($_POST['is_bestseller']) ? 1 : 0,
            'is_new_arrival' => !empty($_POST['is_new_arrival']) ? 1 : 0,
            'is_recommendation' => !empty($_POST['is_recommendation']) ? 1 : 0
        ]);

        ActivityLog::log($_SESSION['user']['id'], 'ADD_BOOK', "Admin menambahkan buku baru: {$title}");
        set_flash('success', "Buku '{$title}' berhasil ditambahkan ke katalog!");
        redirect('/admin/books');
    }

    public function editBook(int $id): void {
        $book = Book::findById($id);
        if (!$book) {
            set_flash('error', 'Buku tidak ditemukan.');
            redirect('/admin/books');
        }

        $categories = Category::getAllActive();
        require_once __DIR__ . '/../Views/admin/book_edit.php';
    }

    public function updateBook(int $id): void {
        if (!verify_csrf()) {
            set_flash('error', 'Token tidak valid.');
            redirect('/admin/books/edit/' . $id);
        }

        $book = Book::findById($id);
        if (!$book) {
            set_flash('error', 'Buku tidak ditemukan.');
            redirect('/admin/books');
        }

        $title = trim($_POST['title'] ?? '');
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $author = trim($_POST['author'] ?? '');
        $publisher = trim($_POST['publisher'] ?? '');
        $publicationYear = (int) ($_POST['publication_year'] ?? date('Y'));
        $isbn = trim($_POST['isbn'] ?? '');
        $pages = (int) ($_POST['pages'] ?? 200);
        $language = trim($_POST['language'] ?? 'Bahasa Indonesia');
        $weight = (int) ($_POST['weight_gram'] ?? 350);
        $format = trim($_POST['format'] ?? 'Soft Cover');
        $normalPrice = (float) ($_POST['normal_price'] ?? 0);
        $discountPercent = (int) ($_POST['discount_percent'] ?? 0);
        $stock = (int) ($_POST['stock'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $coverImage = trim($_POST['cover_image'] ?? $book['cover_image']);

        $price = round($normalPrice * (1 - ($discountPercent / 100)));

        Book::update($id, [
            'category_id' => $categoryId,
            'title' => $title,
            'author' => $author,
            'publisher' => $publisher,
            'publication_year' => $publicationYear,
            'isbn' => $isbn,
            'pages' => $pages,
            'language' => $language,
            'weight_gram' => $weight,
            'format' => $format,
            'normal_price' => $normalPrice,
            'discount_percent' => $discountPercent,
            'price' => $price,
            'stock' => $stock,
            'description' => $description,
            'cover_image' => $coverImage,
            'is_featured' => !empty($_POST['is_featured']) ? 1 : 0,
            'is_bestseller' => !empty($_POST['is_bestseller']) ? 1 : 0,
            'is_new_arrival' => !empty($_POST['is_new_arrival']) ? 1 : 0,
            'is_recommendation' => !empty($_POST['is_recommendation']) ? 1 : 0
        ]);

        ActivityLog::log($_SESSION['user']['id'], 'UPDATE_BOOK', "Admin memperbarui informasi buku: {$title}");
        set_flash('success', "Informasi buku '{$title}' berhasil diperbarui.");
        redirect('/admin/books');
    }

    public function deleteBook(int $id): void {
        $book = Book::findById($id);
        if ($book) {
            Book::delete($id);
            ActivityLog::log($_SESSION['user']['id'], 'DELETE_BOOK', "Admin menghapus buku: {$book['title']}");
            set_flash('info', "Buku '{$book['title']}' berhasil dihapus.");
        }
        redirect('/admin/books');
    }

    public function categories(): void {
        $categories = Category::getAll();
        require_once __DIR__ . '/../Views/admin/categories.php';
    }

    public function stock(): void {
        $books = Database::fetchAll(
            "SELECT b.*, c.name as category_name 
             FROM books b 
             JOIN categories c ON b.category_id = c.id 
             ORDER BY b.stock ASC"
        );
        require_once __DIR__ . '/../Views/admin/stock.php';
    }

    public function updateStock(int $id): void {
        $stock = max(0, (int) ($_POST['stock'] ?? 0));
        Database::execute("UPDATE books SET stock = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?", [$stock, $id]);
        ActivityLog::log($_SESSION['user']['id'], 'UPDATE_STOCK', "Admin memperbarui stok buku ID {$id} menjadi {$stock}");
        set_flash('success', 'Stok buku berhasil diperbarui.');
        redirect_back('/admin/stock');
    }

    public function orders(): void {
        $filters = [
            'status' => $_GET['status'] ?? 'all',
            'q' => trim($_GET['q'] ?? '')
        ];
        $orders = Order::getAll($filters, 100, 0);
        $waitingVerificationCount = Order::countAll(['status' => Order::STATUS_WAITING_VERIFICATION]);
        $statusCounts = [
            'all' => Order::countAll(),
            Order::STATUS_AWAITING_PAYMENT => Order::countAll(['status' => Order::STATUS_AWAITING_PAYMENT]),
            Order::STATUS_WAITING_VERIFICATION => $waitingVerificationCount,
            Order::STATUS_PAYMENT_CONFIRMED => Order::countAll(['status' => Order::STATUS_PAYMENT_CONFIRMED]),
            Order::STATUS_PROCESSING => Order::countAll(['status' => Order::STATUS_PROCESSING]),
            Order::STATUS_PACKED => Order::countAll(['status' => Order::STATUS_PACKED]),
            Order::STATUS_SHIPPED => Order::countAll(['status' => Order::STATUS_SHIPPED]),
            Order::STATUS_COMPLETED => Order::countAll(['status' => Order::STATUS_COMPLETED]),
            Order::STATUS_CANCELLED => Order::countAll(['status' => Order::STATUS_CANCELLED]),
        ];
        require_once __DIR__ . '/../Views/admin/orders.php';
    }

    /**
     * Verifikasi bukti pembayaran QRIS / Transfer Bank oleh Admin
     */
    public function verifyPayment(int $id): void {
        if (!verify_csrf()) {
            set_flash('error', 'Token keamanan tidak valid.');
            redirect('/admin/orders');
        }

        $order = Order::findById($id);
        if (!$order) {
            set_flash('error', 'Pesanan tidak ditemukan.');
            redirect('/admin/orders');
        }

        $decision = trim($_POST['decision'] ?? '');
        if ($decision === 'approve') {
            try {
                Order::approvePayment($id);
                ActivityLog::log($_SESSION['user']['id'], 'PAYMENT_APPROVED', "Admin menyetujui pembayaran pesanan {$order['order_number']} dan memotong stok buku.");
                set_flash('success', "Pembayaran pesanan #{$order['order_number']} berhasil disetujui! Status menjadi Pembayaran Dikonfirmasi & stok buku telah dipotong.");
            } catch (\Exception $e) {
                set_flash('error', 'Gagal menyetujui pembayaran: ' . $e->getMessage());
            }
        } elseif ($decision === 'reject') {
            $reason = trim($_POST['rejection_reason'] ?? '');
            if (empty($reason)) {
                set_flash('error', 'Harap tuliskan alasan penolakan pembayaran agar pembeli dapat memperbaikinya.');
                redirect_back('/admin/orders');
            }
            Order::rejectPayment($id, $reason);
            ActivityLog::log($_SESSION['user']['id'], 'PAYMENT_REJECTED', "Admin menolak pembayaran pesanan {$order['order_number']}. Alasan: {$reason}");
            set_flash('info', "Pembayaran pesanan #{$order['order_number']} ditolak. Alasan telah dikirim ke pembeli untuk unggah ulang bukti.");
        } else {
            set_flash('error', 'Tindakan verifikasi tidak dikenali.');
        }

        redirect_back('/admin/orders');
    }

    public function updateOrderStatus(int $id): void {
        if (!verify_csrf()) {
            set_flash('error', 'Token keamanan tidak valid. Silakan muat ulang halaman.');
            redirect('/admin/orders');
        }

        $order = Order::findById($id);
        if (!$order) {
            set_flash('error', 'Pesanan tidak ditemukan.');
            redirect('/admin/orders');
        }

        $allowedStatuses = [
            Order::STATUS_AWAITING_PAYMENT,
            Order::STATUS_WAITING_VERIFICATION,
            Order::STATUS_PAYMENT_CONFIRMED,
            Order::STATUS_PROCESSING,
            Order::STATUS_PACKED,
            Order::STATUS_SHIPPED,
            Order::STATUS_COMPLETED,
            Order::STATUS_CANCELLED,
        ];

        $newStatus = trim($_POST['status'] ?? $order['status']);
        if (!in_array($newStatus, $allowedStatuses, true)) {
            set_flash('error', 'Status pesanan tidak valid.');
            redirect_back('/admin/orders');
        }

        $trackingNumber = trim($_POST['tracking_number'] ?? '');
        if ($trackingNumber === '') {
            $trackingNumber = $order['tracking_number'];
        }

        $reason = null;
        if ($newStatus === Order::STATUS_CANCELLED) {
            $reason = trim($_POST['cancellation_reason'] ?? '');
            if ($reason === '') {
                $reason = 'Dibatalkan oleh Admin';
            }
        }

        $ok = Order::updateStatus($id, $newStatus, $trackingNumber, $reason);
        if (!$ok) {
            set_flash('error', "Gagal mengubah status pesanan #{$order['order_number']}. Periksa ketersediaan stok buku.");
            redirect_back('/admin/orders');
        }
        ActivityLog::log($_SESSION['user']['id'], 'UPDATE_ORDER_STATUS', "Admin mengubah status pesanan {$order['order_number']} menjadi '{$newStatus}'");
        set_flash('success', "Status pesanan #{$order['order_number']} berhasil diubah menjadi '{$newStatus}'.");
        redirect_back('/admin/orders');
    }

    public function users(): void {
        // Read-only customer view. Admin cannot edit owner or fellow admins!
        $customers = User::getAllCustomers(100, 0);
        require_once __DIR__ . '/../Views/admin/users.php';
    }

    public function reviews(): void {
        $reviews = Review::getAllForAdmin(100, 0);
        require_once __DIR__ . '/../Views/admin/reviews.php';
    }

    public function updateReviewStatus(int $id): void {
        $status = $_POST['status'] ?? 'approved';
        Review::updateStatus($id, $status);
        ActivityLog::log($_SESSION['user']['id'], 'MODERATE_REVIEW', "Admin mengubah status ulasan ID {$id} menjadi {$status}");
        set_flash('success', 'Status ulasan berhasil diperbarui.');
        redirect('/admin/reviews');
    }

    public function profile(): void {
        $user = User::findById($_SESSION['user']['id']);
        require_once __DIR__ . '/../Views/admin/profile.php';
    }

    public function updateProfile(): void {
        if (!verify_csrf()) {
            set_flash('error', 'Token tidak valid.');
            redirect('/admin/profile');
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

        set_flash('success', 'Profil Admin berhasil diperbarui.');
        redirect('/admin/profile');
    }
}
