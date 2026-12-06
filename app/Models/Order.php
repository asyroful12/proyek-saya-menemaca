<?php
namespace App\Models;

use App\Config\Database;
use Exception;

class Order {
    const STATUS_AWAITING_PAYMENT = 'Menunggu Pembayaran';
    const STATUS_WAITING_VERIFICATION = 'Menunggu Verifikasi Admin';
    const STATUS_PAYMENT_CONFIRMED = 'Pembayaran Dikonfirmasi';
    const STATUS_PROCESSING = 'Diproses';
    const STATUS_PACKED = 'Dikemas';
    const STATUS_SHIPPED = 'Dikirim';
    const STATUS_COMPLETED = 'Selesai';
    const STATUS_CANCELLED = 'Dibatalkan';

    public static function createOrder(array $orderData, array $items, array $paymentData): ?string {
        Database::beginTransaction();
        try {
            // Generate unique Order Number: MNM-YYYYMMDD-XXXX
            $orderNumber = 'MNM-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $isCod = (($paymentData['payment_method'] ?? '') === 'COD');
            $stockDeducted = $isCod ? 1 : 0;

            Database::execute(
                "INSERT INTO orders (
                    order_number, user_id, status, subtotal, shipping_cost, discount_amount, 
                    total_amount, shipping_courier, recipient_name, recipient_phone, 
                    shipping_address, shipping_city, shipping_district, shipping_postal_code, notes, stock_deducted
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $orderNumber,
                    $orderData['user_id'],
                    self::STATUS_AWAITING_PAYMENT,
                    $orderData['subtotal'],
                    $orderData['shipping_cost'] ?? 0,
                    $orderData['discount_amount'] ?? 0,
                    $orderData['total_amount'],
                    $orderData['shipping_courier'] ?? 'JNE Regular',
                    $orderData['recipient_name'],
                    $orderData['recipient_phone'],
                    $orderData['shipping_address'],
                    $orderData['shipping_city'],
                    $orderData['shipping_district'],
                    $orderData['shipping_postal_code'],
                    $orderData['notes'] ?? null,
                    $stockDeducted
                ]
            );
            $orderId = Database::lastInsertId();

            // Insert Order Items and verify stock (deduct immediately only for COD; non-COD deducted upon Admin payment approval)
            foreach ($items as $item) {
                $book = Database::fetch("SELECT id, title, author, cover_image, price, stock FROM books WHERE id = ?", [$item['book_id']]);
                if (!$book || $book['stock'] < $item['quantity']) {
                    throw new Exception("Stok untuk buku '" . ($book['title'] ?? 'yang dipilih') . "' tidak mencukupi.");
                }

                Database::execute(
                    "INSERT INTO order_items (order_id, book_id, book_title, book_author, book_cover, book_price, quantity, subtotal)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                    [
                        $orderId,
                        $book['id'],
                        $book['title'],
                        $book['author'],
                        $book['cover_image'],
                        $item['price'],
                        $item['quantity'],
                        $item['price'] * $item['quantity']
                    ]
                );

                if ($isCod) {
                    Database::execute(
                        "UPDATE books SET stock = stock - ?, sold_count = sold_count + ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                        [$item['quantity'], $item['quantity'], $book['id']]
                    );
                }
            }

            // Create Payment record
            Database::execute(
                "INSERT INTO payments (order_id, payment_method, payment_channel, account_number, amount, payment_status)
                 VALUES (?, ?, ?, ?, ?, ?)",
                [
                    $orderId,
                    $paymentData['payment_method'],
                    $paymentData['payment_channel'],
                    $paymentData['account_number'] ?? null,
                    $orderData['total_amount'],
                    'pending'
                ]
            );

            // Log activity
            Database::execute(
                "INSERT INTO activity_logs (user_id, action, description) VALUES (?, 'ORDER_CREATED', ?)",
                [$orderData['user_id'], "Pesanan {$orderNumber} berhasil dibuat dengan total " . \rupiah($orderData['total_amount'])]
            );

            Database::commit();
            return $orderNumber;
        } catch (Exception $e) {
            Database::rollBack();
            throw $e;
        }
    }

    public static function findByOrderNumber(string $orderNumber): ?array {
        return Database::fetch(
            "SELECT o.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             WHERE o.order_number = ?",
            [$orderNumber]
        );
    }

    public static function findById(int $id): ?array {
        return Database::fetch(
            "SELECT o.*, u.name as customer_name, u.email as customer_email, u.phone as customer_phone 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             WHERE o.id = ?",
            [$id]
        );
    }

    public static function getItems(int $orderId): array {
        return Database::fetchAll(
            "SELECT oi.*, b.slug as book_slug, b.format as book_format, b.ebook_file as book_ebook_file 
             FROM order_items oi 
             LEFT JOIN books b ON oi.book_id = b.id 
             WHERE oi.order_id = ? 
             ORDER BY oi.id ASC",
            [$orderId]
        );
    }

    public static function getPayment(int $orderId): ?array {
        return Database::fetch("SELECT * FROM payments WHERE order_id = ?", [$orderId]);
    }

    public static function getForUser(int $userId, ?string $status = null): array {
        $sql = "SELECT o.*, 
                       (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count,
                       (SELECT book_title FROM order_items WHERE order_id = o.id LIMIT 1) as first_item_title,
                       (SELECT book_cover FROM order_items WHERE order_id = o.id LIMIT 1) as first_item_cover
                FROM orders o 
                WHERE o.user_id = ?";
        $params = [$userId];

        if ($status && $status !== 'Semua') {
            $sql .= " AND o.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY o.id DESC";
        return Database::fetchAll($sql, $params);
    }

    public static function getAll(array $filters = [], int $limit = 20, int $offset = 0): array {
        $where = ["1=1"];
        $params = [];

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $where[] = "o.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['q'])) {
            $where[] = "(o.order_number LIKE ? OR o.recipient_name LIKE ? OR u.name LIKE ?)";
            $q = '%' . $filters['q'] . '%';
            $params[] = $q;
            $params[] = $q;
            $params[] = $q;
        }

        if (!empty($filters['date_from'])) {
            $where[] = "DATE(o.created_at) >= ?";
            $params[] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $where[] = "DATE(o.created_at) <= ?";
            $params[] = $filters['date_to'];
        }

        $sql = "SELECT o.*, u.name as customer_name, u.email as customer_email,
                       p.payment_method, p.payment_channel, p.payment_status, p.proof_image, p.sender_name, p.rejection_reason, p.paid_at, p.confirmed_at,
                       (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                LEFT JOIN payments p ON o.id = p.order_id 
                WHERE " . implode(' AND ', $where) . " 
                ORDER BY o.id DESC 
                LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return Database::fetchAll($sql, $params);
    }

    public static function countAll(array $filters = []): int {
        $where = ["1=1"];
        $params = [];

        if (!empty($filters['status']) && $filters['status'] !== 'all') {
            $where[] = "o.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['q'])) {
            $where[] = "(o.order_number LIKE ? OR o.recipient_name LIKE ? OR u.name LIKE ?)";
            $q = '%' . $filters['q'] . '%';
            $params[] = $q;
            $params[] = $q;
            $params[] = $q;
        }

        $sql = "SELECT COUNT(*) as cnt 
                FROM orders o 
                JOIN users u ON o.user_id = u.id 
                WHERE " . implode(' AND ', $where);

        return (int) (Database::fetch($sql, $params)['cnt'] ?? 0);
    }

    /**
     * Potong stok buku secara atomik (hanya jika belum pernah dipotong pada pesanan ini).
     */
    private static function deductStockIfNeeded(int $orderId): void {
        $order = Database::fetch("SELECT id, stock_deducted FROM orders WHERE id = ?", [$orderId]);
        if (!$order || (int) ($order['stock_deducted'] ?? 0) === 1) {
            return;
        }

        $items = Database::fetchAll("SELECT book_id, book_title, quantity FROM order_items WHERE order_id = ?", [$orderId]);
        foreach ($items as $item) {
            $book = Database::fetch("SELECT id, title, stock FROM books WHERE id = ?", [$item['book_id']]);
            if (!$book || (int) $book['stock'] < (int) $item['quantity']) {
                throw new Exception("Stok buku '" . ($item['book_title'] ?? 'terpilih') . "' tidak mencukupi untuk mengonfirmasi pesanan ini.");
            }
            Database::execute(
                "UPDATE books SET stock = stock - ?, sold_count = sold_count + ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                [$item['quantity'], $item['quantity'], $item['book_id']]
            );
        }

        Database::execute("UPDATE orders SET stock_deducted = 1 WHERE id = ?", [$orderId]);
    }

    /**
     * Kembalikan stok buku jika sebelumnya sudah terpotong.
     */
    private static function restoreStockIfDeducted(int $orderId): void {
        $order = Database::fetch("SELECT id, stock_deducted FROM orders WHERE id = ?", [$orderId]);
        if (!$order || (int) ($order['stock_deducted'] ?? 0) !== 1) {
            return;
        }

        $items = Database::fetchAll("SELECT book_id, quantity FROM order_items WHERE order_id = ?", [$orderId]);
        foreach ($items as $item) {
            Database::execute(
                "UPDATE books SET stock = stock + ?, sold_count = CASE WHEN sold_count >= ? THEN sold_count - ? ELSE 0 END WHERE id = ?",
                [$item['quantity'], $item['quantity'], $item['quantity'], $item['book_id']]
            );
        }

        Database::execute("UPDATE orders SET stock_deducted = 0 WHERE id = ?", [$orderId]);
    }

    /**
     * Persetujuan Pembayaran oleh Admin (mengubah status ke Step 2: Pembayaran Dikonfirmasi & memotong stok)
     */
    public static function approvePayment(int $id): bool {
        Database::beginTransaction();
        try {
            $order = Database::fetch("SELECT id, status FROM orders WHERE id = ?", [$id]);
            if (!$order) {
                throw new Exception("Pesanan tidak ditemukan.");
            }
            if ($order['status'] === self::STATUS_CANCELLED) {
                throw new Exception("Pesanan yang sudah dibatalkan tidak dapat disetujui.");
            }

            self::deductStockIfNeeded($id);

            Database::execute(
                "UPDATE orders SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                [self::STATUS_PAYMENT_CONFIRMED, $id]
            );
            Database::execute(
                "UPDATE payments SET payment_status = 'confirmed', rejection_reason = NULL, confirmed_at = CURRENT_TIMESTAMP, updated_at = CURRENT_TIMESTAMP WHERE order_id = ?",
                [$id]
            );

            Database::commit();
            return true;
        } catch (Exception $e) {
            Database::rollBack();
            throw $e;
        }
    }

    /**
     * Penolakan Pembayaran oleh Admin disertai alasan penolakan
     */
    public static function rejectPayment(int $id, string $reason): bool {
        Database::beginTransaction();
        try {
            $order = Database::fetch("SELECT id, status FROM orders WHERE id = ?", [$id]);
            if (!$order) {
                throw new Exception("Pesanan tidak ditemukan.");
            }

            self::restoreStockIfDeducted($id);

            Database::execute(
                "UPDATE orders SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                [self::STATUS_AWAITING_PAYMENT, $id]
            );
            Database::execute(
                "UPDATE payments SET payment_status = 'rejected', rejection_reason = ?, confirmed_at = NULL, updated_at = CURRENT_TIMESTAMP WHERE order_id = ?",
                [$reason, $id]
            );

            Database::commit();
            return true;
        } catch (Exception $e) {
            Database::rollBack();
            return false;
        }
    }

    public static function updateStatus(int $id, string $status, ?string $trackingNumber = null, ?string $reason = null): bool {
        $fields = ["status = ?", "updated_at = CURRENT_TIMESTAMP"];
        $params = [$status];

        if ($trackingNumber !== null) {
            $fields[] = "tracking_number = ?";
            $params[] = $trackingNumber;
        }

        if ($reason !== null) {
            $fields[] = "cancellation_reason = ?";
            $params[] = $reason;
        }

        $params[] = $id;

        Database::beginTransaction();
        try {
            // Jika status masuk tahap konfirmasi / diproses / dikirim / selesai, pastikan stok sudah terpotong
            if (in_array($status, [self::STATUS_PAYMENT_CONFIRMED, self::STATUS_PROCESSING, self::STATUS_PACKED, self::STATUS_SHIPPED, self::STATUS_COMPLETED])) {
                self::deductStockIfNeeded($id);
                Database::execute(
                    "UPDATE payments SET payment_status = 'confirmed', rejection_reason = NULL, confirmed_at = COALESCE(confirmed_at, CURRENT_TIMESTAMP), updated_at = CURRENT_TIMESTAMP WHERE order_id = ?",
                    [$id]
                );
            }

            // Jika dibatalkan, kembalikan stok (hanya bila sebelumnya terpotong)
            if ($status === self::STATUS_CANCELLED) {
                self::restoreStockIfDeducted($id);
                Database::execute("UPDATE payments SET payment_status = 'failed', updated_at = CURRENT_TIMESTAMP WHERE order_id = ?", [$id]);
            }

            Database::execute("UPDATE orders SET " . implode(', ', $fields) . " WHERE id = ?", $params);

            Database::commit();
            return true;
        } catch (Exception $e) {
            Database::rollBack();
            return false;
        }
    }

    public static function getStatistics(): array {
        $totalRevenue = (float) (Database::fetch(
            "SELECT COALESCE(SUM(total_amount), 0) as rev FROM orders WHERE status = 'Selesai'"
        )['rev'] ?? 0);

        $totalOrders = (int) (Database::fetch("SELECT COUNT(*) as cnt FROM orders")['cnt'] ?? 0);
        $newOrders = (int) (Database::fetch("SELECT COUNT(*) as cnt FROM orders WHERE status IN ('Menunggu Pembayaran', 'Menunggu Verifikasi Admin', 'Pembayaran Dikonfirmasi')")['cnt'] ?? 0);
        $processingOrders = (int) (Database::fetch("SELECT COUNT(*) as cnt FROM orders WHERE status IN ('Diproses', 'Dikemas', 'Dikirim')")['cnt'] ?? 0);
        $completedOrders = (int) (Database::fetch("SELECT COUNT(*) as cnt FROM orders WHERE status = 'Selesai'")['cnt'] ?? 0);
        $cancelledOrders = (int) (Database::fetch("SELECT COUNT(*) as cnt FROM orders WHERE status = 'Dibatalkan'")['cnt'] ?? 0);

        // Best selling books by order_items
        $topBooks = Database::fetchAll(
            "SELECT oi.book_title, oi.book_cover, SUM(oi.quantity) as total_qty, SUM(oi.subtotal) as total_sales 
             FROM order_items oi 
             JOIN orders o ON oi.order_id = o.id 
             WHERE o.status != 'Dibatalkan' 
             GROUP BY oi.book_id 
             ORDER BY total_qty DESC 
             LIMIT 5"
        );

        // Daily sales trend for chart (Standard SQL DATE() works in both SQLite & MySQL)
        $salesTrend = Database::fetchAll(
            "SELECT DATE(created_at) as sale_date, 
                    COUNT(id) as order_count, 
                    COALESCE(SUM(total_amount), 0) as daily_revenue 
             FROM orders 
             WHERE status != 'Dibatalkan' 
             GROUP BY sale_date 
             ORDER BY sale_date DESC 
             LIMIT 14"
        );

        // Status distribution for chart
        $statusDistribution = Database::fetchAll(
            "SELECT status, COUNT(*) as count 
             FROM orders 
             GROUP BY status"
        );

        // Category sales & stock distribution for chart
        $categorySales = Database::fetchAll(
            "SELECT c.name as category_name, 
                    COALESCE(SUM(oi.quantity), 0) as total_sold,
                    COALESCE(SUM(oi.subtotal), 0) as total_revenue,
                    COUNT(DISTINCT b.id) as book_count,
                    COALESCE(SUM(b.stock), 0) as total_stock
             FROM categories c
             LEFT JOIN books b ON b.category_id = c.id
             LEFT JOIN order_items oi ON oi.book_id = b.id
             LEFT JOIN orders o ON o.id = oi.order_id AND o.status != 'Dibatalkan'
             GROUP BY c.id, c.name
             ORDER BY total_sold DESC, total_revenue DESC
             LIMIT 8"
        );

        return [
            'total_revenue' => $totalRevenue,
            'total_orders' => $totalOrders,
            'new_orders' => $newOrders,
            'processing_orders' => $processingOrders,
            'completed_orders' => $completedOrders,
            'cancelled_orders' => $cancelledOrders,
            'top_books' => $topBooks,
            'sales_trend' => array_reverse($salesTrend),
            'status_distribution' => $statusDistribution,
            'category_sales' => $categorySales
        ];
    }
}
