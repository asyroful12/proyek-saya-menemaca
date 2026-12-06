<?php
$pageTitle = !empty($selectedCategory) ? 'Kategori: ' . $selectedCategory['name'] : 'Katalog Buku Lengkap';
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Breadcrumb & Page Header -->
    <div class="space-y-2">
        <nav class="flex items-center gap-2 text-xs text-gray-500">
            <a href="/" class="hover:text-[#234638]">Beranda</a>
            <span>/</span>
            <a href="/katalog" class="hover:text-[#234638]">Katalog</a>
            <?php if (!empty($selectedCategory)): ?>
                <span>/</span>
                <span class="text-[#234638] font-bold"><?= e($selectedCategory['name']) ?></span>
            <?php endif; ?>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-serif font-extrabold text-[#234638]">
                    <?= !empty($selectedCategory) ? e($selectedCategory['name']) : 'Semua Katalog Buku' ?>
                </h1>
                <p class="text-xs sm:text-sm text-gray-500">Menampilkan <?= count($books) ?> dari <?= $totalBooks ?> judul buku pilihan</p>
            </div>
            
            <!-- Sorting Dropdown -->
            <form id="sort-form" action="/katalog" method="GET" class="flex items-center gap-2">
                <?php if (!empty($filters['category'])): ?>
                    <input type="hidden" name="kategori" value="<?= e($filters['category']) ?>">
                <?php endif; ?>
                <?php if (!empty($filters['q'])): ?>
                    <input type="hidden" name="q" value="<?= e($filters['q']) ?>">
                <?php endif; ?>
                <?php if (!empty($filters['format'])): ?>
                    <input type="hidden" name="format" value="<?= e($filters['format']) ?>">
                <?php endif; ?>
                
                <label for="sort-select" class="text-xs font-semibold text-gray-600 whitespace-nowrap">Urutkan:</label>
                <select id="sort-select" name="sort" onchange="this.form.submit()" class="text-xs bg-white border border-[#EAE8E2] rounded-xl px-3 py-2 font-medium focus:outline-none focus:border-[#234638]">
                    <option value="terpopuler" <?= ($filters['sort'] === 'terpopuler') ? 'selected' : '' ?>>Paling Populer</option>
                    <option value="terbaru" <?= ($filters['sort'] === 'terbaru') ? 'selected' : '' ?>>Buku Terbaru</option>
                    <option value="harga_terendah" <?= ($filters['sort'] === 'harga_terendah') ? 'selected' : '' ?>>Harga: Rendah ke Tinggi</option>
                    <option value="harga_tertinggi" <?= ($filters['sort'] === 'harga_tertinggi') ? 'selected' : '' ?>>Harga: Tinggi ke Rendah</option>
                    <option value="diskon" <?= ($filters['sort'] === 'diskon') ? 'selected' : '' ?>>Diskon Terbesar</option>
                    <option value="rating" <?= ($filters['sort'] === 'rating') ? 'selected' : '' ?>>Rating Tertinggi</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Main Catalog Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
        
        <!-- Left Sidebar: Filter Panel -->
        <aside class="lg:col-span-1 bg-white p-6 rounded-3xl border border-[#EAE8E2] space-y-6 sticky top-28 shadow-xs">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="font-serif font-bold text-base text-[#234638] flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter Katalog
                </h3>
                <a href="/katalog" class="text-[11px] font-semibold text-rose-600 hover:underline">Reset</a>
            </div>

            <form action="/katalog" method="GET" class="space-y-6">
                <!-- Search Keyword -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Kata Kunci</label>
                    <input type="text" name="q" value="<?= e($filters['q']) ?>" placeholder="Judul, penulis, ISBN..." class="w-full text-xs px-3 py-2 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638]">
                </div>

                <!-- Kategori Dropdown/List -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Kategori</label>
                    <div class="space-y-1.5 max-h-48 overflow-y-auto pr-1">
                        <label class="flex items-center gap-2 text-xs text-gray-700 hover:text-[#234638] cursor-pointer">
                            <input type="radio" name="kategori" value="" <?= empty($filters['category']) ? 'checked' : '' ?> onchange="this.form.submit()" class="text-[#234638] focus:ring-0">
                            <span>Semua Kategori</span>
                        </label>
                        <?php foreach ($categories as $cat): ?>
                            <label class="flex items-center justify-between text-xs text-gray-700 hover:text-[#234638] cursor-pointer">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="kategori" value="<?= e($cat['slug']) ?>" <?= ($filters['category'] === $cat['slug']) ? 'checked' : '' ?> onchange="this.form.submit()" class="text-[#234638] focus:ring-0">
                                    <span><?= e($cat['name']) ?></span>
                                </div>
                                <span class="text-[10px] text-gray-400"><?= $cat['book_count'] ?? 0 ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Format Buku -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Format Buku</label>
                    <div class="space-y-1.5 text-xs">
                        <?php foreach (['Soft Cover', 'Hard Cover', 'E-book'] as $fmt): ?>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="format" value="<?= $fmt ?>" <?= ($filters['format'] === $fmt) ? 'checked' : '' ?> onchange="this.form.submit()" class="text-[#234638] focus:ring-0">
                                <span><?= $fmt ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Diskon Saja -->
                <div>
                    <label class="flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
                        <input type="checkbox" name="discount_only" value="1" <?= $filters['discount_only'] ? 'checked' : '' ?> onchange="this.form.submit()" class="rounded text-[#234638] focus:ring-0">
                        <span>Hanya Buku Berdiskon</span>
                    </label>
                </div>

                <!-- Rentang Harga -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Rentang Harga (Rp)</label>
                    <div class="grid grid-cols-2 gap-2 mb-3">
                        <input type="number" name="min_price" value="<?= e($filters['min_price']) ?>" placeholder="Min" class="text-xs px-2.5 py-1.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                        <input type="number" name="max_price" value="<?= e($filters['max_price']) ?>" placeholder="Maks" class="text-xs px-2.5 py-1.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                    </div>
                    <button type="submit" class="w-full py-2 bg-[#234638] hover:bg-[#193328] text-white rounded-xl text-xs font-bold transition">
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </aside>

        <!-- Right Content: Book Cards Grid -->
        <div class="lg:col-span-3 space-y-6">
            <?php if (empty($books)): ?>
                <div class="bg-white p-12 rounded-3xl border border-[#EAE8E2] text-center space-y-4">
                    <div class="w-16 h-16 bg-[#F8F5EF] text-[#234638] rounded-full flex items-center justify-center mx-auto text-2xl font-bold">
                        📚
                    </div>
                    <h3 class="font-serif font-bold text-lg text-gray-800">Tidak ada buku yang ditemukan</h3>
                    <p class="text-xs text-gray-500 max-w-sm mx-auto">
                        Coba gunakan kata kunci lain, atau bersihkan filter pencarian Anda untuk melihat lebih banyak buku.
                    </p>
                    <a href="/katalog" class="inline-block px-5 py-2.5 bg-[#234638] text-white rounded-xl text-xs font-bold">
                        Tampilkan Semua Buku
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 sm:gap-6">
                    <?php foreach ($books as $book): ?>
                        <?php include __DIR__ . '/_card.php'; ?>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="pt-8 flex items-center justify-center gap-2">
                        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                            <?php
                            $queryParams = $_GET;
                            $queryParams['page'] = $p;
                            $pageUrl = '/katalog?' . http_build_query($queryParams);
                            $isCurrent = ($p === $page);
                            ?>
                            <a href="<?= $pageUrl ?>" class="w-10 h-10 rounded-xl flex items-center justify-center text-xs font-bold transition <?= $isCurrent ? 'bg-[#234638] text-white shadow-md' : 'bg-white text-gray-700 hover:bg-gray-100 border border-[#EAE8E2]' ?>">
                                <?= $p ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

    </div>

</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
