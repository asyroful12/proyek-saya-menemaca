<?php
/**
 * MENEMACA - Seeder tambahan: +50 buku untuk setiap genre (11 genre = 550 buku)
 * Data: database/data/books_extra.json  |  Sampul: public/images/books/*.svg
 *
 * Aman dijalankan berulang (idempotent: dilewati bila slug sudah ada).
 * Pakai:  php database/seed_books_extra.php
 * (juga dipanggil otomatis oleh database/seeder.php)
 */
use App\Config\Database;

if (!class_exists(Database::class)) {
    spl_autoload_register(function ($class) {
        if (strncmp('App\\', $class, 4) !== 0) return;
        $f = __DIR__ . '/../app/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (file_exists($f)) require_once $f;
    });
    require_once __DIR__ . '/../app/Config/App.php';
    require_once __DIR__ . '/../app/Config/Database.php';
}

$file = __DIR__ . '/data/books_extra.json';
$books = is_file($file) ? json_decode(file_get_contents($file), true) : null;
if (!is_array($books)) {
    echo "✗ books_extra.json tidak ditemukan / tidak valid.\n";
    return;
}

$catMap = [];
foreach (Database::fetchAll("SELECT id, slug FROM categories") as $row) {
    $catMap[$row['slug']] = (int) $row['id'];
}

$added = 0; $skipped = 0;
Database::beginTransaction();
try {
    foreach ($books as $b) {
        $catId = $catMap[$b['category']] ?? null;
        if (!$catId) { $skipped++; continue; }
        if (Database::fetch("SELECT id FROM books WHERE slug = ?", [$b['slug']])) { $skipped++; continue; }

        Database::execute(
            "INSERT INTO books (
                category_id, title, slug, author, publisher, publication_year, isbn,
                pages, language, weight_gram, format, normal_price, discount_percent,
                price, stock, sold_count, rating, rating_count, description, cover_image,
                is_featured, is_bestseller, is_new_arrival, is_recommendation, is_active
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)",
            [
                $catId, $b['title'], $b['slug'], $b['author'], $b['publisher'], $b['year'], $b['isbn'],
                $b['pages'], $b['language'], $b['weight'], $b['format'], $b['normal_price'], $b['discount_percent'],
                $b['price'], $b['stock'], $b['sold_count'], $b['rating'], $b['rating_count'], $b['description'], $b['cover_image'],
                $b['is_featured'], $b['is_bestseller'], $b['is_new_arrival'], $b['is_recommendation'],
            ]
        );
        $added++;
    }
    Database::commit();
} catch (\Throwable $e) {
    Database::rollBack();
    echo "✗ Gagal menambah buku: " . $e->getMessage() . "\n";
    return;
}
echo "✓ Buku tambahan: {$added} ditambahkan, {$skipped} dilewati (sudah ada).\n";
