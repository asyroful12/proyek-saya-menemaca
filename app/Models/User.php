<?php
namespace App\Models;

use App\Config\Database;

class User {
    public static function findByEmail(string $email): ?array {
        return Database::fetch(
            "SELECT u.*, r.name as role_name, r.display_name as role_display 
             FROM users u 
             JOIN roles r ON u.role_id = r.id 
             WHERE u.email = ?", 
            [$email]
        );
    }

    public static function findById(int $id): ?array {
        return Database::fetch(
            "SELECT u.*, r.name as role_name, r.display_name as role_display 
             FROM users u 
             JOIN roles r ON u.role_id = r.id 
             WHERE u.id = ?", 
            [$id]
        );
    }

    public static function create(array $data): int {
        Database::execute(
            "INSERT INTO users (role_id, name, email, phone, password, avatar, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['role_id'],
                $data['name'],
                $data['email'],
                $data['phone'] ?? null,
                $data['password'],
                $data['avatar'] ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&w=200&q=80',
                $data['status'] ?? 'active'
            ]
        );
        return Database::lastInsertId();
    }

    public static function update(int $id, array $data): bool {
        $fields = [];
        $params = [];
        foreach ($data as $key => $val) {
            $fields[] = "$key = ?";
            $params[] = $val;
        }
        $fields[] = "updated_at = CURRENT_TIMESTAMP";
        $params[] = $id;

        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        return Database::execute($sql, $params);
    }

    public static function getAllAdmins(): array {
        return Database::fetchAll(
            "SELECT u.*, r.name as role_name, r.display_name as role_display 
             FROM users u 
             JOIN roles r ON u.role_id = r.id 
             WHERE r.name = 'admin' 
             ORDER BY u.created_at DESC"
        );
    }

    public static function getAllCustomers(int $limit = 50, int $offset = 0): array {
        return Database::fetchAll(
            "SELECT u.*, r.name as role_name, 
                    (SELECT COUNT(*) FROM orders WHERE user_id = u.id) as total_orders,
                    (SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE user_id = u.id AND status = 'Selesai') as total_spend
             FROM users u 
             JOIN roles r ON u.role_id = r.id 
             WHERE r.name = 'customer' 
             ORDER BY u.created_at DESC 
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    public static function countCustomers(): int {
        return (int) (Database::fetch(
            "SELECT COUNT(*) as cnt FROM users u JOIN roles r ON u.role_id = r.id WHERE r.name = 'customer'"
        )['cnt'] ?? 0);
    }

    public static function countAdmins(): int {
        return (int) (Database::fetch(
            "SELECT COUNT(*) as cnt FROM users u JOIN roles r ON u.role_id = r.id WHERE r.name = 'admin'"
        )['cnt'] ?? 0);
    }

    public static function toggleStatus(int $id): bool {
        return Database::execute(
            "UPDATE users SET status = CASE WHEN status = 'active' THEN 'inactive' ELSE 'active' END, updated_at = CURRENT_TIMESTAMP WHERE id = ?",
            [$id]
        );
    }
}
