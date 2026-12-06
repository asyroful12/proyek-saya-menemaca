<?php
namespace App\Config;

use PDO;
use PDOException;
use Exception;

class Database {
    private static ?PDO $instance = null;
    private static ?string $driver = null;
    private static string $dbPath = __DIR__ . '/../../database/menemaca.sqlite';
    private static array $env = [];

    /**
     * Membaca konfigurasi dari file .env (jika ada)
     */
    public static function loadEnv(): void {
        if (!empty(self::$env)) {
            return;
        }

        $envFile = __DIR__ . '/../../.env';
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#')) {
                    continue;
                }
                if (str_contains($line, '=')) {
                    [$key, $value] = explode('=', $line, 2);
                    $key = trim($key);
                    $value = trim($value, " \t\n\r\0\x0B\"'");
                    self::$env[$key] = $value;
                    if (!isset($_ENV[$key])) {
                        $_ENV[$key] = $value;
                    }
                }
            }
        }
    }

    /**
     * Mengambil nilai konfigurasi environment
     */
    public static function env(string $key, mixed $default = null): mixed {
        self::loadEnv();
        return self::$env[$key] ?? $_ENV[$key] ?? getenv($key) ?: $default;
    }

    /**
     * Mendapatkan driver database aktif ('sqlite' atau 'mysql')
     */
    public static function getDriver(): string {
        if (self::$driver === null) {
            self::$driver = strtolower((string) self::env('DB_DRIVER', 'sqlite'));
            if (!in_array(self::$driver, ['sqlite', 'mysql'])) {
                self::$driver = 'sqlite';
            }
        }
        return self::$driver;
    }

    /**
     * Mengembalikan nama human-readable dari database engine aktif
     */
    public static function getDriverName(): string {
        $pdo = self::getConnection();
        $driver = self::getDriver();
        if ($driver === 'mysql') {
            $version = $pdo->query('SELECT VERSION()')->fetchColumn();
            return "MySQL / MariaDB ($version)";
        }
        $version = $pdo->query('SELECT sqlite_version()')->fetchColumn();
        return "SQLite 3 ($version)";
    }

    /**
     * Mendapatkan path database SQLite
     */
    public static function getDbPath(): string {
        return self::$dbPath;
    }

    /**
     * Singleton koneksi PDO (Mendukung SQLite & MySQL secara dinamis)
     */
    public static function getConnection(): PDO {
        if (self::$instance === null) {
            self::loadEnv();
            $driver = self::getDriver();

            try {
                if ($driver === 'mysql') {
                    $host = self::env('DB_HOST', '127.0.0.1');
                    $port = self::env('DB_PORT', '3306');
                    $dbname = self::env('DB_DATABASE', 'menemaca');
                    $user = self::env('DB_USERNAME', 'root');
                    $pass = self::env('DB_PASSWORD', '');

                    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
                    $options = [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false,
                        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
                    ];

                    self::$instance = new PDO($dsn, $user, $pass, $options);
                } else {
                    // SQLite Mode (Default & Zero-Config)
                    $dir = dirname(self::$dbPath);
                    if (!is_dir($dir)) {
                        @mkdir($dir, 0777, true);
                    }

                    self::$instance = new PDO('sqlite:' . self::$dbPath);
                    self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

                    // Enable foreign keys dan WAL journal mode di SQLite
                    self::$instance->exec('PRAGMA foreign_keys = ON;');
                    self::$instance->exec('PRAGMA journal_mode = WAL;');
                }
            } catch (PDOException $e) {
                // Jika MySQL gagal terhubung, berikan pesan jelas atau fallback informatif
                if ($driver === 'mysql') {
                    throw new Exception("Koneksi MySQL Gagal: " . $e->getMessage() . ". Pastikan MySQL/Laragon sudah berjalan atau ganti DB_DRIVER=sqlite di file .env");
                }
                throw new Exception("Koneksi Database SQLite Gagal: " . $e->getMessage());
            }
        }
        return self::$instance;
    }

    /**
     * Eksekusi prepared query
     */
    public static function query(string $sql, array $params = []): \PDOStatement {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Mengambil 1 baris hasil
     */
    public static function fetch(string $sql, array $params = []): ?array {
        $stmt = self::query($sql, $params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Mengambil seluruh baris hasil
     */
    public static function fetchAll(string $sql, array $params = []): array {
        $stmt = self::query($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Eksekusi INSERT/UPDATE/DELETE query
     */
    public static function execute(string $sql, array $params = []): bool {
        $stmt = self::getConnection()->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * ID terakhir yang di-insert
     */
    public static function lastInsertId(): int {
        return (int) self::getConnection()->lastInsertId();
    }

    /**
     * Memulai transaksi database
     */
    public static function beginTransaction(): bool {
        return self::getConnection()->beginTransaction();
    }

    /**
     * Commit transaksi database
     */
    public static function commit(): bool {
        return self::getConnection()->commit();
    }

    /**
     * Rollback transaksi database
     */
    public static function rollBack(): bool {
        return self::getConnection()->rollBack();
    }

    /**
     * Statistik seluruh tabel database (Nama tabel, Jumlah baris)
     */
    public static function getTableStats(): array {
        $driver = self::getDriver();
        $stats = [];

        if ($driver === 'mysql') {
            $dbname = self::env('DB_DATABASE', 'menemaca');
            $tables = self::fetchAll(
                "SELECT TABLE_NAME as name, TABLE_ROWS as rows, DATA_LENGTH as data_size 
                 FROM information_schema.TABLES 
                 WHERE TABLE_SCHEMA = ? AND TABLE_TYPE = 'BASE TABLE'
                 ORDER BY TABLE_NAME ASC",
                [$dbname]
            );
            foreach ($tables as $t) {
                $actualCount = self::fetch("SELECT COUNT(*) as cnt FROM `{$t['name']}`")['cnt'] ?? 0;
                $stats[] = [
                    'name' => $t['name'],
                    'count' => (int) $actualCount,
                    'type' => 'TABLE'
                ];
            }
        } else {
            $tables = self::fetchAll(
                "SELECT name, type FROM sqlite_master 
                 WHERE type IN ('table', 'view') AND name NOT LIKE 'sqlite_%' 
                 ORDER BY type ASC, name ASC"
            );
            foreach ($tables as $t) {
                $count = 0;
                if ($t['type'] === 'table') {
                    $res = self::fetch("SELECT COUNT(*) as cnt FROM \"{$t['name']}\"");
                    $count = (int) ($res['cnt'] ?? 0);
                }
                $stats[] = [
                    'name' => $t['name'],
                    'count' => $count,
                    'type' => strtoupper($t['type'])
                ];
            }
        }

        return $stats;
    }

    /**
     * Ringkasan informasi teknis database untuk dashboard Owner
     */
    public static function getDatabaseInfo(): array {
        $driver = self::getDriver();
        $dbPath = self::getDbPath();
        $tableStats = self::getTableStats();
        
        $totalRows = 0;
        $tableCount = 0;
        $viewCount = 0;

        foreach ($tableStats as $stat) {
            if ($stat['type'] === 'TABLE') {
                $tableCount++;
                $totalRows += $stat['count'];
            } elseif ($stat['type'] === 'VIEW') {
                $viewCount++;
            }
        }

        $fileSize = 0;
        $lastModified = '-';
        if ($driver === 'sqlite' && file_exists($dbPath)) {
            $fileSize = filesize($dbPath);
            $lastModified = date('d M Y, H:i:s', filemtime($dbPath));
        }

        return [
            'driver' => $driver,
            'driver_name' => self::getDriverName(),
            'database_name' => $driver === 'sqlite' ? basename($dbPath) : self::env('DB_DATABASE', 'menemaca'),
            'path_or_host' => $driver === 'sqlite' ? $dbPath : self::env('DB_HOST', '127.0.0.1') . ':' . self::env('DB_PORT', '3306'),
            'file_size' => $fileSize,
            'file_size_formatted' => $fileSize > 0 ? round($fileSize / 1024, 2) . ' KB' : '-',
            'last_modified' => $lastModified,
            'tables_count' => $tableCount,
            'views_count' => $viewCount,
            'total_rows' => $totalRows,
            'table_stats' => $tableStats
        ];
    }

    /**
     * Menghasilkan dump SQL kompatibel MySQL/phpMyAdmin dari data database saat ini
     */
    public static function generateMysqlDump(): string {
        $db = self::getConnection();
        $tables = [
            'roles', 'users', 'categories', 'books', 'book_images',
            'carts', 'cart_items', 'wishlists', 'wishlist_items',
            'orders', 'order_items', 'payments', 'shipping_addresses',
            'reviews', 'promotions', 'activity_logs', 'settings'
        ];

        $output = [];
        $output[] = "-- ========================================================";
        $output[] = "-- MENEMACA - Full MySQL / MariaDB Database Dump";
        $output[] = "-- Toko Buku Online 'Temukan Makna di Setiap Halaman'";
        $output[] = "-- Compatible with: phpMyAdmin, Laragon, XAMPP, MySQL 5.7+ / 8.0+";
        $output[] = "-- Generated on: " . date('Y-m-d H:i:s');
        $output[] = "-- ========================================================\n";
        $output[] = "SET FOREIGN_KEY_CHECKS = 0;";
        $output[] = "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';";
        $output[] = "SET AUTOCOMMIT = 0;";
        $output[] = "START TRANSACTION;";
        $output[] = "SET time_zone = '+07:00';\n";
        $output[] = "CREATE DATABASE IF NOT EXISTS `menemaca` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;";
        $output[] = "USE `menemaca`;\n";

        // Read MySQL Schema DDL
        $schemaFile = __DIR__ . '/../../database/schema_mysql.sql';
        if (file_exists($schemaFile)) {
            $output[] = file_get_contents($schemaFile);
            $output[] = "\n-- ========================================================";
            $output[] = "-- DML: SEEDED DATA INSERT STATEMENTS";
            $output[] = "-- ========================================================\n";
        }

        foreach ($tables as $table) {
            $rows = self::fetchAll("SELECT * FROM \"{$table}\" ORDER BY id ASC");
            if (empty($rows)) {
                continue;
            }

            $output[] = "-- Dumping data for table `{$table}`";
            $output[] = "LOCK TABLES `{$table}` WRITE;";
            $output[] = "DELETE FROM `{$table}`;";

            $columns = array_keys($rows[0]);
            $colList = implode(', ', array_map(fn($c) => "`{$c}`", $columns));

            $insertValues = [];
            foreach ($rows as $row) {
                $vals = [];
                foreach ($row as $val) {
                    if ($val === null) {
                        $vals[] = "NULL";
                    } elseif (is_numeric($val) && !is_string($val)) {
                        $vals[] = $val;
                    } else {
                        // Escape string for MySQL
                        $escaped = str_replace(["\\", "'", "\r", "\n"], ["\\\\", "\\'", "\\r", "\\n"], (string) $val);
                        $vals[] = "'{$escaped}'";
                    }
                }
                $insertValues[] = "(" . implode(', ', $vals) . ")";
            }

            // Chunk inserts by 50 rows for phpMyAdmin efficiency
            $chunks = array_chunk($insertValues, 50);
            foreach ($chunks as $chunk) {
                $output[] = "INSERT INTO `{$table}` ({$colList}) VALUES\n" . implode(",\n", $chunk) . ";";
            }

            $output[] = "UNLOCK TABLES;\n";
        }

        $output[] = "SET FOREIGN_KEY_CHECKS = 1;";
        $output[] = "COMMIT;";
        $output[] = "-- Dump completed successfully.";

        return implode("\n", $output);
    }
}
