<?php
namespace App\Models;

use App\Config\Database;

class Category {
    public static function getAllActive(): array {
        return Database::fetchAll(
            "SELECT c.*, 
                    (SELECT COUNT(*) FROM books WHERE category_id = c.id AND is_active = 1) as book_count,
                    (SELECT cover_image FROM books WHERE category_id = c.id AND is_active = 1 ORDER BY sold_count DESC, is_bestseller DESC, id ASC LIMIT 1) as sample_cover,
                    (SELECT title FROM books WHERE category_id = c.id AND is_active = 1 ORDER BY sold_count DESC, is_bestseller DESC, id ASC LIMIT 1) as sample_title
             FROM categories c 
             WHERE c.is_active = 1 
             ORDER BY c.display_order ASC, c.name ASC"
        );
    }

    public static function getAll(): array {
        return Database::fetchAll(
            "SELECT c.*, 
                    (SELECT COUNT(*) FROM books WHERE category_id = c.id) as book_count,
                    (SELECT cover_image FROM books WHERE category_id = c.id ORDER BY sold_count DESC, is_bestseller DESC, id ASC LIMIT 1) as sample_cover,
                    (SELECT title FROM books WHERE category_id = c.id ORDER BY sold_count DESC, is_bestseller DESC, id ASC LIMIT 1) as sample_title
             FROM categories c 
             ORDER BY c.display_order ASC, c.name ASC"
        );
    }

    public static function findBySlug(string $slug): ?array {
        return Database::fetch("SELECT * FROM categories WHERE slug = ?", [$slug]);
    }

    public static function findById(int $id): ?array {
        return Database::fetch("SELECT * FROM categories WHERE id = ?", [$id]);
    }

    public static function create(array $data): int {
        Database::execute(
            "INSERT INTO categories (name, slug, description, icon, is_active, display_order) 
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $data['name'],
                $data['slug'],
                $data['description'] ?? '',
                $data['icon'] ?? 'book',
                $data['is_active'] ?? 1,
                $data['display_order'] ?? 0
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
        $params[] = $id;

        $sql = "UPDATE categories SET " . implode(', ', $fields) . " WHERE id = ?";
        return Database::execute($sql, $params);
    }

    public static function delete(int $id): bool {
        return Database::execute("DELETE FROM categories WHERE id = ?", [$id]);
    }
}
