<div class="book-card bg-white rounded-2xl border border-[#EAE8E2] overflow-hidden flex flex-col justify-between p-3.5 sm:p-4 group relative">
    
    <!-- Top Tags & Wishlist Button -->
    <div class="relative mb-3">
        <!-- Badges -->
        <div class="absolute top-2 left-2 z-10 flex flex-col gap-1 items-start">
            <?php if (!empty($book['discount_percent']) && $book['discount_percent'] > 0): ?>
                <span class="px-2 py-0.5 bg-rose-600 text-white text-[10px] font-extrabold rounded-md shadow-xs">
                    -<?= $book['discount_percent'] ?>%
                </span>
            <?php endif; ?>
            <span class="px-2 py-0.5 bg-white/90 backdrop-blur-xs text-[#234638] text-[9px] font-bold rounded-md shadow-xs border border-gray-100">
                <?= e($book['format'] ?? 'Soft Cover') ?>
            </span>
        </div>

        <!-- Quick Wishlist Button -->
        <button onclick="toggleWishlist(<?= $book['id'] ?>, this)" 
                class="absolute top-2 right-2 z-10 w-8 h-8 rounded-full bg-white/90 backdrop-blur-xs text-gray-500 hover:text-rose-500 flex items-center justify-center shadow-xs transition duration-150 focus:outline-none"
                title="Tambah ke Wishlist">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
        </button>

        <!-- Cover Link -->
        <a href="/buku/<?= e($book['slug']) ?>" class="block overflow-hidden rounded-xl bg-[#F8F5EF] aspect-[2/3]">
            <img src="<?= e($book['cover_image']) ?>" 
                 alt="<?= e($book['title']) ?>" 
                 class="book-cover-img w-full h-full object-cover rounded-xl group-hover:scale-105 transition-transform duration-300"
                 loading="lazy">
        </a>
    </div>

    <!-- Book Information -->
    <div class="flex-grow flex flex-col justify-between">
        <div>
            <!-- Category & Author -->
            <div class="flex items-center justify-between text-[11px] text-gray-500 mb-1">
                <span class="text-[#234638] font-semibold truncate"><?= e($book['category_name'] ?? 'Buku') ?></span>
                <?php if (!empty($book['sold_count'])): ?>
                    <span class="text-[10px] text-gray-400">Terjual <?= number_format($book['sold_count'], 0, ',', '.') ?></span>
                <?php endif; ?>
            </div>

            <!-- Title -->
            <a href="/buku/<?= e($book['slug']) ?>" class="block font-serif font-bold text-sm text-[#292D2B] group-hover:text-[#234638] transition line-clamp-2 leading-snug mb-1">
                <?= e($book['title']) ?>
            </a>

            <!-- Author -->
            <p class="text-xs text-gray-500 truncate mb-2">
                <?= e($book['author']) ?>
            </p>
        </div>

        <div>
            <!-- Rating -->
            <div class="flex items-center gap-1.5 mb-2 text-xs">
                <div class="flex items-center text-amber-500">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                </div>
                <span class="font-bold text-gray-800 text-[11px]"><?= number_format($book['rating'] ?? 5.0, 1) ?></span>
                <span class="text-gray-400 text-[10px]">(<?= $book['rating_count'] ?? 0 ?>)</span>
            </div>

            <!-- Price -->
            <div class="flex items-baseline gap-2 mb-3">
                <span class="text-sm sm:text-base font-extrabold text-[#234638]">
                    <?= rupiah($book['price']) ?>
                </span>
                <?php if (!empty($book['discount_percent']) && $book['discount_percent'] > 0): ?>
                    <span class="text-[11px] text-gray-400 line-through">
                        <?= rupiah($book['normal_price']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- Quick Add to Cart Button -->
            <button onclick="addToCart(<?= $book['id'] ?>, 1, this)" 
                    class="w-full py-2 bg-[#F8F5EF] hover:bg-[#234638] text-[#234638] hover:text-white rounded-xl text-xs font-bold border border-[#EAE8E2] hover:border-[#234638] transition duration-200 flex items-center justify-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                <span>+ Keranjang</span>
            </button>
        </div>
    </div>

</div>
