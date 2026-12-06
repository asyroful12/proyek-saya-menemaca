<?php
namespace App\Models;

use App\Config\Database;

class Book {
    public static function findBySlug(string $slug): ?array {
        return Database::fetch(
            "SELECT b.*, c.name as category_name, c.slug as category_slug 
             FROM books b 
             JOIN categories c ON b.category_id = c.id 
             WHERE b.slug = ? AND b.is_active = 1",
            [$slug]
        );
    }

    public static function findById(int $id): ?array {
        return Database::fetch(
            "SELECT b.*, c.name as category_name, c.slug as category_slug 
             FROM books b 
             JOIN categories c ON b.category_id = c.id 
             WHERE b.id = ?",
            [$id]
        );
    }

    public static function getGallery(int $bookId): array {
        return Database::fetchAll(
            "SELECT * FROM book_images WHERE book_id = ? ORDER BY display_order ASC",
            [$bookId]
        );
    }

    public static function getAll(array $filters = [], int $limit = 12, int $offset = 0): array {
        $where = ["b.is_active = 1"];
        $params = [];

        if (!empty($filters['category'])) {
            $where[] = "c.slug = ?";
            $params[] = $filters['category'];
        }

        if (!empty($filters['q'])) {
            $where[] = "(b.title LIKE ? OR b.author LIKE ? OR b.publisher LIKE ? OR b.isbn LIKE ?)";
            $searchTerm = '%' . $filters['q'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if (!empty($filters['format'])) {
            $where[] = "b.format = ?";
            $params[] = $filters['format'];
        }

        if (!empty($filters['min_price'])) {
            $where[] = "b.price >= ?";
            $params[] = (float) $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $where[] = "b.price <= ?";
            $params[] = (float) $filters['max_price'];
        }

        if (!empty($filters['discount_only'])) {
            $where[] = "b.discount_percent > 0";
        }

        $orderBy = "b.id DESC";
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'terpopuler':
                    $orderBy = "b.sold_count DESC";
                    break;
                case 'terbaru':
                    $orderBy = "b.id DESC";
                    break;
                case 'harga_terendah':
                    $orderBy = "b.price ASC";
                    break;
                case 'harga_tertinggi':
                    $orderBy = "b.price DESC";
                    break;
                case 'diskon':
                    $orderBy = "b.discount_percent DESC";
                    break;
                case 'rating':
                    $orderBy = "b.rating DESC, b.rating_count DESC";
                    break;
            }
        }

        $sql = "SELECT b.*, c.name as category_name, c.slug as category_slug 
                FROM books b 
                JOIN categories c ON b.category_id = c.id 
                WHERE " . implode(' AND ', $where) . " 
                ORDER BY " . $orderBy . " 
                LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;

        return Database::fetchAll($sql, $params);
    }

    public static function countAll(array $filters = []): int {
        $where = ["b.is_active = 1"];
        $params = [];

        if (!empty($filters['category'])) {
            $where[] = "c.slug = ?";
            $params[] = $filters['category'];
        }

        if (!empty($filters['q'])) {
            $where[] = "(b.title LIKE ? OR b.author LIKE ? OR b.publisher LIKE ? OR b.isbn LIKE ?)";
            $searchTerm = '%' . $filters['q'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if (!empty($filters['format'])) {
            $where[] = "b.format = ?";
            $params[] = $filters['format'];
        }

        if (!empty($filters['min_price'])) {
            $where[] = "b.price >= ?";
            $params[] = (float) $filters['min_price'];
        }

        if (!empty($filters['max_price'])) {
            $where[] = "b.price <= ?";
            $params[] = (float) $filters['max_price'];
        }

        $sql = "SELECT COUNT(*) as cnt 
                FROM books b 
                JOIN categories c ON b.category_id = c.id 
                WHERE " . implode(' AND ', $where);

        return (int) (Database::fetch($sql, $params)['cnt'] ?? 0);
    }

    public static function getBestsellers(int $limit = 8): array {
        return Database::fetchAll(
            "SELECT b.*, c.name as category_name, c.slug as category_slug 
             FROM books b 
             JOIN categories c ON b.category_id = c.id 
             WHERE b.is_active = 1 AND (b.is_bestseller = 1 OR b.sold_count > 1000) 
             ORDER BY b.sold_count DESC 
             LIMIT ?",
            [$limit]
        );
    }

    public static function getNewArrivals(int $limit = 8): array {
        return Database::fetchAll(
            "SELECT b.*, c.name as category_name, c.slug as category_slug 
             FROM books b 
             JOIN categories c ON b.category_id = c.id 
             WHERE b.is_active = 1 AND (b.is_new_arrival = 1 OR b.publication_year >= 2021) 
             ORDER BY b.id DESC 
             LIMIT ?",
            [$limit]
        );
    }

    public static function getRecommendations(int $limit = 8): array {
        return Database::fetchAll(
            "SELECT b.*, c.name as category_name, c.slug as category_slug 
             FROM books b 
             JOIN categories c ON b.category_id = c.id 
             WHERE b.is_active = 1 AND b.is_recommendation = 1 
             ORDER BY b.rating DESC, b.sold_count DESC 
             LIMIT ?",
            [$limit]
        );
    }

    public static function getFeatured(int $limit = 8): array {
        return Database::fetchAll(
            "SELECT b.*, c.name as category_name, c.slug as category_slug 
             FROM books b 
             JOIN categories c ON b.category_id = c.id 
             WHERE b.is_active = 1 AND (b.is_featured = 1 OR b.rating >= 4.9) 
             ORDER BY b.rating DESC 
             LIMIT ?",
            [$limit]
        );
    }

    public static function getSpecialPromotions(int $limit = 8): array {
        return Database::fetchAll(
            "SELECT b.*, c.name as category_name, c.slug as category_slug 
             FROM books b 
             JOIN categories c ON b.category_id = c.id 
             WHERE b.is_active = 1 AND b.discount_percent >= 15 
             ORDER BY b.discount_percent DESC 
             LIMIT ?",
            [$limit]
        );
    }

    public static function getSimilarBooks(int $currentBookId, int $categoryId, int $limit = 5): array {
        return Database::fetchAll(
            "SELECT b.*, c.name as category_name, c.slug as category_slug 
             FROM books b 
             JOIN categories c ON b.category_id = c.id 
             WHERE b.is_active = 1 AND b.category_id = ? AND b.id != ? 
             ORDER BY b.sold_count DESC 
             LIMIT ?",
            [$categoryId, $currentBookId, $limit]
        );
    }

    public static function create(array $data): int {
        Database::execute(
            "INSERT INTO books (
                category_id, title, slug, author, publisher, publication_year, isbn,
                pages, language, weight_gram, format, normal_price, discount_percent,
                price, stock, sold_count, rating, rating_count, description, cover_image,
                is_featured, is_bestseller, is_new_arrival, is_recommendation, is_active
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $data['category_id'],
                $data['title'],
                $data['slug'],
                $data['author'],
                $data['publisher'],
                $data['publication_year'],
                $data['isbn'],
                $data['pages'] ?? 200,
                $data['language'] ?? 'Bahasa Indonesia',
                $data['weight_gram'] ?? 350,
                $data['format'] ?? 'Soft Cover',
                $data['normal_price'],
                $data['discount_percent'] ?? 0,
                $data['price'],
                $data['stock'],
                $data['sold_count'] ?? 0,
                $data['rating'] ?? 5.0,
                $data['rating_count'] ?? 0,
                $data['description'] ?? '',
                $data['cover_image'],
                $data['is_featured'] ?? 0,
                $data['is_bestseller'] ?? 0,
                $data['is_new_arrival'] ?? 0,
                $data['is_recommendation'] ?? 0,
                $data['is_active'] ?? 1
            ]
        );
        $id = Database::lastInsertId();

        // Add primary book image
        Database::execute(
            "INSERT INTO book_images (book_id, image_path, is_primary, display_order) VALUES (?, ?, 1, 1)",
            [$id, $data['cover_image']]
        );

        return $id;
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

        $sql = "UPDATE books SET " . implode(', ', $fields) . " WHERE id = ?";
        return Database::execute($sql, $params);
    }

    public static function delete(int $id): bool {
        return Database::execute("DELETE FROM books WHERE id = ?", [$id]);
    }

    public static function updateStock(int $id, int $delta): bool {
        return Database::execute(
            "UPDATE books SET stock = MAX(0, stock + ?), updated_at = CURRENT_TIMESTAMP WHERE id = ?",
            [$delta, $id]
        );
    }

    public static function countAllBooks(): int {
        return (int) (Database::fetch("SELECT COUNT(*) as cnt FROM books")['cnt'] ?? 0);
    }

    public static function countAvailableBooks(): int {
        return (int) (Database::fetch("SELECT COUNT(*) as cnt FROM books WHERE stock > 0 AND is_active = 1")['cnt'] ?? 0);
    }

    public static function countLowStock(int $threshold = 20): int {
        return (int) (Database::fetch("SELECT COUNT(*) as cnt FROM books WHERE stock <= ? AND is_active = 1", [$threshold])['cnt'] ?? 0);
    }

    public static function getLowStockBooks(int $threshold = 20): array {
        return Database::fetchAll(
            "SELECT b.*, c.name as category_name 
             FROM books b 
             JOIN categories c ON b.category_id = c.id 
             WHERE b.stock <= ? AND b.is_active = 1 
             ORDER BY b.stock ASC",
            [$threshold]
        );
    }
}
