<?php
$pageTitle = 'Wishlist Saya';
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    
    <div>
        <h1 class="text-2xl sm:text-3xl font-serif font-extrabold text-[#234638]">Daftar Keinginan (Wishlist)</h1>
        <p class="text-xs sm:text-sm text-gray-500">Koleksi buku-buku yang Anda impikan untuk dibaca berikutnya</p>
    </div>

    <?php if (empty($items)): ?>
        <div class="bg-white p-16 rounded-3xl border border-[#EAE8E2] text-center space-y-4 shadow-xs">
            <div class="w-20 h-20 bg-[#F8F5EF] text-rose-500 rounded-full flex items-center justify-center mx-auto text-3xl">
                ♥
            </div>
            <h3 class="font-serif font-bold text-xl text-gray-800">Wishlist Anda Masih Kosong</h3>
            <p class="text-xs text-gray-500 max-w-sm mx-auto">
                Tekan tombol ikon hati pada buku yang Anda minati untuk menyimpannya di sini.
            </p>
            <a href="/katalog" class="inline-block px-7 py-3 bg-[#234638] hover:bg-[#193328] text-white rounded-xl text-xs font-bold shadow-md transition">
                Jelajahi Buku Sekarang &rarr;
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php foreach ($items as $book): ?>
                <?php include __DIR__ . '/../books/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
