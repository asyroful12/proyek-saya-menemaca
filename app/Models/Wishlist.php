<?php
namespace App\Models;

use App\Config\Database;

class Wishlist {
    public static function getOrCreateWishlistId(int $userId): int {
        $wl = Database::fetch("SELECT id FROM wishlists WHERE user_id = ?", [$userId]);
        if ($wl) {
            return (int) $wl['id'];
        }
        Database::execute("INSERT INTO wishlists (user_id) VALUES (?)", [$userId]);
        return Database::lastInsertId();
    }

    public static function toggle(int $userId, int $bookId): bool {
        $wlId = self::getOrCreateWishlistId($userId);
        $exists = Database::fetch(
            "SELECT id FROM wishlist_items WHERE wishlist_id = ? AND book_id = ?",
            [$wlId, $bookId]
        );

        if ($exists) {
            Database::execute("DELETE FROM wishlist_items WHERE id = ?", [$exists['id']]);
            return false; // Removed
        } else {
            Database::execute(
                "INSERT INTO wishlist_items (wishlist_id, book_id) VALUES (?, ?)",
                [$wlId, $bookId]
            );
            return true; // Added
        }
    }

    public static function isWishlisted(int $userId, int $bookId): bool {
        $wl = Database::fetch("SELECT id FROM wishlists WHERE user_id = ?", [$userId]);
        if (!$wl) return false;
        $item = Database::fetch(
            "SELECT id FROM wishlist_items WHERE wishlist_id = ? AND book_id = ?",
            [$wl['id'], $bookId]
        );
        return !empty($item);
    }

    public static function getItems(int $userId): array {
        $wl = Database::fetch("SELECT id FROM wishlists WHERE user_id = ?", [$userId]);
        if (!$wl) return [];
        return Database::fetchAll(
            "SELECT wi.id as wishlist_item_id, wi.created_at as added_at, b.*, c.name as category_name, c.slug as category_slug 
             FROM wishlist_items wi 
             JOIN books b ON wi.book_id = b.id 
             JOIN categories c ON b.category_id = c.id 
             WHERE wi.wishlist_id = ? 
             ORDER BY wi.id DESC",
            [$wl['id']]
        );
    }

    public static function countItems(int $userId): int {
        $wl = Database::fetch("SELECT id FROM wishlists WHERE user_id = ?", [$userId]);
        if (!$wl) return 0;
        return (int) (Database::fetch(
            "SELECT COUNT(*) as cnt FROM wishlist_items WHERE wishlist_id = ?",
            [$wl['id']]
        )['cnt'] ?? 0);
    }
}
