<?php
$pageTitle = 'Blog & Wawasan Literasi';
ob_start();

$articles = [
    [
        'title' => 'Mengapa Kita Perlu Membaca Stoikisme di Tengah Badai Informasi Digital?',
        'date' => '18 November 2026',
        'author' => 'Tim Editorial MENEMACA',
        'category' => 'Filsafat',
        'image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=600&q=80',
        'excerpt' => 'Di era notifikasi tanpa henti, kecemasan sering kali lahir dari ilusi bahwa kita harus mengendalikan semua reaksi orang lain. Stoikisme hadir bagai sauh yang menenangkan jiwa.'
    ],
    [
        'title' => 'Menyelami Sejarah Melalui Sastra: Memaknai Kembali Karya Eka Kurniawan dan Pramoedya',
        'date' => '12 November 2026',
        'author' => 'Dewi Lestari',
        'category' => 'Sastra',
        'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=600&q=80',
        'excerpt' => 'Sastra memiliki kemampuan unik menghadirkan kembali denyut emosi mereka yang pernah dibungkam oleh sejarah resmi. Lewat novel, kita belajar berempati pada luka masa lampau.'
    ],
    [
        'title' => '5 Tips Membangun Kebiasaan Membaca 30 Menit Setiap Hari',
        'date' => '05 November 2026',
        'author' => 'Budi Santoso',
        'category' => 'Self Development',
        'image' => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&w=600&q=80',
        'excerpt' => 'Buku tidak menuntut waktu berjam-jam sekaligus. Dengan teknik habit stacking ala Atomic Habits, Anda dapat menyelesaikan belasan buku berkualitas setiap tahunnya.'
    ]
];
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div>
        <h1 class="text-3xl font-serif font-extrabold text-[#234638]">Blog & Catatan Literasi</h1>
        <p class="text-sm text-gray-500">Esai, telaah buku, dan perenungan untuk menemani cangkir kopi Anda</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php foreach ($articles as $art): ?>
            <div class="bg-white rounded-3xl border border-[#EAE8E2] overflow-hidden shadow-xs hover:shadow-lg transition duration-200 flex flex-col justify-between">
                <div>
                    <img src="<?= e($art['image']) ?>" alt="<?= e($art['title']) ?>" class="w-full h-48 object-cover">
                    <div class="p-6 space-y-2">
                        <div class="flex items-center gap-2 text-[11px] text-gray-500">
                            <span class="px-2 py-0.5 bg-[#F8F5EF] text-[#234638] font-bold rounded"><?= e($art['category']) ?></span>
                            <span>&bull;</span>
                            <span><?= e($art['date']) ?></span>
                        </div>
                        <h3 class="font-serif font-bold text-base text-gray-900 hover:text-[#234638] leading-snug cursor-pointer"><?= e($art['title']) ?></h3>
                        <p class="text-xs text-gray-600 leading-relaxed"><?= e($art['excerpt']) ?></p>
                    </div>
                </div>
                <div class="p-6 pt-0 text-xs font-bold text-[#234638] hover:underline cursor-pointer">
                    Baca Selengkapnya &rarr;
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
