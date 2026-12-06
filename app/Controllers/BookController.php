<?php
namespace App\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Review;
use App\Models\Wishlist;

class BookController {
    public function index(): void {
        $filters = [
            'q' => $_GET['q'] ?? '',
            'category' => $_GET['kategori'] ?? '',
            'format' => $_GET['format'] ?? '',
            'min_price' => $_GET['min_price'] ?? '',
            'max_price' => $_GET['max_price'] ?? '',
            'discount_only' => !empty($_GET['discount_only']),
            'sort' => $_GET['sort'] ?? 'terpopuler'
        ];

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $books = Book::getAll($filters, $limit, $offset);
        $totalBooks = Book::countAll($filters);
        $totalPages = ceil($totalBooks / $limit);

        $categories = Category::getAllActive();
        $selectedCategory = !empty($filters['category']) ? Category::findBySlug($filters['category']) : null;

        require_once __DIR__ . '/../Views/books/index.php';
    }

    public function show(string $slug): void {
        $book = Book::findBySlug($slug);
        if (!$book) {
            http_response_code(404);
            require_once __DIR__ . '/../Views/404.php';
            return;
        }

        $gallery = Book::getGallery($book['id']);
        $reviews = Review::getForBook($book['id'], 15);
        $similarBooks = Book::getSimilarBooks($book['id'], $book['category_id'], 6);
        $recommendedBooks = Book::getRecommendations(6);

        $userId = $_SESSION['user']['id'] ?? null;
        $isWishlisted = $userId ? Wishlist::isWishlisted($userId, $book['id']) : false;
        $canReview = $userId ? Review::canUserReview($userId, $book['id']) : false;

        require_once __DIR__ . '/../Views/books/show.php';
    }

    public function searchLive(): void {
        $q = trim($_GET['q'] ?? '');
        if (strlen($q) < 2) {
            json_response(['results' => []]);
        }

        $results = Book::getAll(['q' => $q], 5, 0);
        $data = array_map(function($book) {
            return [
                'id' => $book['id'],
                'title' => $book['title'],
                'author' => $book['author'],
                'cover_image' => $book['cover_image'],
                'price' => rupiah($book['price']),
                'normal_price' => $book['discount_percent'] > 0 ? rupiah($book['normal_price']) : null,
                'discount' => $book['discount_percent'] > 0 ? $book['discount_percent'] . '%' : null,
                'url' => '/buku/' . $book['slug']
            ];
        }, $results);

        json_response(['results' => $data]);
    }
}
