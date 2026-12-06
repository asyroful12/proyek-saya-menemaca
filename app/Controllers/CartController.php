<?php
namespace App\Controllers;

use App\Models\Cart;
use App\Models\Book;

class CartController {
    private function getCartId(): int {
        $userId = $_SESSION['user']['id'] ?? null;
        return Cart::getOrCreateCartId($userId);
    }

    public function index(): void {
        $cartId = self::getCartId();
        $summary = Cart::getSummary($cartId);
        require_once __DIR__ . '/../Views/cart/index.php';
    }

    public function add(): void {
        $bookId = (int) ($_POST['book_id'] ?? 0);
        $qty = max(1, (int) ($_POST['quantity'] ?? 1));
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        if (!$bookId) {
            if ($isAjax) json_response(['success' => false, 'message' => 'Buku tidak ditemukan.'], 400);
            set_flash('error', 'Buku tidak ditemukan.');
            redirect('/katalog');
        }

        $book = Book::findById($bookId);
        if (!$book) {
            if ($isAjax) json_response(['success' => false, 'message' => 'Buku tidak ditemukan.'], 404);
            set_flash('error', 'Buku tidak ditemukan.');
            redirect('/katalog');
        }

        if ($book['stock'] < 1) {
            if ($isAjax) json_response(['success' => false, 'message' => 'Maaf, stok buku ini sedang habis.'], 400);
            set_flash('error', 'Maaf, stok buku ini sedang habis.');
            redirect('/buku/' . $book['slug']);
        }

        $cartId = self::getCartId();
        $success = Cart::addItem($cartId, $bookId, $qty);

        if (!$success) {
            if ($isAjax) json_response(['success' => false, 'message' => 'Gagal menambahkan buku ke keranjang.'], 400);
            set_flash('error', 'Gagal menambahkan buku ke keranjang.');
            redirect('/buku/' . $book['slug']);
        }

        $totalItems = Cart::countItems($cartId);

        if ($isAjax) {
            json_response([
                'success' => true,
                'message' => "Buku '{$book['title']}' berhasil ditambahkan ke keranjang!",
                'cart_count' => $totalItems
            ]);
        }

        set_flash('success', "Buku '{$book['title']}' berhasil ditambahkan ke keranjang belanja!");
        
        // If "Beli Sekarang" was clicked, redirect directly to checkout!
        if (!empty($_POST['buy_now'])) {
            redirect('/checkout');
        }

        redirect('/keranjang');
    }

    public function update(): void {
        $bookId = (int) ($_POST['book_id'] ?? 0);
        $qty = (int) ($_POST['quantity'] ?? 1);
        $cartId = self::getCartId();

        $book = Book::findById($bookId);
        if (!$book) {
            json_response(['success' => false, 'message' => 'Buku tidak ditemukan.'], 404);
        }

        if ($qty > $book['stock']) {
            json_response([
                'success' => false, 
                'message' => "Jumlah melebihi stok yang tersedia (Maksimal {$book['stock']} buku)."
            ], 400);
        }

        Cart::updateQty($cartId, $bookId, $qty);
        $summary = Cart::getSummary($cartId);

        json_response([
            'success' => true,
            'message' => 'Jumlah buku berhasil diperbarui.',
            'summary' => [
                'total_items' => $summary['total_items'],
                'subtotal' => rupiah($summary['subtotal']),
                'subtotal_raw' => $summary['subtotal']
            ]
        ]);
    }

    public function remove(): void {
        $bookId = (int) ($_POST['book_id'] ?? 0);
        $cartId = self::getCartId();
        Cart::removeItem($cartId, $bookId);

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        if ($isAjax) {
            $summary = Cart::getSummary($cartId);
            json_response([
                'success' => true,
                'message' => 'Buku berhasil dihapus dari keranjang.',
                'summary' => [
                    'total_items' => $summary['total_items'],
                    'subtotal' => rupiah($summary['subtotal'])
                ]
            ]);
        }

        set_flash('info', 'Buku telah dihapus dari keranjang.');
        redirect('/keranjang');
    }

    public function clear(): void {
        $cartId = self::getCartId();
        Cart::clear($cartId);
        set_flash('info', 'Keranjang belanja telah dikosongkan.');
        redirect('/keranjang');
    }

    public function count(): void {
        $cartId = self::getCartId();
        json_response(['count' => Cart::countItems($cartId)]);
    }
}
