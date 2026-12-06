<?php
namespace App\Controllers;

use App\Models\Wishlist;
use App\Models\Book;

class WishlistController {
    public function index(): void {
        if (!is_logged_in()) {
            set_flash('info', 'Silakan masuk untuk melihat daftar keinginan (wishlist) Anda.');
            redirect('/login');
        }

        $userId = $_SESSION['user']['id'];
        $items = Wishlist::getItems($userId);
        require_once __DIR__ . '/../Views/wishlist/index.php';
    }

    public function toggle(): void {
        if (!is_logged_in()) {
            $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
            if ($isAjax) {
                json_response(['success' => false, 'need_login' => true, 'message' => 'Silakan login terlebih dahulu untuk menyimpan buku ke wishlist.'], 401);
            }
            set_flash('info', 'Silakan masuk untuk menambahkan buku ke wishlist.');
            redirect('/login');
        }

        $userId = $_SESSION['user']['id'];
        $bookId = (int) ($_POST['book_id'] ?? 0);

        $book = Book::findById($bookId);
        if (!$book) {
            json_response(['success' => false, 'message' => 'Buku tidak ditemukan.'], 404);
        }

        $isAdded = Wishlist::toggle($userId, $bookId);
        $count = Wishlist::countItems($userId);

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        if ($isAjax) {
            json_response([
                'success' => true,
                'added' => $isAdded,
                'message' => $isAdded ? "Buku '{$book['title']}' ditambahkan ke Wishlist!" : "Buku '{$book['title']}' dihapus dari Wishlist.",
                'wishlist_count' => $count
            ]);
        }

        set_flash($isAdded ? 'success' : 'info', $isAdded ? "Buku berhasil ditambahkan ke Wishlist." : "Buku dihapus dari Wishlist.");
        redirect_back('/wishlist');
    }

    public function count(): void {
        $userId = $_SESSION['user']['id'] ?? null;
        $count = $userId ? Wishlist::countItems($userId) : 0;
        json_response(['count' => $count]);
    }
}
