<?php
session_start();

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) require_once $file;
});

require_once __DIR__ . '/app/Config/App.php';
require_once __DIR__ . '/app/Config/Database.php';

use App\Controllers\OwnerController;
use App\Controllers\AdminController;
use App\Models\User;

echo "--- TESTING OWNER DASHBOARD ---\n";
$owner = User::findByEmail('owner@menemaca.com');
$_SESSION['user'] = $owner;

ob_start();
$ownerCtrl = new OwnerController();
$ownerCtrl->dashboard();
$ownerOutput = ob_get_clean();

echo "Owner Dashboard Rendered: " . strlen($ownerOutput) . " bytes\n";
echo "Contains 'Total Pendapatan': " . (strpos($ownerOutput, 'Total Pendapatan') !== false ? 'YES' : 'NO') . "\n";
echo "Contains 'Total Transaksi': " . (strpos($ownerOutput, 'Total Transaksi') !== false ? 'YES' : 'NO') . "\n";
echo "Contains 'Grafik Penjualan': " . (strpos($ownerOutput, 'Grafik Penjualan') !== false ? 'YES' : 'NO') . "\n";
echo "Contains 'Manajemen Admin': " . (strpos($ownerOutput, 'Manajemen Admin') !== false ? 'YES' : 'NO') . "\n";

echo "\n--- TESTING ADMIN DASHBOARD ---\n";
$admin = User::findByEmail('admin@menemaca.com');
$_SESSION['user'] = $admin;

ob_start();
$adminCtrl = new AdminController();
$adminCtrl->dashboard();
$adminOutput = ob_get_clean();

echo "Admin Dashboard Rendered: " . strlen($adminOutput) . " bytes\n";
echo "Contains 'Produk Tersedia': " . (strpos($adminOutput, 'Produk Tersedia') !== false ? 'YES' : 'NO') . "\n";
echo "Contains 'Stok Menipis': " . (strpos($adminOutput, 'Stok Menipis') !== false ? 'YES' : 'NO') . "\n";
echo "Contains 'Pesanan Baru': " . (strpos($adminOutput, 'Pesanan Baru') !== false ? 'YES' : 'NO') . "\n";
echo "Contains 'Data Buku': " . (strpos($adminOutput, 'Data Buku') !== false ? 'YES' : 'NO') . "\n";
