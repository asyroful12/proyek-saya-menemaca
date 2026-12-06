<?php
namespace App\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Models\Setting;
use App\Models\ActivityLog;
use App\Config\Database;
use App\Throttle;

class OrderController {
    public function index(): void {
        if (!is_logged_in()) {
            set_flash('info', 'Silakan masuk untuk melihat daftar pesanan Anda.');
            redirect('/login');
        }

        $userId = $_SESSION['user']['id'];
        $status = $_GET['status'] ?? 'Semua';
        $orders = Order::getForUser($userId, $status);

        require_once __DIR__ . '/../Views/orders/index.php';
    }

    public function show(string $orderNumber): void {
        if (!is_logged_in()) {
            set_flash('info', 'Silakan masuk untuk melihat detail pesanan Anda.');
            redirect('/login');
        }

        $order = Order::findByOrderNumber($orderNumber);
        if (!$order) {
            http_response_code(404);
            require_once __DIR__ . '/../Views/404.php';
            return;
        }

        // Proteksi otorisasi (anti IDOR): pembeli hanya boleh melihat pesanannya sendiri (kecuali Admin/Owner)
        $userId = $_SESSION['user']['id'];
        $isStaff = is_admin() || is_owner();
        if ($order['user_id'] != $userId && !$isStaff) {
            set_flash('error', 'Anda tidak memiliki hak akses untuk melihat pesanan ini.');
            redirect('/pesanan');
        }

        $items   = Order::getItems($order['id']);
        $payment = Order::getPayment($order['id']);
        $qrisImageUrl = Setting::getQrisImage();
        $qrisMerchantName = Setting::get('qris_merchant_name', 'PT Menemaca Literasi Nusantara');

        // Cek item yang dapat diulas jika pesanan selesai
        $reviewedBookIds = [];
        if ($order['status'] === Order::STATUS_COMPLETED) {
            $reviews = Database::fetchAll("SELECT book_id FROM reviews WHERE user_id = ? AND order_id = ?", [$userId, $order['id']]);
            $reviewedBookIds = array_column($reviews, 'book_id');
        }

        require_once __DIR__ . '/../Views/orders/show.php';
    }

    /**
     * Unggah bukti pembayaran QRIS atau Transfer Bank (status menjadi Menunggu Verifikasi Admin)
     */
    public function confirmPayment(string $orderNumber): void {
        if (!is_logged_in()) {
            redirect('/login');
        }

        if (!verify_csrf()) {
            set_flash('error', 'Token keamanan tidak valid. Silakan muat ulang halaman.');
            redirect('/pesanan/' . $orderNumber);
        }

        $userId = (int) $_SESSION['user']['id'];
        $order  = Order::findByOrderNumber($orderNumber);
        if (!$order || (int) $order['user_id'] !== $userId) {
            set_flash('error', 'Pesanan tidak ditemukan.');
            redirect('/pesanan');
        }

        if ($order['status'] !== Order::STATUS_AWAITING_PAYMENT) {
            set_flash('info', 'Status pesanan saat ini tidak memerlukan unggah bukti pembayaran.');
            redirect('/pesanan/' . $orderNumber);
        }

        // Rate limiting unggah bukti pembayaran (maks 10 percobaan per 10 menit)
        if (Throttle::blockedFor('upload_proof', 'u:' . $userId, 10, 600) > 0) {
            set_flash('error', 'Terlalu banyak percobaan unggah bukti. Silakan coba lagi beberapa menit kemudian.');
            redirect('/pesanan/' . $orderNumber);
        }
        Throttle::hit('upload_proof', 'u:' . $userId);

        $senderName = trim((string) ($_POST['sender_name'] ?? ''));
        if (mb_strlen($senderName) < 2 || mb_strlen($senderName) > 150) {
            set_flash('error', 'Harap isi nama pengirim (pemilik akun e-wallet / rekening bank) dengan benar.');
            redirect('/pesanan/' . $orderNumber);
        }

        // Validasi file bukti transfer / screenshot QRIS
        if (!isset($_FILES['payment_proof']) || $_FILES['payment_proof']['error'] !== UPLOAD_ERR_OK) {
            set_flash('error', 'Harap lampirkan foto atau screenshot bukti pembayaran Anda.');
            redirect('/pesanan/' . $orderNumber);
        }

        $file = $_FILES['payment_proof'];
        if ($file['size'] > 4 * 1024 * 1024) {
            set_flash('error', 'Ukuran file bukti pembayaran terlalu besar (maksimal 4 MB).');
            redirect('/pesanan/' . $orderNumber);
        }

        $allowedMimes = [
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'image/webp'      => 'webp',
            'application/pdf' => 'pdf',
        ];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!isset($allowedMimes[$mime]) || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
            set_flash('error', 'Format file tidak didukung. Gunakan gambar JPG, PNG, WEBP, atau PDF.');
            redirect('/pesanan/' . $orderNumber);
        }

        $proofDir = __DIR__ . '/../../storage/uploads/proofs';
        if (!is_dir($proofDir)) {
            @mkdir($proofDir, 0755, true);
        }

        // Nama file acak demi keamanan dan mencegah penimpaan file
        $safeOrderNum = preg_replace('/[^A-Za-z0-9\-]/', '', $orderNumber);
        $newFilename  = 'proof_' . $safeOrderNum . '_' . bin2hex(random_bytes(8)) . '.' . $allowedMimes[$mime];
        $destPath     = $proofDir . '/' . $newFilename;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            set_flash('error', 'Gagal menyimpan file bukti pembayaran. Silakan coba lagi.');
            redirect('/pesanan/' . $orderNumber);
        }

        // Hapus bukti lama jika pembeli mengunggah ulang setelah ditolak
        $oldPayment = Order::getPayment($order['id']);
        if (!empty($oldPayment['proof_image']) && !str_starts_with($oldPayment['proof_image'], 'http')) {
            $oldFile = $proofDir . '/' . basename($oldPayment['proof_image']);
            if (is_file($oldFile)) {
                @unlink($oldFile);
            }
        }

        Database::beginTransaction();
        try {
            Database::execute(
                "UPDATE payments 
                 SET proof_image = ?, sender_name = ?, payment_status = 'waiting_verification', 
                     rejection_reason = NULL, paid_at = CURRENT_TIMESTAMP, updated_at = CURRENT_TIMESTAMP 
                 WHERE order_id = ?",
                [$newFilename, $senderName, $order['id']]
            );

            Database::execute(
                "UPDATE orders SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                [Order::STATUS_WAITING_VERIFICATION, $order['id']]
            );

            Database::commit();
        } catch (\Throwable $e) {
            Database::rollBack();
            @unlink($destPath);
            set_flash('error', 'Gagal memperbarui status pembayaran: ' . $e->getMessage());
            redirect('/pesanan/' . $orderNumber);
        }

        ActivityLog::log($userId, 'PAYMENT_PROOF_UPLOADED', "Pembeli mengunggah bukti pembayaran untuk pesanan {$orderNumber} a.n. {$senderName}.");
        set_flash('success', 'Bukti pembayaran berhasil diunggah! Pesanan Anda sedang Menunggu Verifikasi Admin.');
        redirect('/pesanan/' . $orderNumber);
    }

    /**
     * Menampilkan file bukti pembayaran secara aman (hanya pemilik pesanan, Admin, atau Owner)
     */
    public function viewProof(string $orderNumber): void {
        if (!is_logged_in()) {
            http_response_code(403);
            exit('Akses ditolak.');
        }

        $order = Order::findByOrderNumber($orderNumber);
        if (!$order) {
            http_response_code(404);
            exit('Pesanan tidak ditemukan.');
        }

        $userId  = (int) $_SESSION['user']['id'];
        $isStaff = is_admin() || is_owner();
        if ((int) $order['user_id'] !== $userId && !$isStaff) {
            http_response_code(403);
            exit('Anda tidak memiliki izin melihat bukti pembayaran ini.');
        }

        $payment = Order::getPayment($order['id']);
        $proof   = $payment['proof_image'] ?? '';
        if (empty($proof)) {
            http_response_code(404);
            exit('Bukti pembayaran belum tersedia.');
        }

        if (str_starts_with($proof, 'http://') || str_starts_with($proof, 'https://')) {
            header('Location: ' . $proof);
            exit;
        }

        $safeFile = basename($proof);
        $filePath = __DIR__ . '/../../storage/uploads/proofs/' . $safeFile;
        if (!is_file($filePath)) {
            http_response_code(404);
            exit('File bukti pembayaran tidak ditemukan di server.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $filePath) ?: 'application/octet-stream';
        finfo_close($finfo);

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($filePath));
        header('X-Content-Type-Options: nosniff');
        header('Content-Disposition: inline; filename="' . $safeFile . '"');
        readfile($filePath);
        exit;
    }

    /**
     * Unduh file e-book secara aman setelah pembayaran terkonfirmasi
     */
    public function downloadEbook(string $orderNumber, int $bookId): void {
        if (!is_logged_in()) {
            redirect('/login');
        }

        $order = Order::findByOrderNumber($orderNumber);
        if (!$order || (int) $order['user_id'] !== (int) $_SESSION['user']['id']) {
            set_flash('error', 'Pesanan tidak ditemukan atau bukan milik Anda.');
            redirect('/pesanan');
        }

        $paidStatuses = [
            Order::STATUS_PAYMENT_CONFIRMED,
            Order::STATUS_PROCESSING,
            Order::STATUS_PACKED,
            Order::STATUS_SHIPPED,
            Order::STATUS_COMPLETED,
        ];
        if (!in_array($order['status'], $paidStatuses, true)) {
            set_flash('error', 'E-Book hanya dapat diunduh setelah pembayaran Anda terkonfirmasi.');
            redirect('/pesanan/' . $orderNumber);
        }

        $items = Order::getItems($order['id']);
        $targetBook = null;
        foreach ($items as $it) {
            if ((int) $it['book_id'] === $bookId && strtolower($it['book_format'] ?? '') === 'e-book') {
                $targetBook = $it;
                break;
            }
        }

        if (!$targetBook || empty($targetBook['book_ebook_file'])) {
            set_flash('error', 'File E-Book tidak ditemukan pada pesanan ini.');
            redirect('/pesanan/' . $orderNumber);
        }

        $safeFile = basename($targetBook['book_ebook_file']);
        $filePath = __DIR__ . '/../../storage/ebooks/' . $safeFile;
        if (!is_file($filePath)) {
            set_flash('error', 'File E-Book sedang tidak tersedia di server.');
            redirect('/pesanan/' . $orderNumber);
        }

        ActivityLog::log($_SESSION['user']['id'], 'DOWNLOAD_EBOOK', "Mengunduh E-Book '{$targetBook['book_title']}' dari pesanan {$orderNumber}");
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9_\-.]/', '_', $targetBook['book_title']) . '.pdf"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }

    public function cancel(string $orderNumber): void {
        if (!is_logged_in()) {
            redirect('/login');
        }

        if (!verify_csrf()) {
            set_flash('error', 'Token tidak valid.');
            redirect('/pesanan/' . $orderNumber);
        }

        $order = Order::findByOrderNumber($orderNumber);
        if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
            set_flash('error', 'Pesanan tidak ditemukan.');
            redirect('/pesanan');
        }

        if (!in_array($order['status'], [Order::STATUS_AWAITING_PAYMENT, Order::STATUS_WAITING_VERIFICATION], true)) {
            set_flash('error', 'Pesanan yang telah diproses tidak dapat dibatalkan secara langsung.');
            redirect('/pesanan/' . $orderNumber);
        }

        $reason = trim($_POST['cancellation_reason'] ?? 'Dibatalkan oleh pelanggan');
        Order::updateStatus($order['id'], Order::STATUS_CANCELLED, null, $reason);

        ActivityLog::log($_SESSION['user']['id'], 'ORDER_CANCELLED', "Pesanan {$orderNumber} dibatalkan oleh pengguna: {$reason}");
        set_flash('info', 'Pesanan Anda telah berhasil dibatalkan.');
        redirect('/pesanan/' . $orderNumber);
    }

    public function addReview(): void {
        if (!is_logged_in()) {
            redirect('/login');
        }

        if (!verify_csrf()) {
            set_flash('error', 'Token tidak valid.');
            redirect('/pesanan');
        }

        $orderId = (int) ($_POST['order_id'] ?? 0);
        $bookId = (int) ($_POST['book_id'] ?? 0);
        $rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
        $comment = trim($_POST['comment'] ?? '');

        $order = Order::findById($orderId);
        if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
            set_flash('error', 'Data pesanan tidak sah.');
            redirect('/pesanan');
        }

        if ($order['status'] !== Order::STATUS_COMPLETED) {
            set_flash('error', 'Ulasan hanya dapat diberikan setelah pesanan berstatus Selesai.');
            redirect('/pesanan/' . $order['order_number']);
        }

        if (empty($comment)) {
            set_flash('error', 'Harap tuliskan ulasan Anda mengenai buku ini.');
            redirect('/pesanan/' . $order['order_number']);
        }

        Review::create([
            'order_id' => $orderId,
            'book_id' => $bookId,
            'user_id' => $_SESSION['user']['id'],
            'rating' => $rating,
            'comment' => $comment
        ]);

        ActivityLog::log($_SESSION['user']['id'], 'REVIEW_ADDED', "Memberikan ulasan bintang {$rating} untuk buku ID: {$bookId}");
        set_flash('success', 'Terima kasih atas ulasan Anda! Ulasan Anda sangat berharga bagi pembaca lain.');
        redirect('/pesanan/' . $order['order_number']);
    }
}
