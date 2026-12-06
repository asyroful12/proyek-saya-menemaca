<?php
namespace App;

use App\Config\Database;

/**
 * Pembatas percobaan berbasis database (jalan di SQLite maupun MySQL).
 */
class Throttle {
    private static bool $ready = false;

    public static function ensureTable(): void {
        if (self::$ready) return;
        $mysql = Database::getDriver() === 'mysql';
        $sql = $mysql
            ? "CREATE TABLE IF NOT EXISTS login_attempts (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    scope VARCHAR(20) NOT NULL,
                    identifier VARCHAR(190) NOT NULL,
                    ip_address VARCHAR(45) NULL,
                    created_ts INT NOT NULL,
                    INDEX idx_attempts_lookup (scope, identifier, created_ts)
               ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            : "CREATE TABLE IF NOT EXISTS login_attempts (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    scope VARCHAR(20) NOT NULL,
                    identifier VARCHAR(190) NOT NULL,
                    ip_address VARCHAR(45),
                    created_ts INTEGER NOT NULL
               )";
        Database::execute($sql);
        if (!$mysql) {
            Database::execute("CREATE INDEX IF NOT EXISTS idx_attempts_lookup ON login_attempts(scope, identifier, created_ts)");
        }
        self::$ready = true;
    }

    /** Catat satu kegagalan/percobaan */
    public static function hit(string $scope, string $identifier): void {
        self::ensureTable();
        Database::execute(
            "INSERT INTO login_attempts (scope, identifier, ip_address, created_ts) VALUES (?, ?, ?, ?)",
            [$scope, substr($identifier, 0, 190), Security::clientIp(), time()]
        );
        if (random_int(1, 40) === 1) { // bersih-bersih berkala
            Database::execute("DELETE FROM login_attempts WHERE created_ts < ?", [time() - 86400]);
        }
    }

    /** Detik tersisa sampai boleh mencoba lagi (0 = tidak diblokir) */
    public static function blockedFor(string $scope, string $identifier, int $max, int $window): int {
        self::ensureTable();
        $rows = Database::fetchAll(
            "SELECT created_ts FROM login_attempts WHERE scope = ? AND identifier = ? AND created_ts > ?
             ORDER BY created_ts DESC LIMIT " . (int) $max,
            [$scope, substr($identifier, 0, 190), time() - $window]
        );
        if (count($rows) < $max) return 0;
        $oldestCounted = (int) end($rows)['created_ts'];
        return max(0, $oldestCounted + $window - time());
    }

    public static function count(string $scope, string $identifier, int $window): int {
        self::ensureTable();
        $r = Database::fetch(
            "SELECT COUNT(*) AS c FROM login_attempts WHERE scope = ? AND identifier = ? AND created_ts > ?",
            [$scope, substr($identifier, 0, 190), time() - $window]
        );
        return (int) ($r['c'] ?? 0);
    }

    public static function clear(string $scope, string $identifier): void {
        self::ensureTable();
        Database::execute("DELETE FROM login_attempts WHERE scope = ? AND identifier = ?", [$scope, substr($identifier, 0, 190)]);
    }
}
