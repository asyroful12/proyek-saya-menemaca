<?php
$pageTitle = 'Kategori Buku';
ob_start();
?>

<div class="space-y-8">
    <div>
        <h2 class="text-xl font-serif font-bold text-[#234638]">Daftar Kategori Buku</h2>
        <p class="text-xs text-gray-500">Kategori buku yang aktif di etalase toko.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($categories as $cat): ?>
            <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between space-y-2">
                <div class="flex items-center justify-between">
                    <span class="font-serif font-bold text-base text-[#234638]"><?= e($cat['name']) ?></span>
                    <span class="px-2 py-0.5 bg-[#F8F5EF] text-[#234638] text-[10px] font-bold rounded">
                        <?= $cat['book_count'] ?? 0 ?> judul
                    </span>
                </div>
                <p class="text-xs text-gray-500"><?= e($cat['description']) ?></p>
                <div class="pt-2 border-t border-gray-100 text-right">
                    <a href="/katalog?kategori=<?= e($cat['slug']) ?>" target="_blank" class="text-xs font-bold text-[#234638] hover:underline">
                        Buka Katalog &rarr;
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/admin.php';
?>
