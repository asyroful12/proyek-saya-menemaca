<?php
namespace App\Models;

use App\Config\Database;

class Cart {
    public static function getOrCreateCartId(?int $userId, ?string $sessionId = null): int {
        if ($userId) {
            $cart = Database::fetch("SELECT id FROM carts WHERE user_id = ?", [$userId]);
            if ($cart) {
                return (int) $cart['id'];
            }
            Database::execute("INSERT INTO carts (user_id) VALUES (?)", [$userId]);
            return Database::lastInsertId();
        } else {
            if (!$sessionId) {
                $sessionId = session_id();
            }
            $cart = Database::fetch("SELECT id FROM carts WHERE session_id = ? AND user_id IS NULL", [$sessionId]);
            if ($cart) {
                return (int) $cart['id'];
            }
            Database::execute("INSERT INTO carts (session_id) VALUES (?)", [$sessionId]);
            return Database::lastInsertId();
        }
    }

    public static function addItem(int $cartId, int $bookId, int $qty = 1): bool {
        // Check stock
        $book = Database::fetch("SELECT stock FROM books WHERE id = ?", [$bookId]);
        if (!$book || $book['stock'] < 1) {
            return false;
        }

        $existing = Database::fetch(
            "SELECT id, quantity FROM cart_items WHERE cart_id = ? AND book_id = ?",
            [$cartId, $bookId]
        );

        if ($existing) {
            $newQty = min($book['stock'], $existing['quantity'] + $qty);
            return Database::execute(
                "UPDATE cart_items SET quantity = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
                [$newQty, $existing['id']]
            );
        } else {
            $addQty = min($book['stock'], $qty);
            return Database::execute(
                "INSERT INTO cart_items (cart_id, book_id, quantity) VALUES (?, ?, ?)",
                [$cartId, $bookId, $addQty]
            );
        }
    }

    public static function updateQty(int $cartId, int $bookId, int $qty): bool {
        if ($qty <= 0) {
            return self::removeItem($cartId, $bookId);
        }

        $book = Database::fetch("SELECT stock FROM books WHERE id = ?", [$bookId]);
        if (!$book) {
            return false;
        }

        $finalQty = min($book['stock'], $qty);
        return Database::execute(
            "UPDATE cart_items SET quantity = ?, updated_at = CURRENT_TIMESTAMP WHERE cart_id = ? AND book_id = ?",
            [$finalQty, $cartId, $bookId]
        );
    }

    public static function removeItem(int $cartId, int $bookId): bool {
        return Database::execute(
            "DELETE FROM cart_items WHERE cart_id = ? AND book_id = ?",
            [$cartId, $bookId]
        );
    }

    public static function clear(int $cartId): bool {
        return Database::execute("DELETE FROM cart_items WHERE cart_id = ?", [$cartId]);
    }

    public static function getItems(int $cartId): array {
        return Database::fetchAll(
            "SELECT ci.id as cart_item_id, ci.quantity, b.*, c.name as category_name, 
                    (ci.quantity * b.price) as item_subtotal,
                    (ci.quantity * b.weight_gram) as item_total_weight
             FROM cart_items ci 
             JOIN books b ON ci.book_id = b.id 
             JOIN categories c ON b.category_id = c.id 
             WHERE ci.cart_id = ? 
             ORDER BY ci.id DESC",
            [$cartId]
        );
    }

    public static function getSummary(int $cartId): array {
        $items = self::getItems($cartId);
        $totalItems = 0;
        $subtotal = 0;
        $totalWeight = 0;

        foreach ($items as $item) {
            $totalItems += (int) $item['quantity'];
            $subtotal += (float) $item['item_subtotal'];
            $totalWeight += (int) $item['item_total_weight'];
        }

        return [
            'items' => $items,
            'total_items' => $totalItems,
            'subtotal' => $subtotal,
            'total_weight' => $totalWeight
        ];
    }

    public static function countItems(int $cartId): int {
        return (int) (Database::fetch(
            "SELECT COALESCE(SUM(quantity), 0) as cnt FROM cart_items WHERE cart_id = ?",
            [$cartId]
        )['cnt'] ?? 0);
    }
}
