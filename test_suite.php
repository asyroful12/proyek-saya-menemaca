<?php
/**
 * MENEMACA Full Test Suite & Verification Script
 */

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

require_once __DIR__ . '/app/Config/App.php';
require_once __DIR__ . '/app/Config/Database.php';

use App\Config\Database;
use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Review;
use App\Models\Promotion;
use App\Models\Setting;

echo "========================================================\n";
echo "   MENEMACA - AUTOMATED VERIFICATION & TEST SUITE       \n";
echo "========================================================\n\n";

$passed = 0;
$failed = 0;

function assertTest(string $name, bool $condition, string $details = ''): void {
    global $passed, $failed;
    if ($condition) {
        echo " [PASS] $name\n";
        if ($details) echo "        ↳ $details\n";
        $passed++;
    } else {
        echo " [FAIL] $name\n";
        if ($details) echo "        ↳ Error: $details\n";
        $failed++;
    }
}

// ---------------------------------------------------------
// TEST 1: Database Tables & Schema (16 Tables)
// ---------------------------------------------------------
echo "--- 1. DATABASE SCHEMA CHECK (16+ Tables) ---\n";
$tables = Database::fetchAll("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
$tableNames = array_column($tables, 'name');

$expectedTables = [
    'roles', 'users', 'categories', 'books', 'book_images',
    'carts', 'cart_items', 'wishlists', 'wishlist_items',
    'orders', 'order_items', 'payments', 'shipping_addresses',
    'reviews', 'promotions', 'activity_logs', 'settings'
];

foreach ($expectedTables as $expected) {
    assertTest("Table exists: '$expected'", in_array($expected, $tableNames));
}

// ---------------------------------------------------------
// TEST 2: Multi-Role Accounts & Password Verification
// ---------------------------------------------------------
echo "\n--- 2. MULTI-ROLE & AUTHENTICATION CHECK ---\n";
$owner = User::findByEmail('owner@menemaca.com');
assertTest("Owner account exists", !empty($owner) && $owner['role_name'] === 'owner');
assertTest("Owner password verification ('owner123')", password_verify('owner123', $owner['password'] ?? ''));

$admin = User::findByEmail('admin@menemaca.com');
assertTest("Admin account exists", !empty($admin) && $admin['role_name'] === 'admin');
assertTest("Admin password verification ('admin123')", password_verify('admin123', $admin['password'] ?? ''));

$customer = User::findByEmail('budi@gmail.com');
assertTest("Customer account exists", !empty($customer) && $customer['role_name'] === 'customer');
assertTest("Customer password verification ('budi123')", password_verify('budi123', $customer['password'] ?? ''));

// ---------------------------------------------------------
// TEST 3: 11 Categories (As required by prompt)
// ---------------------------------------------------------
echo "\n--- 3. 11 CATEGORIES REQUIREMENT CHECK ---\n";
$categories = Category::getAllActive();
$catSlugs = array_column($categories, 'slug');

$requiredCategories = [
    'filsafat', 'psikologi', 'novel', 'agama', 'sejarah',
    'pendidikan', 'self-development', 'bisnis', 'teknologi',
    'sastra', 'sains'
];

assertTest("Total categories count >= 11", count($categories) >= 11, "Found " . count($categories));
foreach ($requiredCategories as $rc) {
    assertTest("Category slug exists: '$rc'", in_array($rc, $catSlugs));
}

// ---------------------------------------------------------
// TEST 4: 5 Product Sections Data
// ---------------------------------------------------------
echo "\n--- 4. PRODUCT SECTIONS & GRAMEDIA SPECS ---\n";
$bestsellers = Book::getBestsellers(8);
assertTest("Section 1: Produk Terlaris", count($bestsellers) > 0, "Count: " . count($bestsellers));

$newArrivals = Book::getNewArrivals(8);
assertTest("Section 2: Buku Terbaru", count($newArrivals) > 0, "Count: " . count($newArrivals));

$recommendations = Book::getRecommendations(8);
assertTest("Section 3: Rekomendasi MENEMACA", count($recommendations) > 0, "Count: " . count($recommendations));

$featured = Book::getFeatured(8);
assertTest("Section 4: Buku Pilihan", count($featured) > 0, "Count: " . count($featured));

$specialPromos = Book::getSpecialPromotions(8);
assertTest("Section 5: Promo Spesial", count($specialPromos) > 0, "Count: " . count($specialPromos));

// Check Gramedia Book Detail Specs
$filosofi = Book::findBySlug('filosofi-teras');
assertTest("Book detail found: 'filosofi-teras'", !empty($filosofi));
assertTest("Book has ISBN", !empty($filosofi['isbn']), $filosofi['isbn'] ?? '');
assertTest("Book has Publisher", !empty($filosofi['publisher']), $filosofi['publisher'] ?? '');
assertTest("Book has Publication Year", !empty($filosofi['publication_year']), (string)($filosofi['publication_year'] ?? ''));
assertTest("Book has Pages count", !empty($filosofi['pages']), (string)($filosofi['pages'] ?? ''));
assertTest("Book has Format ('Soft Cover')", ($filosofi['format'] ?? '') === 'Soft Cover');
assertTest("Book has Discount Price", $filosofi['price'] < $filosofi['normal_price'], "Normal: " . $filosofi['normal_price'] . ", Price: " . $filosofi['price']);

// ---------------------------------------------------------
// TEST 5: Cart, Stock & Database Transaction Order Creation
// ---------------------------------------------------------
echo "\n--- 5. CART & ORDER TRANSACTION CREATION ---\n";
$testCartId = Cart::getOrCreateCartId($customer['id']);
Cart::clear($testCartId);
assertTest("Cart initialized and cleared", Cart::countItems($testCartId) === 0);

Cart::addItem($testCartId, $filosofi['id'], 2);
assertTest("Add 2 books to cart", Cart::countItems($testCartId) === 2);

$cartSummary = Cart::getSummary($testCartId);
assertTest("Cart subtotal matches (2 * price)", $cartSummary['subtotal'] == ($filosofi['price'] * 2));

// Test Order Creation with Transaction
$stockBefore = (int)Database::fetch("SELECT stock FROM books WHERE id = ?", [$filosofi['id']])['stock'];

$orderNumber = Order::createOrder(
    [
        'user_id' => $customer['id'],
        'subtotal' => $cartSummary['subtotal'],
        'shipping_cost' => 15000,
        'discount_amount' => 0,
        'total_amount' => $cartSummary['subtotal'] + 15000,
        'shipping_courier' => 'JNE Regular',
        'recipient_name' => 'Budi Santoso',
        'recipient_phone' => '081234567890',
        'shipping_address' => 'Jl. Test No. 123',
        'shipping_city' => 'Jakarta Selatan',
        'shipping_district' => 'Kebayoran',
        'shipping_postal_code' => '12140',
        'notes' => 'Testing automated transaction'
    ],
    [
        ['book_id' => $filosofi['id'], 'price' => $filosofi['price'], 'quantity' => 1]
    ],
    [
        'payment_method' => 'Bank Transfer',
        'payment_channel' => 'BCA',
        'account_number' => '8040-1234-5678'
    ]
);

assertTest("Order created with transaction", !empty($orderNumber) && str_starts_with($orderNumber, 'MNM-'), "Invoice: $orderNumber");

$stockAfter = (int)Database::fetch("SELECT stock FROM books WHERE id = ?", [$filosofi['id']])['stock'];
assertTest("Stock decremented by 1 after order", $stockAfter === ($stockBefore - 1), "Before: $stockBefore, After: $stockAfter");

// ---------------------------------------------------------
// TEST 6: 7-Stage Order Status Transitions
// ---------------------------------------------------------
echo "\n--- 6. ORDER TRACKING (7 STATUSES) ---\n";
$createdOrder = Order::findByOrderNumber($orderNumber);
assertTest("Initial status: 'Menunggu Pembayaran'", $createdOrder['status'] === Order::STATUS_AWAITING_PAYMENT);

Order::updateStatus($createdOrder['id'], Order::STATUS_PAYMENT_CONFIRMED);
assertTest("Status updated: 'Pembayaran Dikonfirmasi'", Order::findById($createdOrder['id'])['status'] === Order::STATUS_PAYMENT_CONFIRMED);

Order::updateStatus($createdOrder['id'], Order::STATUS_PROCESSING);
assertTest("Status updated: 'Diproses'", Order::findById($createdOrder['id'])['status'] === Order::STATUS_PROCESSING);

Order::updateStatus($createdOrder['id'], Order::STATUS_PACKED);
assertTest("Status updated: 'Dikemas'", Order::findById($createdOrder['id'])['status'] === Order::STATUS_PACKED);

Order::updateStatus($createdOrder['id'], Order::STATUS_SHIPPED, 'JNE9911882233');
$shippedOrder = Order::findById($createdOrder['id']);
assertTest("Status updated: 'Dikirim' with Tracking Number", $shippedOrder['status'] === Order::STATUS_SHIPPED && $shippedOrder['tracking_number'] === 'JNE9911882233');

Order::updateStatus($createdOrder['id'], Order::STATUS_COMPLETED);
assertTest("Status updated: 'Selesai'", Order::findById($createdOrder['id'])['status'] === Order::STATUS_COMPLETED);

// ---------------------------------------------------------
// TEST 7: Customer Review Creation After Completion
// ---------------------------------------------------------
echo "\n--- 7. VERIFIED BUYER REVIEW CREATION ---\n";
$reviewId = Review::create([
    'order_id' => $createdOrder['id'],
    'book_id' => $filosofi['id'],
    'user_id' => $customer['id'],
    'rating' => 5,
    'comment' => 'Buku sangat luar biasa! Sangat membantu meredakan overthinking. Packing rapi dan cepat sampai!'
]);
assertTest("Customer review created for completed order", $reviewId > 0);

// ---------------------------------------------------------
// TEST 8: Promotions & Coupon Calculation
// ---------------------------------------------------------
echo "\n--- 8. PROMOTIONS & VOUCHERS ---\n";
$promo = Promotion::findByCode('MENEMACAHEMAT');
assertTest("Promo 'MENEMACAHEMAT' exists", !empty($promo));
$discount = Promotion::calculateDiscount($promo, 100000, 15000);
assertTest("Discount calculated accurately (20% of 100.000 = 20.000)", $discount == 20000, "Calculated: " . rupiah($discount));

// ---------------------------------------------------------
// TEST 9: Owner & Admin Statistics
// ---------------------------------------------------------
echo "\n--- 9. EXECUTIVE STATISTICS ---\n";
$stats = Order::getStatistics();
assertTest("Total revenue tracked", $stats['total_revenue'] > 0, rupiah($stats['total_revenue']));
assertTest("Completed orders counted", $stats['completed_orders'] > 0, (string)$stats['completed_orders']);
assertTest("Top books populated", count($stats['top_books']) > 0, "Top books count: " . count($stats['top_books']));

// ---------------------------------------------------------
// TEST 10: Store Settings Configuration
// ---------------------------------------------------------
echo "\n--- 10. WEBSITE SETTINGS ---\n";
$title = Setting::get('site_title');
$tagline = Setting::get('site_tagline');
assertTest("Site Title is 'MENEMACA'", $title === 'MENEMACA', $title);
assertTest("Tagline is 'Temukan Makna di Setiap Halaman'", $tagline === 'Temukan Makna di Setiap Halaman', $tagline);

// ---------------------------------------------------------
// TEST 11: Database Views & Triggers Check
// ---------------------------------------------------------
echo "\n--- 11. DATABASE VIEWS & TRIGGERS ---\n";
$viewSummary = Database::fetch("SELECT * FROM v_sales_summary");
assertTest("View 'v_sales_summary' queryable", $viewSummary !== null && isset($viewSummary['total_orders']));

$viewCatalog = Database::fetchAll("SELECT * FROM v_book_catalog LIMIT 5");
assertTest("View 'v_book_catalog' queryable with category joins", count($viewCatalog) === 5 && !empty($viewCatalog[0]['category_name']));

$viewPopular = Database::fetchAll("SELECT * FROM v_popular_books LIMIT 5");
assertTest("View 'v_popular_books' queryable with sales accumulation", count($viewPopular) > 0);

$viewOrders = Database::fetchAll("SELECT * FROM v_order_details LIMIT 5");
assertTest("View 'v_order_details' queryable with customer details", count($viewOrders) > 0 && !empty($viewOrders[0]['customer_name']));

// ---------------------------------------------------------
// TEST 12: Dual Database & MySQL Export Capability
// ---------------------------------------------------------
echo "\n--- 12. DUAL DATABASE DRIVER & MYSQL DUMP ---\n";
$dbInfo = Database::getDatabaseInfo();
assertTest("Database info reporting working", $dbInfo['tables_count'] === 17 && $dbInfo['views_count'] === 4);
assertTest("Database driver active is valid", in_array($dbInfo['driver'], ['sqlite', 'mysql']), $dbInfo['driver_name']);

$mysqlDump = Database::generateMysqlDump();
assertTest("MySQL dump generation produces valid SQL", str_contains($mysqlDump, 'CREATE DATABASE IF NOT EXISTS `menemaca`') && str_contains($mysqlDump, 'INSERT INTO `books`'));
assertTest("MySQL dump file exists on disk", file_exists(__DIR__ . '/database/menemaca_mysql_dump.sql') && filesize(__DIR__ . '/database/menemaca_mysql_dump.sql') > 20000);

echo "\n========================================================\n";
echo "   TEST SUMMARY: $passed PASSED, $failed FAILED\n";
echo "========================================================\n";

if ($failed === 0) {
    echo "🎉 ALL TESTS PASSED! SISTEM TOKO BUKU MENEMACA SEMPURNA!\n\n";
} else {
    echo "⚠️ Ada tes yang gagal. Periksa log di atas.\n\n";
    exit(1);
}
