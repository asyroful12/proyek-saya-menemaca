<?php
$pageTitle = 'Toko Buku Online Terkurasi';
ob_start();
?>

<div class="space-y-16 py-6 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <!-- ======================================================== -->
    <!-- 1. AUTOMATIC HERO SLIDER                                 -->
    <!-- ======================================================== -->
    <section aria-label="Sorotan MENEMACA">
        <div id="hero-slider" class="hero" tabindex="0" role="region" aria-roledescription="carousel" aria-label="Banner promosi">
            <div class="hero-track">
                <?php foreach ($heroSlides as $idx => $slide): ?>
                    <div class="hero-slide theme-<?= e($slide['theme']) ?><?= $idx === 0 ? ' is-active' : '' ?>" role="group" aria-roledescription="slide" aria-label="<?= $idx + 1 ?> dari <?= count($heroSlides) ?>">
                        <div class="hero-orb"></div>
                        <div class="hero-dots"></div>
                        <div class="hero-ring" style="width:520px;height:520px;right:-140px;bottom:-200px"></div>
                        <div class="hero-ring" style="width:320px;height:320px;left:-110px;top:-120px"></div>

                        <!-- Teks -->
                        <div class="relative z-10 w-full max-w-7xl mx-auto px-7 sm:px-14 pt-14 pb-28 md:py-16">
                            <div class="max-w-xl space-y-5 text-white">
                                <span class="reveal inline-flex items-center gap-2 px-3.5 py-1.5 bg-white/10 border border-white/25 text-[#E8CD8A] text-[11px] font-bold rounded-full uppercase tracking-[.16em] backdrop-blur-sm" style="--d:0">
                                    <span class="hero-badge-dot w-2 h-2 rounded-full bg-[#E8CD8A]"></span>
                                    <?= e($slide['badge']) ?>
                                </span>
                                <h2 class="reveal hero-title text-4xl sm:text-5xl lg:text-[3.4rem] font-serif font-extrabold leading-[1.12]" style="--d:1">
                                    <?= e($slide['title']) ?>
                                </h2>
                                <p class="reveal text-sm sm:text-base text-white/75 leading-relaxed max-w-lg" style="--d:2">
                                    <?= e($slide['subtitle']) ?>
                                </p>
                                <div class="reveal pt-3 flex flex-wrap gap-3 items-center" style="--d:3">
                                    <a href="<?= e($slide['cta_link']) ?>" class="group inline-flex items-center gap-2 px-7 py-3.5 bg-gradient-to-b from-[#F6DC92] to-[#C9A24D] hover:from-[#FBE7AC] hover:to-[#D4AE5A] text-[#1b1608] font-bold text-sm rounded-xl shadow-lg shadow-black/25 transition-all duration-200 hover:-translate-y-0.5">
                                        <?= e($slide['cta_text']) ?>
                                        <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                                    </a>
                                    <a href="<?= e($slide['secondary_link']) ?>" class="px-6 py-3.5 bg-white/10 hover:bg-white/20 text-white font-semibold text-sm rounded-xl border border-white/25 transition duration-200 backdrop-blur-sm">
                                        <?= e($slide['secondary_text']) ?>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Sampul buku melayang -->
                        <?php if (!empty($slide['covers'])): ?>
                            <div class="hero-covers" data-parallax aria-hidden="true">
                                <?php foreach (array_slice($slide['covers'], 0, 3) as $ci => $cv): ?>
                                    <img src="<?= e($cv['cover_image']) ?>" alt="" class="hero-cover" style="--i:<?= $ci ?>" loading="<?= $idx === 0 ? 'eager' : 'lazy' ?>">
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($slide['big_badge'])): ?>
                            <div class="hero-badge-big" aria-hidden="true">
                                <span class="text-[10px] font-bold tracking-widest uppercase leading-none">Hingga</span>
                                <span class="font-serif font-extrabold text-4xl leading-none mt-0.5"><?= e($slide['big_badge']) ?></span>
                                <span class="text-[10px] font-bold tracking-widest uppercase leading-none mt-0.5">Diskon</span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Kontrol: counter + progress | panah + jeda -->
            <div class="hero-controls">
                <div class="flex items-center gap-4">
                    <span id="slider-counter" class="hero-counter" aria-hidden="true">01 / <?= str_pad((string) count($heroSlides), 2, '0', STR_PAD_LEFT) ?></span>
                    <div id="slider-dots" class="flex items-center gap-2" role="tablist" aria-label="Pilih slide"></div>
                </div>
                <div class="flex items-center gap-2">
                    <button id="slider-toggle" type="button" class="hero-btn" aria-label="Jeda slide otomatis">
                        <svg data-icon-pause class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
                        <svg data-icon-play class="w-4 h-4 hidden" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5.5v13a1 1 0 001.5.86l11-6.5a1 1 0 000-1.72l-11-6.5A1 1 0 008 5.5z"/></svg>
                    </button>
                    <button id="slider-prev" type="button" class="hero-btn" aria-label="Slide sebelumnya">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button id="slider-next" type="button" class="hero-btn" aria-label="Slide berikutnya">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
            <div class="sr-only" aria-live="polite" id="slider-live"></div>
        </div>

        <!-- Kartu keunggulan -->
        <div class="hero-perks">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-px bg-[#EAE8E2] rounded-2xl overflow-hidden shadow-xl border border-[#EAE8E2]">
                <?php
                $perks = [
                    ['📚', number_format($totalBooks, 0, ',', '.') . '+ Judul', 'Koleksi buku terkurasi'],
                    ['🗂️', $totalGenres . ' Genre', 'Dari filsafat hingga sains'],
                    ['🚚', 'Seluruh Indonesia', 'Pengiriman ke pelosok negeri'],
                    ['🔒', 'Pembayaran Aman', 'Transfer, QRIS & COD'],
                ];
                foreach ($perks as $pk): ?>
                    <div class="bg-white px-4 py-4 flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-[#F8F5EF] flex items-center justify-center text-lg flex-shrink-0"><?= $pk[0] ?></span>
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-[#234638] leading-tight truncate"><?= e($pk[1]) ?></div>
                            <div class="text-[11px] text-gray-500 truncate"><?= e($pk[2]) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- 2. KATEGORI BUKU (11 Categories Multi-Grid)              -->
    <!-- ======================================================== -->
    <section id="kategori" class="space-y-6">
        <div class="flex items-center justify-between pb-2 border-b border-[#EAE8E2]">
            <div>
                <h2 class="text-2xl sm:text-3xl font-serif font-extrabold text-[#234638]">Kategori Buku</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Jelajahi beragam genre dan pemikiran terkurasi</p>
            </div>
            <a href="/katalog" class="text-xs sm:text-sm font-bold text-[#234638] hover:underline flex items-center gap-1">
                Semua Kategori &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 sm:gap-4">
            <?php 
            $featuredCategoryCovers = [
                'filsafat'         => ['cover' => '/images/books/filosofi-teras.svg', 'title' => 'Filosofi Teras'],
                'psikologi'        => ['cover' => '/images/books/grit-kekuatan-passion-dan-kegigihan.svg', 'title' => 'Grit'],
                'novel'            => ['cover' => '/images/books/1984.svg', 'title' => '1984'],
                'agama'            => ['cover' => '/images/books/tafsir-al-misbah.svg', 'title' => 'Tafsir Al-Misbah'],
                'sejarah'          => ['cover' => '/images/books/habis-gelap-terbitlah-terang.svg', 'title' => 'Habis Gelap Terbitlah Terang'],
                'pendidikan'       => ['cover' => '/images/books/the-psychology-of-the-child.svg', 'title' => 'The Psychology of the Child'],
                'self-development' => ['cover' => '/images/books/the-daily-stoic.svg', 'title' => 'The Daily Stoic'],
                'bisnis'           => ['cover' => '/images/books/the-e-myth-revisited.svg', 'title' => 'The E-Myth Revisited'],
                'teknologi'        => ['cover' => '/images/books/learning-php-mysql-javascript.svg', 'title' => 'Learning PHP, MySQL & JS'],
                'sastra'           => ['cover' => '/images/books/hujan-bulan-juni.svg', 'title' => 'Hujan Bulan Juni'],
                'sains'            => ['cover' => '/images/books/the-universe-in-a-nutshell.svg', 'title' => 'The Universe in a Nutshell'],
            ];
            foreach ($categories as $cat): 
                $cSlug = $cat['slug'] ?? '';
                $cCover = $featuredCategoryCovers[$cSlug]['cover'] ?? ($cat['sample_cover'] ?? '/images/logo-mark.svg');
                $cTitle = $featuredCategoryCovers[$cSlug]['title'] ?? ($cat['sample_title'] ?? $cat['name']);
            ?>
                <a href="/katalog?kategori=<?= e($cat['slug']) ?>" class="group p-4 bg-white rounded-2xl border border-[#EAE8E2] hover:border-[#234638] hover:shadow-lg transition-all duration-200 flex flex-col items-center text-center">
                    <div class="w-14 h-20 rounded-lg overflow-hidden shadow-xs ring-1 ring-black/5 mb-3 group-hover:scale-105 transition-transform duration-200 bg-gray-50 flex items-center justify-center">
                        <img src="<?= e($cCover) ?>" alt="<?= e($cTitle) ?>" class="w-full h-full object-cover">
                    </div>
                    <span class="text-xs font-bold text-[#292D2B] group-hover:text-[#234638] block"><?= e($cat['name']) ?></span>
                    <span class="text-[10px] text-gray-500 block mt-1"><?= $cat['book_count'] ?? 0 ?> buku</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- 3. PROMOTIONAL BANNER SECTION                             -->
    <!-- ======================================================== -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="p-8 rounded-3xl bg-gradient-to-br from-[#234638] to-[#193328] text-white flex flex-col justify-between shadow-xl relative overflow-hidden">
            <div class="relative z-10 space-y-3">
                <span class="px-3 py-1 bg-[#A8B7A0] text-[#193328] text-[10px] font-extrabold rounded-full uppercase tracking-wider">Promo Khusus</span>
                <h3 class="text-2xl font-serif font-bold text-white leading-tight">Diskon 20% Koleksi Filsafat & Sastra</h3>
                <p class="text-xs text-gray-300 max-w-sm">Gunakan kupon saat checkout untuk mendapatkan potongan instan tanpa ribet.</p>
                <div class="inline-flex items-center gap-2 bg-white/10 px-3 py-1.5 rounded-xl border border-white/20 text-xs">
                    <span>Kode:</span>
                    <strong class="text-[#A8B7A0] tracking-wider">MENEMACAHEMAT</strong>
                    <button onclick="copyToClipboard('MENEMACAHEMAT')" class="text-white hover:text-[#A8B7A0] text-[11px] underline ml-2">Salin</button>
                </div>
            </div>
            <div class="mt-6 relative z-10">
                <a href="/katalog?discount_only=1" class="inline-block px-5 py-2.5 bg-white text-[#234638] font-bold text-xs rounded-xl shadow hover:bg-gray-100 transition">
                    Belanja Diskon &rarr;
                </a>
            </div>
        </div>

        <div class="p-8 rounded-3xl bg-gradient-to-br from-[#A8B7A0] to-[#788870] text-[#193328] flex flex-col justify-between shadow-xl relative overflow-hidden">
            <div class="relative z-10 space-y-3">
                <span class="px-3 py-1 bg-[#193328] text-white text-[10px] font-extrabold rounded-full uppercase tracking-wider">Bebas Ongkir</span>
                <h3 class="text-2xl font-serif font-bold text-[#193328] leading-tight">Gratis Ongkir ke Seluruh Indonesia</h3>
                <p class="text-xs text-[#292D2B] max-w-sm">Nikmati subsidi ongkos kirim flat Rp 15.000 dengan minimal belanja Rp 150.000.</p>
                <div class="inline-flex items-center gap-2 bg-white/40 px-3 py-1.5 rounded-xl border border-black/10 text-xs">
                    <span>Kode:</span>
                    <strong class="text-[#193328] tracking-wider">GRATISONGKIR</strong>
                    <button onclick="copyToClipboard('GRATISONGKIR')" class="text-[#193328] hover:underline text-[11px] font-bold ml-2">Salin</button>
                </div>
            </div>
            <div class="mt-6 relative z-10">
                <a href="/katalog" class="inline-block px-5 py-2.5 bg-[#193328] text-white font-bold text-xs rounded-xl shadow hover:bg-[#234638] transition">
                    Lihat Koleksi Buku &rarr;
                </a>
            </div>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- 4. SECTION 1: PRODUK TERLARIS (Gramedia-Style Cards)      -->
    <!-- ======================================================== -->
    <section class="space-y-6">
        <div class="flex items-center justify-between pb-2 border-b border-[#EAE8E2]">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold">★</div>
                <div>
                    <h2 class="text-2xl font-serif font-extrabold text-[#234638]">Produk Terlaris</h2>
                    <p class="text-xs text-gray-500">Buku-buku paling dicari dan dibaca minggu ini</p>
                </div>
            </div>
            <a href="/katalog?sort=terpopuler" class="text-xs sm:text-sm font-bold text-[#234638] hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php foreach ($bestsellers as $book): ?>
                <?php include __DIR__ . '/../books/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- 5. SECTION 2: BUKU TERBARU                                -->
    <!-- ======================================================== -->
    <section class="space-y-6">
        <div class="flex items-center justify-between pb-2 border-b border-[#EAE8E2]">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center font-bold">NEW</div>
                <div>
                    <h2 class="text-2xl font-serif font-extrabold text-[#234638]">Buku Terbaru</h2>
                    <p class="text-xs text-gray-500">Rilisan teranyar dari penulis dan pemikir kenamaan</p>
                </div>
            </div>
            <a href="/katalog?sort=terbaru" class="text-xs sm:text-sm font-bold text-[#234638] hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php foreach ($newArrivals as $book): ?>
                <?php include __DIR__ . '/../books/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- 6. SECTION 3: REKOMENDASI MENEMACA                       -->
    <!-- ======================================================== -->
    <section class="space-y-6">
        <div class="flex items-center justify-between pb-2 border-b border-[#EAE8E2]">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#234638]/10 text-[#234638] flex items-center justify-center font-bold">✦</div>
                <div>
                    <h2 class="text-2xl font-serif font-extrabold text-[#234638]">Rekomendasi MENEMACA</h2>
                    <p class="text-xs text-gray-500">Pilihan redaksi untuk memperdalam sudut pandang dan perenungan</p>
                </div>
            </div>
            <a href="/katalog" class="text-xs sm:text-sm font-bold text-[#234638] hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php foreach ($recommendations as $book): ?>
                <?php include __DIR__ . '/../books/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- 7. SECTION 4: BUKU PILIHAN                                -->
    <!-- ======================================================== -->
    <section class="space-y-6">
        <div class="flex items-center justify-between pb-2 border-b border-[#EAE8E2]">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center font-bold">♥</div>
                <div>
                    <h2 class="text-2xl font-serif font-extrabold text-[#234638]">Buku Pilihan</h2>
                    <p class="text-xs text-gray-500">Buku-buku berbobot tinggi dengan rating 4.8+ dari para pembaca</p>
                </div>
            </div>
            <a href="/katalog?sort=rating" class="text-xs sm:text-sm font-bold text-[#234638] hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php foreach ($featuredBooks as $book): ?>
                <?php include __DIR__ . '/../books/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>


    <!-- ======================================================== -->
    <!-- 8. SECTION 5: PROMO SPESIAL                               -->
    <!-- ======================================================== -->
    <section class="space-y-6">
        <div class="flex items-center justify-between pb-2 border-b border-[#EAE8E2]">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-rose-600 text-white flex items-center justify-center font-bold text-xs">%</div>
                <div>
                    <h2 class="text-2xl font-serif font-extrabold text-[#234638]">Promo Spesial</h2>
                    <p class="text-xs text-gray-500">Potongan harga menarik untuk koleksi terbaik</p>
                </div>
            </div>
            <a href="/katalog?discount_only=1" class="text-xs sm:text-sm font-bold text-[#234638] hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php foreach ($specialPromotions as $book): ?>
                <?php include __DIR__ . '/../books/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>

</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
