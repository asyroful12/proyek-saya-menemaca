<?php
$pageTitle = $book['title'];
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-gray-500">
        <a href="/" class="hover:text-[#234638]">Beranda</a>
        <span>/</span>
        <a href="/katalog" class="hover:text-[#234638]">Katalog</a>
        <span>/</span>
        <a href="/katalog?kategori=<?= e($book['category_slug']) ?>" class="hover:text-[#234638]"><?= e($book['category_name']) ?></a>
        <span>/</span>
        <span class="text-[#234638] font-semibold truncate max-w-xs"><?= e($book['title']) ?></span>
    </nav>

    <!-- Top Section: Book Overview (Gramedia Layout Reference) -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-10 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12">
        
        <!-- Left: Cover Image & Gallery (md: 4 cols) -->
        <div class="md:col-span-5 lg:col-span-4 space-y-4">
            <div class="rounded-2xl overflow-hidden bg-[#F8F5EF] p-4 border border-[#EAE8E2] flex items-center justify-center relative">
                <?php if (!empty($book['discount_percent']) && $book['discount_percent'] > 0): ?>
                    <span class="absolute top-4 left-4 z-10 px-3 py-1 bg-rose-600 text-white text-xs font-black rounded-lg shadow-md">
                        HEMAT <?= $book['discount_percent'] ?>%
                    </span>
                <?php endif; ?>
                
                <img id="main-book-cover" src="<?= e($book['cover_image']) ?>" 
                     alt="<?= e($book['title']) ?>" 
                     class="w-full max-w-[280px] h-auto aspect-[2/3] object-cover rounded-xl shadow-2xl transition duration-300">
            </div>

            <!-- Gallery Thumbnails -->
            <?php if (!empty($gallery)): ?>
                <div class="flex items-center gap-3 overflow-x-auto pb-2">
                    <?php foreach ($gallery as $img): ?>
                        <button onclick="document.getElementById('main-book-cover').src='<?= e($img['image_path']) ?>'" 
                                class="w-16 h-20 rounded-lg overflow-hidden border-2 border-transparent hover:border-[#234638] focus:border-[#234638] transition flex-shrink-0 bg-gray-50">
                            <img src="<?= e($img['image_path']) ?>" alt="Thumbnail" class="w-full h-full object-cover">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Share / Wishlist Quick Link -->
            <div class="pt-2 flex items-center justify-between text-xs text-gray-500">
                <button onclick="toggleWishlist(<?= $book['id'] ?>, this)" class="flex items-center gap-1.5 hover:text-rose-600 font-semibold <?= $isWishlisted ? 'text-rose-600' : '' ?>">
                    <svg class="w-4 h-4" fill="<?= $isWishlisted ? 'currentColor' : 'none' ?>" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    <span><?= $isWishlisted ? 'Tersimpan di Wishlist' : 'Tambah ke Wishlist' ?></span>
                </button>
                <button onclick="copyToClipboard(window.location.href, 'Tautan buku berhasil disalin!')" class="flex items-center gap-1.5 hover:text-[#234638]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                    <span>Bagikan</span>
                </button>
            </div>
        </div>

        <!-- Right: Book Info & Purchase Controls (md: 7 or 8 cols) -->
        <div class="md:col-span-7 lg:col-span-8 flex flex-col justify-between space-y-6">
            
            <div class="space-y-4">
                <!-- Category & Format Badges -->
                <div class="flex items-center gap-2">
                    <a href="/katalog?kategori=<?= e($book['category_slug']) ?>" class="px-3 py-1 bg-[#234638]/10 text-[#234638] font-bold text-xs rounded-full hover:bg-[#234638] hover:text-white transition">
                        <?= e($book['category_name']) ?>
                    </a>
                    <span class="px-2.5 py-1 bg-[#EAE8E2] text-gray-700 text-xs font-semibold rounded-full">
                        <?= e($book['format'] ?? 'Soft Cover') ?>
                    </span>
                    <?php if ($book['stock'] > 0): ?>
                        <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 text-xs font-semibold rounded-full flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            Stok Tersedia (<?= $book['stock'] ?>)
                        </span>
                    <?php else: ?>
                        <span class="px-2.5 py-1 bg-rose-100 text-rose-800 text-xs font-semibold rounded-full">
                            Stok Habis
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Title & Author -->
                <div>
                    <h1 class="text-2xl sm:text-4xl font-serif font-extrabold text-[#234638] leading-tight">
                        <?= e($book['title']) ?>
                    </h1>
                    <p class="text-sm text-gray-600 mt-2">
                        Penulis: <span class="font-bold text-[#292D2B]"><?= e($book['author']) ?></span> 
                        &bull; Penerbit: <span class="font-medium text-gray-700"><?= e($book['publisher']) ?></span>
                    </p>
                </div>

                <!-- Rating & Sold Count -->
                <div class="flex items-center gap-4 py-2 border-y border-gray-100 text-sm">
                    <div class="flex items-center gap-1.5 text-amber-500 font-bold">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                        <span class="text-gray-900"><?= number_format($book['rating'] ?? 5.0, 1) ?></span>
                        <span class="text-gray-400 font-normal text-xs">(<?= $book['rating_count'] ?? 0 ?> ulasan)</span>
                    </div>
                    <span class="text-gray-300">|</span>
                    <div class="text-gray-600 text-xs">
                        Terjual: <strong class="text-gray-900"><?= number_format($book['sold_count'] ?? 0, 0, ',', '.') ?></strong> buku
                    </div>
                </div>

                <!-- Pricing Display (Gramedia Style) -->
                <div class="bg-[#F8F5EF] p-5 rounded-2xl border border-[#EAE8E2] space-y-1">
                    <span class="text-xs text-gray-500 font-medium">Harga Online</span>
                    <div class="flex items-baseline gap-3">
                        <span class="text-3xl sm:text-4xl font-extrabold text-[#234638]">
                            <?= rupiah($book['price']) ?>
                        </span>
                        <?php if (!empty($book['discount_percent']) && $book['discount_percent'] > 0): ?>
                            <span class="text-base text-gray-400 line-through">
                                <?= rupiah($book['normal_price']) ?>
                            </span>
                            <span class="px-2 py-0.5 bg-rose-600 text-white text-xs font-black rounded">
                                Hemat <?= $book['discount_percent'] ?>%
                            </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Synopsis Snippet -->
                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed line-clamp-3">
                    <?= e($book['description']) ?>
                </p>
            </div>

            <!-- Purchase Actions Area (Triggers Sticky Bar) -->
            <div id="main-purchase-actions" class="pt-6 border-t border-gray-100 space-y-4">
                <form action="/keranjang/tambah" method="POST" class="space-y-4">
                    <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                    
                    <!-- Quantity Stepper -->
                    <div class="flex items-center gap-4">
                        <label class="text-xs font-bold text-gray-700 uppercase tracking-wider">Jumlah:</label>
                        <div class="flex items-center border border-[#EAE8E2] rounded-xl bg-white overflow-hidden shadow-xs">
                            <button type="button" onclick="decrementQty()" class="px-3 py-2 text-gray-600 hover:bg-[#F8F5EF] transition text-sm font-bold">-</button>
                            <input id="purchase-qty" type="number" name="quantity" value="1" min="1" max="<?= $book['stock'] ?>" class="w-14 text-center text-xs font-bold border-none focus:ring-0 p-0 text-gray-900">
                            <button type="button" onclick="incrementQty(<?= $book['stock'] ?>)" class="px-3 py-2 text-gray-600 hover:bg-[#F8F5EF] transition text-sm font-bold">+</button>
                        </div>
                        <span class="text-xs text-gray-500">Maksimal <?= $book['stock'] ?> buku</span>
                    </div>

                    <!-- Action Buttons: Add to Cart & Buy Now -->
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="submit" 
                                class="flex-1 py-3.5 px-6 bg-white hover:bg-[#F8F5EF] text-[#234638] font-bold text-sm rounded-xl border-2 border-[#234638] shadow-sm transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                            <span>+ Keranjang Belanja</span>
                        </button>
                        
                        <button type="submit" name="buy_now" value="1" 
                                class="flex-1 py-3.5 px-6 bg-[#234638] hover:bg-[#193328] text-white font-bold text-sm rounded-xl shadow-lg hover:shadow-xl transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <span>Beli Sekarang</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>


    <!-- ======================================================== -->
    <!-- Middle Tabs Section: Deskripsi, Detail Spesifikasi, Review-->
    <!-- ======================================================== -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-10 shadow-sm space-y-8">
        
        <!-- Navigation Tab Headers -->
        <div class="flex border-b border-[#EAE8E2] gap-8">
            <button onclick="switchTab('deskripsi')" id="tab-btn-deskripsi" class="pb-3 text-sm font-bold text-[#234638] border-b-2 border-[#234638] transition focus:outline-none">
                Deskripsi Buku
            </button>
            <button onclick="switchTab('spesifikasi')" id="tab-btn-spesifikasi" class="pb-3 text-sm font-bold text-gray-400 hover:text-gray-700 border-b-2 border-transparent transition focus:outline-none">
                Spesifikasi Buku
            </button>
            <button onclick="switchTab('ulasan')" id="tab-btn-ulasan" class="pb-3 text-sm font-bold text-gray-400 hover:text-gray-700 border-b-2 border-transparent transition focus:outline-none">
                Ulasan Pembeli (<?= count($reviews) ?>)
            </button>
        </div>

        <!-- Tab 1: Deskripsi -->
        <div id="tab-content-deskripsi" class="space-y-4">
            <h3 class="font-serif font-bold text-xl text-[#234638]">Sinopsis & Ringkasan</h3>
            <div class="prose max-w-none text-sm text-gray-700 leading-relaxed space-y-4">
                <p><?= nl2br(e($book['description'])) ?></p>
            </div>
        </div>

        <!-- Tab 2: Spesifikasi Buku (Gramedia Reference Table) -->
        <div id="tab-content-spesifikasi" class="hidden space-y-4">
            <h3 class="font-serif font-bold text-xl text-[#234638]">Detail & Spesifikasi Produk</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="p-4 bg-[#F8F5EF] rounded-xl flex justify-between">
                    <span class="text-gray-500">Judul Buku</span>
                    <span class="font-bold text-gray-900 text-right"><?= e($book['title']) ?></span>
                </div>
                <div class="p-4 bg-[#F8F5EF] rounded-xl flex justify-between">
                    <span class="text-gray-500">Penulis</span>
                    <span class="font-bold text-gray-900"><?= e($book['author']) ?></span>
                </div>
                <div class="p-4 bg-[#F8F5EF] rounded-xl flex justify-between">
                    <span class="text-gray-500">Penerbit</span>
                    <span class="font-bold text-gray-900"><?= e($book['publisher']) ?></span>
                </div>
                <div class="p-4 bg-[#F8F5EF] rounded-xl flex justify-between">
                    <span class="text-gray-500">Nomor ISBN</span>
                    <span class="font-bold text-gray-900"><?= e($book['isbn']) ?></span>
                </div>
                <div class="p-4 bg-[#F8F5EF] rounded-xl flex justify-between">
                    <span class="text-gray-500">Tahun Terbit</span>
                    <span class="font-bold text-gray-900"><?= e($book['publication_year']) ?></span>
                </div>
                <div class="p-4 bg-[#F8F5EF] rounded-xl flex justify-between">
                    <span class="text-gray-500">Jumlah Halaman</span>
                    <span class="font-bold text-gray-900"><?= e($book['pages']) ?> Halaman</span>
                </div>
                <div class="p-4 bg-[#F8F5EF] rounded-xl flex justify-between">
                    <span class="text-gray-500">Bahasa</span>
                    <span class="font-bold text-gray-900"><?= e($book['language'] ?? 'Bahasa Indonesia') ?></span>
                </div>
                <div class="p-4 bg-[#F8F5EF] rounded-xl flex justify-between">
                    <span class="text-gray-500">Berat Buku</span>
                    <span class="font-bold text-gray-900"><?= e($book['weight_gram'] ?? 350) ?> gram</span>
                </div>
                <div class="p-4 bg-[#F8F5EF] rounded-xl flex justify-between">
                    <span class="text-gray-500">Format Buku</span>
                    <span class="font-bold text-gray-900"><?= e($book['format'] ?? 'Soft Cover') ?></span>
                </div>
                <div class="p-4 bg-[#F8F5EF] rounded-xl flex justify-between">
                    <span class="text-gray-500">Kategori</span>
                    <span class="font-bold text-gray-900"><?= e($book['category_name']) ?></span>
                </div>
            </div>
        </div>

        <!-- Tab 3: Ulasan Pembeli -->
        <div id="tab-content-ulasan" class="hidden space-y-6">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-6 p-6 bg-[#F8F5EF] rounded-2xl border border-[#EAE8E2]">
                <div class="flex items-center gap-6">
                    <div class="text-center">
                        <span class="text-4xl font-extrabold text-[#234638]"><?= number_format($book['rating'] ?? 5.0, 1) ?></span>
                        <div class="flex justify-center text-amber-500 text-sm mt-1">★★★★★</div>
                        <span class="text-[11px] text-gray-500"><?= $book['rating_count'] ?? 0 ?> ulasan</span>
                    </div>
                    <div class="border-l border-gray-200 pl-6 text-xs text-gray-600 hidden sm:block">
                        <p>✓ Ulasan terverifikasi dari pembeli yang menyelesaikan transaksi di MENEMACA.</p>
                        <p>✓ Menilai kualitas cetak, isi buku, dan kepuasan membaca.</p>
                    </div>
                </div>

                <?php if ($canReview): ?>
                    <a href="/pesanan" class="px-5 py-2.5 bg-[#234638] text-white text-xs font-bold rounded-xl shadow hover:bg-[#193328] transition">
                        Beri Ulasan di Pesanan Saya
                    </a>
                <?php endif; ?>
            </div>

            <!-- Review List -->
            <div class="space-y-4">
                <?php if (empty($reviews)): ?>
                    <p class="text-xs text-gray-500 py-6 text-center">Belum ada ulasan untuk buku ini. Jadilah pembeli pertama yang memberikan ulasan!</p>
                <?php else: ?>
                    <?php foreach ($reviews as $rev): ?>
                        <div class="p-5 rounded-2xl border border-[#EAE8E2] space-y-2 bg-white">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img src="<?= e($rev['reviewer_avatar'] ?? '/images/default-avatar.png') ?>" alt="Reviewer" class="w-8 h-8 rounded-full object-cover">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-gray-900"><?= e($rev['reviewer_name']) ?></span>
                                            <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 text-[9px] font-bold rounded-full">Terverifikasi</span>
                                        </div>
                                        <div class="text-amber-500 text-xs">
                                            <?= str_repeat('★', (int)$rev['rating']) ?><?= str_repeat('☆', 5 - (int)$rev['rating']) ?>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-[11px] text-gray-400"><?= date('d M Y', strtotime($rev['created_at'])) ?></span>
                            </div>
                            <p class="text-xs text-gray-700 leading-relaxed pt-1">
                                <?= e($rev['comment']) ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>


    <!-- ======================================================== -->
    <!-- Buku Serupa (Same Category)                              -->
    <!-- ======================================================== -->
    <?php if (!empty($similarBooks)): ?>
        <section class="space-y-6">
            <div class="flex items-center justify-between pb-2 border-b border-[#EAE8E2]">
                <div>
                    <h2 class="text-2xl font-serif font-extrabold text-[#234638]">Buku Serupa</h2>
                    <p class="text-xs text-gray-500">Koleksi lainnya dalam kategori <?= e($book['category_name']) ?></p>
                </div>
                <a href="/katalog?kategori=<?= e($book['category_slug']) ?>" class="text-xs font-bold text-[#234638] hover:underline">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <?php foreach ($similarBooks as $b): ?>
                    <div class="book-card bg-white rounded-2xl border border-[#EAE8E2] p-3 flex flex-col justify-between">
                        <a href="/buku/<?= e($b['slug']) ?>" class="block rounded-xl overflow-hidden aspect-[2/3] bg-gray-100 mb-2">
                            <img src="<?= e($b['cover_image']) ?>" alt="<?= e($b['title']) ?>" class="w-full h-full object-cover">
                        </a>
                        <div>
                            <a href="/buku/<?= e($b['slug']) ?>" class="font-serif font-bold text-xs text-[#292D2B] hover:text-[#234638] line-clamp-2 leading-tight mb-1">
                                <?= e($b['title']) ?>
                            </a>
                            <p class="text-[11px] text-gray-500 truncate mb-1"><?= e($b['author']) ?></p>
                            <span class="text-xs font-bold text-[#234638] block"><?= rupiah($b['price']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>


    <!-- ======================================================== -->
    <!-- Rekomendasi Buku Lainnya                                 -->
    <!-- ======================================================== -->
    <?php if (!empty($recommendedBooks)): ?>
        <section class="space-y-6">
            <div class="flex items-center justify-between pb-2 border-b border-[#EAE8E2]">
                <div>
                    <h2 class="text-2xl font-serif font-extrabold text-[#234638]">Rekomendasi Pilihan</h2>
                    <p class="text-xs text-gray-500">Buku-buku berbobot yang patut Anda baca berikutnya</p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <?php foreach ($recommendedBooks as $b): ?>
                    <div class="book-card bg-white rounded-2xl border border-[#EAE8E2] p-3 flex flex-col justify-between">
                        <a href="/buku/<?= e($b['slug']) ?>" class="block rounded-xl overflow-hidden aspect-[2/3] bg-gray-100 mb-2">
                            <img src="<?= e($b['cover_image']) ?>" alt="<?= e($b['title']) ?>" class="w-full h-full object-cover">
                        </a>
                        <div>
                            <a href="/buku/<?= e($b['slug']) ?>" class="font-serif font-bold text-xs text-[#292D2B] hover:text-[#234638] line-clamp-2 leading-tight mb-1">
                                <?= e($b['title']) ?>
                            </a>
                            <p class="text-[11px] text-gray-500 truncate mb-1"><?= e($b['author']) ?></p>
                            <span class="text-xs font-bold text-[#234638] block"><?= rupiah($b['price']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

</div>


<!-- ============================================================ -->
<!-- STICKY PURCHASE BAR (Gramedia & Prompt Requirement)          -->
<!-- ============================================================ -->
<div id="sticky-purchase-bar" class="sticky-purchase-bar bg-white/95 backdrop-blur-md border-t border-[#EAE8E2] shadow-2xl py-3 px-4 sm:px-8">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
        
        <!-- Left: Book Thumbnail, Title, Author & Price -->
        <div class="flex items-center gap-3 min-w-0">
            <img src="<?= e($book['cover_image']) ?>" alt="<?= e($book['title']) ?>" class="w-10 h-14 object-cover rounded shadow-xs flex-shrink-0">
            <div class="truncate">
                <h4 class="font-serif font-bold text-xs sm:text-sm text-[#234638] truncate"><?= e($book['title']) ?></h4>
                <p class="text-[11px] text-gray-500 truncate"><?= e($book['author']) ?></p>
                <div class="flex items-baseline gap-2">
                    <span class="text-xs sm:text-sm font-extrabold text-[#234638]"><?= rupiah($book['price']) ?></span>
                    <?php if (!empty($book['discount_percent']) && $book['discount_percent'] > 0): ?>
                        <span class="text-[10px] text-gray-400 line-through hidden sm:inline"><?= rupiah($book['normal_price']) ?></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right: Actions Buttons -->
        <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
            <!-- Wishlist Button -->
            <button onclick="toggleWishlist(<?= $book['id'] ?>, this)" class="p-2 sm:px-3 sm:py-2 rounded-xl border border-[#EAE8E2] hover:border-rose-400 text-gray-600 hover:text-rose-600 transition flex items-center gap-1.5 text-xs font-semibold <?= $isWishlisted ? 'text-rose-600' : '' ?>" title="Wishlist">
                <svg class="w-4 h-4" fill="<?= $isWishlisted ? 'currentColor' : 'none' ?>" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                <span class="hidden md:inline">Wishlist</span>
            </button>

            <!-- Add to Cart -->
            <button onclick="addToCart(<?= $book['id'] ?>, parseInt(document.getElementById('purchase-qty').value || 1), this)" class="px-4 py-2 sm:py-2.5 bg-white hover:bg-[#F8F5EF] text-[#234638] font-bold text-xs rounded-xl border-2 border-[#234638] transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <span class="hidden sm:inline">+ Keranjang</span>
            </button>

            <!-- Buy Now Form Submit -->
            <form action="/keranjang/tambah" method="POST" class="inline">
                <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                <input type="hidden" name="quantity" value="1">
                <input type="hidden" name="buy_now" value="1">
                <button type="submit" class="px-5 py-2 sm:py-2.5 bg-[#234638] hover:bg-[#193328] text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <span>Beli Sekarang</span>
                </button>
            </form>
        </div>

    </div>
</div>

<script>
function incrementQty(max) {
    const input = document.getElementById('purchase-qty');
    let val = parseInt(input.value) || 1;
    if (val < max) {
        input.value = val + 1;
    }
}

function decrementQty() {
    const input = document.getElementById('purchase-qty');
    let val = parseInt(input.value) || 1;
    if (val > 1) {
        input.value = val - 1;
    }
}

function switchTab(tab) {
    const tabs = ['deskripsi', 'spesifikasi', 'ulasan'];
    tabs.forEach(t => {
        const btn = document.getElementById(`tab-btn-${t}`);
        const content = document.getElementById(`tab-content-${t}`);
        if (t === tab) {
            btn.className = 'pb-3 text-sm font-bold text-[#234638] border-b-2 border-[#234638] transition focus:outline-none';
            content.classList.remove('hidden');
        } else {
            btn.className = 'pb-3 text-sm font-bold text-gray-400 hover:text-gray-700 border-b-2 border-transparent transition focus:outline-none';
            content.classList.add('hidden');
        }
    });
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
