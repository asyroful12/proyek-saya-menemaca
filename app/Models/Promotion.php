<?php
namespace App\Models;

use App\Config\Database;

class Promotion {
    public static function findByCode(string $code): ?array {
        return Database::fetch(
            "SELECT * FROM promotions 
             WHERE code = ? AND is_active = 1 
             AND (start_date IS NULL OR start_date <= date('now')) 
             AND (end_date IS NULL OR end_date >= date('now'))",
            [strtoupper(trim($code))]
        );
    }

    public static function getAll(): array {
        return Database::fetchAll("SELECT * FROM promotions ORDER BY id DESC");
    }

    public static function calculateDiscount(array $promo, float $subtotal, float $shippingCost): float {
        if ($subtotal < ($promo['min_spend'] ?? 0)) {
            return 0;
        }

        $discount = 0;
        if ($promo['discount_type'] === 'percentage') {
            $discount = ($subtotal * $promo['discount_value']) / 100;
            if (!empty($promo['max_discount']) && $discount > $promo['max_discount']) {
                $discount = $promo['max_discount'];
            }
        } elseif ($promo['discount_type'] === 'fixed') {
            $discount = $promo['discount_value'];
        }

        return min($discount, $subtotal + $shippingCost);
    }

    public static function create(array $data): int {
        Database::execute(
            "INSERT INTO promotions (code, title, description, discount_type, discount_value, min_spend, max_discount, start_date, end_date, is_active) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                strtoupper(trim($data['code'])),
                $data['title'],
                $data['description'] ?? '',
                $data['discount_type'],
                $data['discount_value'],
                $data['min_spend'] ?? 0,
                $data['max_discount'] ?? 0,
                $data['start_date'] ?? null,
                $data['end_date'] ?? null,
                $data['is_active'] ?? 1
            ]
        );
        return Database::lastInsertId();
    }

    public static function toggleActive(int $id): bool {
        return Database::execute(
            "UPDATE promotions SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END WHERE id = ?",
            [$id]
        );
    }
}
