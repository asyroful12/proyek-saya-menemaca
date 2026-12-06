<?php
/**
 * MENEMACA - Migrasi Sistem Pembayaran Scan QRIS Toko & Verifikasi Admin
 * Aman dijalankan ulang (Idempotent) tanpa menghapus data yang ada.
 * Mendukung SQLite (database/menemaca.sqlite) maupun MySQL (database/schema_mysql.sql).
 */

require_once __DIR__ . '/../../app/Config/App.php';
require_once __DIR__ . '/../../app/Config/Database.php';

use App\Config\Database;

echo "=== Menjalankan Migrasi QRIS & Verifikasi Pembayaran MENEMACA ===\n";
$driver = Database::getDriver();
echo "Database aktif: " . Database::getDriverName() . "\n\n";

function qrisColumnExists(string $table, string $column, string $driver): bool {
    if ($driver === 'mysql') {
        $res = Database::fetch(
            "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?",
            [$table, $column]
        );
        return !empty($res);
    }
    $cols = Database::fetchAll("PRAGMA table_info({$table})");
    foreach ($cols as $col) {
        if (strtolower($col['name']) === strtolower($column)) {
            return true;
        }
    }
    return false;
}

// 1. Tambah kolom pada tabel `payments`
$paymentCols = [
    'sender_name'      => $driver === 'mysql' ? 'VARCHAR(150) NULL AFTER proof_image' : 'VARCHAR(150)',
    'rejection_reason' => $driver === 'mysql' ? 'TEXT NULL AFTER sender_name' : 'TEXT',
    'updated_at'       => $driver === 'mysql' ? 'DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP' : 'DATETIME NULL',
];

echo "[1/4] Memeriksa tabel `payments`...\n";
foreach ($paymentCols as $col => $def) {
    if (!qrisColumnExists('payments', $col, $driver)) {
        Database::execute("ALTER TABLE payments ADD COLUMN {$col} {$def}");
        echo "  ✓ Menambahkan kolom `payments`.`{$col}`\n";
    } else {
        echo "  - Kolom `payments`.`{$col}` sudah ada.\n";
    }
}

// 2. Tambah kolom `stock_deducted` pada tabel `orders`
// Pesanan lama otomatis bernilai 1 agar tidak terjadi pemotongan stok ganda / restore keliru
echo "\n[2/4] Memeriksa tabel `orders`...\n";
if (!qrisColumnExists('orders', 'stock_deducted', $driver)) {
    $colDef = $driver === 'mysql'
        ? 'TINYINT(1) NOT NULL DEFAULT 1 AFTER cancellation_reason'
        : 'INTEGER NOT NULL DEFAULT 1';
    Database::execute("ALTER TABLE orders ADD COLUMN stock_deducted {$colDef}");
    echo "  ✓ Menambahkan kolom `orders`.`stock_deducted` (default 1 untuk pesanan lama)\n";
} else {
    echo "  - Kolom `orders`.`stock_deducted` sudah ada.\n";
}

// 3. Pastikan pengaturan `store_qris_image` dan `qris_merchant_name` ada di tabel `settings`
echo "\n[3/4] Memeriksa pengaturan QRIS di tabel `settings`...\n";
$defaultSettings = [
    'store_qris_image'   => '/images/qris-menemaca.png',
    'qris_merchant_name' => 'PT Menemaca Literasi Nusantara',
    'qris_enabled'       => '1',
    'cod_enabled'        => '1',
];

foreach ($defaultSettings as $key => $val) {
    $exists = Database::fetch("SELECT id FROM settings WHERE setting_key = ?", [$key]);
    if (!$exists) {
        Database::execute("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)", [$key, $val]);
        echo "  ✓ Menambahkan setting `{$key}`\n";
    } else {
        echo "  - Setting `{$key}` sudah ada.\n";
    }
}

// 4. Pastikan folder penyimpanan gambar QRIS & bukti pembayaran tersedia serta aman
echo "\n[4/4] Memeriksa folder upload...\n";
$qrisUploadDir = __DIR__ . '/../../public/images/qris';
$proofUploadDir = __DIR__ . '/../../storage/uploads/proofs';

if (!is_dir($qrisUploadDir)) {
    @mkdir($qrisUploadDir, 0755, true);
    echo "  ✓ Membuat folder public/images/qris\n";
}
if (!is_dir($proofUploadDir)) {
    @mkdir($proofUploadDir, 0755, true);
    echo "  ✓ Membuat folder storage/uploads/proofs\n";
}

$htaccess = "<FilesMatch \"\\.(php|phtml|php3|php4|php5|php7|phps|cgi|pl|py|sh|asp|aspx)\$\">\n    Deny from all\n</FilesMatch>\nOptions -ExecCGI\n";
file_put_contents($proofUploadDir . '/.htaccess', $htaccess);
file_put_contents($qrisUploadDir . '/.htaccess', $htaccess);

echo "\n=== Migrasi QRIS & Verifikasi Pembayaran Selesai! ===\n";

