<?php
namespace App\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Promotion;

class HomeController {
    public function index(): void {
        // Hero Slider Banners (tiap slide menampilkan sampul buku asli dari toko)
        $totalBooks = (int) (\App\Config\Database::fetch("SELECT COUNT(*) AS c FROM books WHERE is_active = 1")['c'] ?? 0);
        $totalGenres = (int) (\App\Config\Database::fetch("SELECT COUNT(*) AS c FROM categories WHERE is_active = 1")['c'] ?? 0);
        $topBest = Book::getBestsellers(3);

        $heroSlides = [
            [
                'theme' => 'forest',
                'badge' => 'Selamat Datang di MENEMACA',
                'title' => 'Temukan Makna di Setiap Halaman',
                'subtitle' => 'Jelajahi ' . number_format($totalBooks, 0, ',', '.') . '+ koleksi buku pilihan dari filsafat, sastra, psikologi, hingga sains untuk memperluas cakrawala pemikiran Anda.',
                'covers' => Book::getFeatured(3),
                'cta_text' => 'Jelajahi Katalog',
                'cta_link' => '/katalog',
                'secondary_text' => 'Lihat Promo',
                'secondary_link' => '/promo',
            ],
            [
                'theme' => 'gold',
                'badge' => 'Buku Terlaris',
                'title' => 'Karya Paling Banyak Dicari Pembaca',
                'subtitle' => 'Judul-judul yang paling sering dibawa pulang dan dibaca ulang, dipilih langsung oleh ribuan pembaca MENEMACA.',
                'covers' => $topBest,
                'cta_text' => 'Lihat Best Seller',
                'cta_link' => '/katalog?sort=terpopuler',
                'secondary_text' => !empty($topBest[0]['slug']) ? 'Lihat Buku Teratas' : 'Lihat Semua',
                'secondary_link' => !empty($topBest[0]['slug']) ? '/buku/' . $topBest[0]['slug'] : '/katalog',
            ],
            [
                'theme' => 'teal',
                'badge' => 'Koleksi Terbaru',
                'title' => 'Baru Tiba, Siap Menemani Akhir Pekan Anda',
                'subtitle' => 'Terbitan terbaru dari berbagai genre. Temukan bacaan segar untuk perenungan dan wawasan baru.',
                'covers' => Book::getNewArrivals(3),
                'cta_text' => 'Lihat Buku Baru',
                'cta_link' => '/katalog?sort=terbaru',
                'secondary_text' => 'Pilih Kategori',
                'secondary_link' => '#kategori',
            ],
            [
                'theme' => 'ember',
                'badge' => 'Penawaran Spesial',
                'title' => 'Festival Diskon Hingga 35%',
                'subtitle' => 'Nikmati potongan harga istimewa dan voucher gratis ongkir ke seluruh Indonesia. Gunakan kode promo MENEMACAHEMAT saat checkout.',
                'covers' => Book::getSpecialPromotions(3),
                'big_badge' => '35%',
                'cta_text' => 'Belanja Hemat',
                'cta_link' => '/katalog?discount_only=1',
                'secondary_text' => 'Klaim Voucher',
                'secondary_link' => '/promo',
            ]
        ];

        // 11 Categories
        $categories = Category::getAllActive();

        // 5 Product Sections
        $bestsellers = Book::getBestsellers(8);
        $newArrivals = Book::getNewArrivals(8);
        $recommendations = Book::getRecommendations(8);
        $featuredBooks = Book::getFeatured(8);
        $specialPromotions = Book::getSpecialPromotions(8);

        // Active Promotions
        $promotions = Promotion::getAll();

        require_once __DIR__ . '/../Views/home/index.php';
    }

    public function promo(): void {
        $promotions = Promotion::getAll();
        $discountedBooks = Book::getSpecialPromotions(16);
        require_once __DIR__ . '/../Views/home/promo.php';
    }

    public function blog(): void {
        require_once __DIR__ . '/../Views/home/blog.php';
    }
}
