<?php
namespace App\Models;

use App\Config\Database;

class Review {
    public static function getForBook(int $bookId, int $limit = 10): array {
        return Database::fetchAll(
            "SELECT r.*, u.name as reviewer_name, u.avatar as reviewer_avatar 
             FROM reviews r 
             JOIN users u ON r.user_id = u.id 
             WHERE r.book_id = ? AND r.status = 'approved' 
             ORDER BY r.id DESC 
             LIMIT ?",
            [$bookId, $limit]
        );
    }

    public static function canUserReview(int $userId, int $bookId): bool {
        // User must have a completed order containing this book and not already reviewed it
        $orderWithBook = Database::fetch(
            "SELECT o.id 
             FROM orders o 
             JOIN order_items oi ON o.id = oi.order_id 
             WHERE o.user_id = ? AND oi.book_id = ? AND o.status = 'Selesai' 
             LIMIT 1",
            [$userId, $bookId]
        );

        if (!$orderWithBook) return false;

        $alreadyReviewed = Database::fetch(
            "SELECT id FROM reviews WHERE user_id = ? AND book_id = ?",
            [$userId, $bookId]
        );

        return empty($alreadyReviewed);
    }

    public static function create(array $data): int {
        Database::execute(
            "INSERT INTO reviews (order_id, book_id, user_id, rating, comment, is_verified_purchase, status) 
             VALUES (?, ?, ?, ?, ?, 1, 'approved')",
            [
                $data['order_id'] ?? null,
                $data['book_id'],
                $data['user_id'],
                $data['rating'],
                $data['comment']
            ]
        );
        $reviewId = Database::lastInsertId();

        // Update book average rating and rating count
        $stats = Database::fetch(
            "SELECT AVG(rating) as avg_rating, COUNT(id) as cnt 
             FROM reviews 
             WHERE book_id = ? AND status = 'approved'",
            [$data['book_id']]
        );

        if ($stats) {
            Database::execute(
                "UPDATE books SET rating = ROUND(?, 1), rating_count = ? WHERE id = ?",
                [(float) $stats['avg_rating'], (int) $stats['cnt'], $data['book_id']]
            );
        }

        return $reviewId;
    }

    public static function getAllForAdmin(int $limit = 50, int $offset = 0): array {
        return Database::fetchAll(
            "SELECT r.*, b.title as book_title, b.cover_image as book_cover, u.name as reviewer_name, u.email as reviewer_email 
             FROM reviews r 
             JOIN books b ON r.book_id = b.id 
             JOIN users u ON r.user_id = u.id 
             ORDER BY r.id DESC 
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    public static function updateStatus(int $id, string $status): bool {
        return Database::execute(
            "UPDATE reviews SET status = ? WHERE id = ?",
            [$status, $id]
        );
    }
}
