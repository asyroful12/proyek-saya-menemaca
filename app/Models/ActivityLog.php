<?php
namespace App\Models;

use App\Config\Database;

class ActivityLog {
    public static function log(?int $userId, string $action, string $description): void {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', 0, 255);

        Database::execute(
            "INSERT INTO activity_logs (user_id, action, description, ip_address, user_agent) 
             VALUES (?, ?, ?, ?, ?)",
            [$userId, $action, $description, $ip, $ua]
        );
    }

    public static function getRecent(int $limit = 20): array {
        return Database::fetchAll(
            "SELECT al.*, u.name as user_name, u.email as user_email, r.name as role_name 
             FROM activity_logs al 
             LEFT JOIN users u ON al.user_id = u.id 
             LEFT JOIN roles r ON u.role_id = r.id 
             ORDER BY al.id DESC 
             LIMIT ?",
            [$limit]
        );
    }
}
