<?php
/**
 * MENEMACA - Database Migration Runner
 * Fitur: Alur Pembayaran (Midtrans Snap & Transfer Manual) + E-Book Support
 * Kompatibel dengan SQLite 3 dan MySQL / MariaDB
 */

require_once __DIR__ . '/../../app/Config/App.php';
require_once __DIR__ . '/../../app/Config/Database.php';

use App\Config\Database;

echo "=== Menjalankan Migrasi Alur Pembayaran MENEMACA ===\n";

$driver = Database::getDriver();
echo "Engine Database Aktif: " . Database::getDriverName() . "\n\n";

/**
 * Cek apakah sebuah kolom ada di suatu tabel
 */
function columnExists(string $table, string $column, string $driver): bool {
    if ($driver === 'mysql') {
        $result = Database::fetch(
            "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?",
            [$table, $column]
        );
        return !empty($result);
    } else {
        $columns = Database::fetchAll("PRAGMA table_info({$table})");
        foreach ($columns as $col) {
            if (strtolower($col['name']) === strtolower($column)) {
                return true;
            }
        }
        return false;
    }
}

// 1. Kolom baru untuk tabel PAYMENTS
$paymentColumns = [
    'order_id_gateway'     => $driver === 'mysql' ? 'VARCHAR(100) NULL AFTER order_id' : 'VARCHAR(100)',
    'snap_token'           => $driver === 'mysql' ? 'VARCHAR(255) NULL' : 'VARCHAR(255)',
    'snap_redirect_url'    => $driver === 'mysql' ? 'TEXT NULL' : 'TEXT',
    'expired_at'           => $driver === 'mysql' ? 'DATETIME NULL' : 'DATETIME',
    'notification_payload' => $driver === 'mysql' ? 'LONGTEXT NULL' : 'TEXT',
    'rejection_reason'     => $driver === 'mysql' ? 'TEXT NULL' : 'TEXT',
    'updated_at'           => $driver === 'mysql' ? 'DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' : 'DATETIME NULL',
];

echo "[1/3] Memeriksa kolom tabel `payments`...\n";
foreach ($paymentColumns as $col => $type) {
    if (!columnExists('payments', $col, $driver)) {
        Database::execute("ALTER TABLE payments ADD COLUMN {$col} {$type}");
        echo "  ✓ Menambahkan kolom `payments`.`{$col}`\n";
    } else {
        echo "  - Kolom `payments`.`{$col}` sudah ada (dilewati).\n";
    }
}

// 2. Kolom baru untuk tabel BOOKS (E-Book File)
$bookColumns = [
    'ebook_file' => $driver === 'mysql' ? 'VARCHAR(255) NULL AFTER cover_image' : 'VARCHAR(255)',
];

echo "\n[2/3] Memeriksa kolom tabel `books`...\n";
foreach ($bookColumns as $col => $type) {
    if (!columnExists('books', $col, $driver)) {
        Database::execute("ALTER TABLE books ADD COLUMN {$col} {$type}");
        echo "  ✓ Menambahkan kolom `books`.`{$col}`\n";
    } else {
        echo "  - Kolom `books`.`{$col}` sudah ada (dilewati).\n";
    }
}

// 3. Tambahkan Indeks Tambahan
echo "\n[3/3] Membuat indeks tambahan...\n";
try {
    Database::execute("CREATE INDEX IF NOT EXISTS idx_payments_gateway ON payments(order_id_gateway)");
    Database::execute("CREATE INDEX IF NOT EXISTS idx_payments_status ON payments(payment_status)");
    echo "  ✓ Indeks pembayaran berhasil dipastikan.\n";
} catch (\Throwable $e) {
    echo "  - Indeks sudah ada atau tidak perlu dibuat ulang: " . $e->getMessage() . "\n";
}

// 4. Pastikan folder penyimpanan e-book dan bukti transfer ada
$storageEbooks = __DIR__ . '/../../storage/ebooks';
$storageProofs = __DIR__ . '/../../storage/uploads/proofs';

if (!is_dir($storageEbooks)) {
    @mkdir($storageEbooks, 0755, true);
    echo "\n✓ Folder storage e-book dibuat: storage/ebooks\n";
}
if (!is_dir($storageProofs)) {
    @mkdir($storageProofs, 0755, true);
    echo "✓ Folder upload bukti transfer dibuat: storage/uploads/proofs\n";
}

// Tambahkan .htaccess di storage/uploads/proofs untuk mencegah eksekusi PHP langsung demi keamanan
$htaccessSecurity = "<FilesMatch \"\\.(php|phtml|php3|php4|php5|php7|phps|cgi|pl|py|sh|asp|aspx)\$\">\n    Deny from all\n</FilesMatch>\nOptions -ExecCGI\n";
file_put_contents($storageProofs . '/.htaccess', $htaccessSecurity);

echo "\n=== Migrasi Database Selesai dengan Sukses! ===\n";
