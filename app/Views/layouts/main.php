<?php
use App\Models\Category;
use App\Models\Setting;

$navCategories = Category::getAllActive();
$siteTitle = Setting::get('site_title', 'MENEMACA');
$siteTagline = Setting::get('site_tagline', 'Temukan Makna di Setiap Halaman');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' . e($siteTitle) : e($siteTitle) . ' — ' . e($siteTagline) ?></title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom Styles -->
        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta name="theme-color" content="#234638">
    <link rel="stylesheet" href="/css/style.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: {
                            DEFAULT: '#234638',
                            dark: '#193328',
                            light: '#2d5a49'
                        },
                        cream: {
                            DEFAULT: '#F8F5EF',
                            light: '#FDFAF5',
                            dark: '#EDE8DE'
                        },
                        sage: {
                            DEFAULT: '#A8B7A0',
                            light: '#C2CEC0'
                        },
                        warmgray: {
                            DEFAULT: '#EAE8E2',
                            dark: '#D4D1C8'
                        },
                        charcoal: {
                            DEFAULT: '#292D2B',
                            light: '#4A504D'
                        }
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                        sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F8F5EF] text-[#292D2B] min-h-screen flex flex-col font-sans selection:bg-[#234638] selection:text-white">

    <!-- Top Notice Bar -->
    <div class="bg-[#193328] text-white text-xs py-2 px-4 border-b border-[#234638]">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-2 text-gray-200">
                <span class="inline-block w-2 h-2 rounded-full bg-[#A8B7A0] animate-pulse"></span>
                <span><strong>MENEMACA</strong> &mdash; <em><?= e($siteTagline) ?></em></span>
            </div>
            <div class="flex items-center gap-5 text-gray-300 text-[11px]">
                <a href="/promo" class="hover:text-white transition flex items-center gap-1 font-medium text-[#A8B7A0]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    Voucher Diskon 20%: <strong>MENEMACAHEMAT</strong>
                </a>
                <span class="hidden md:inline text-gray-600">|</span>
                <span class="hidden md:inline">CS: +62 812-3456-7890</span>
                <?php if (is_owner()): ?>
                    <a href="/owner/dashboard" class="px-2 py-0.5 bg-[#A8B7A0] text-[#193328] font-bold rounded">Portal Owner</a>
                <?php elseif (is_admin()): ?>
                    <a href="/admin/dashboard" class="px-2 py-0.5 bg-[#A8B7A0] text-[#193328] font-bold rounded">Portal Admin</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="bg-white/95 backdrop-blur-md sticky top-0 z-40 shadow-sm border-b border-[#EAE8E2]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4 md:gap-8">
                
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3 group flex-shrink-0">
                    <img src="/images/logo-mark.svg" alt="Logo MENEMACA" width="44" height="44" class="w-11 h-11 rounded-xl shadow-md group-hover:scale-105 group-hover:rotate-3 transition-transform duration-200">
                    <div>
                        <span class="text-2xl font-serif font-extrabold tracking-tight text-[#234638] block leading-none">MENEMACA</span>
                        <span class="text-[10px] text-gray-500 font-medium tracking-wider uppercase block mt-1">Toko Buku Online</span>
                    </div>
                </a>

                <!-- Mega Menu: Kategori & Navigation Links (Desktop) -->
                <nav class="hidden lg:flex items-center gap-6">
                    <a href="/" class="text-sm font-semibold text-[#292D2B] hover:text-[#234638] transition">Beranda</a>
                    
                    <!-- Mega Menu Dropdown -->
                    <div class="relative mega-menu-trigger group py-5">
                        <button class="flex items-center gap-1.5 text-sm font-semibold text-[#292D2B] group-hover:text-[#234638] transition focus:outline-none">
                            <span>Kategori</span>
                            <svg class="w-4 h-4 text-gray-400 group-hover:text-[#234638] transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        
                        <!-- Mega Menu Panel -->
                        <div class="mega-menu absolute left-1/2 -translate-x-1/2 top-full w-[780px] bg-white rounded-2xl shadow-2xl border border-[#EAE8E2] p-6 z-50">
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
                            ?>
                            <div class="grid grid-cols-3 gap-6">
                                <div class="col-span-2">
                                    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                                        <h3 class="font-serif font-bold text-base text-[#234638]">Jelajahi Berdasarkan Kategori</h3>
                                        <a href="/katalog" class="text-xs font-semibold text-[#234638] hover:underline">Semua Kategori &rarr;</a>
                                    </div>
                                    <div class="grid grid-cols-2 gap-2.5">
                                        <?php foreach ($navCategories as $cat): 
                                            $cSlug = $cat['slug'] ?? '';
                                            $cCover = $featuredCategoryCovers[$cSlug]['cover'] ?? ($cat['sample_cover'] ?? '/images/logo-mark.svg');
                                            $cTitle = $featuredCategoryCovers[$cSlug]['title'] ?? ($cat['sample_title'] ?? $cat['name']);
                                        ?>
                                            <a href="/katalog?kategori=<?= e($cat['slug']) ?>" class="flex items-center gap-3 p-2 rounded-xl hover:bg-[#F8F5EF] transition duration-150 group/item">
                                                <div class="w-8 h-11 rounded shadow-xs overflow-hidden bg-gray-100 ring-1 ring-black/5 flex-shrink-0 group-hover/item:scale-105 transition-transform duration-150">
                                                    <img src="<?= e($cCover) ?>" alt="<?= e($cTitle) ?>" class="w-full h-full object-cover">
                                                </div>
                                                <div class="min-w-0">
                                                    <span class="text-xs font-bold text-gray-800 block group-hover/item:text-[#234638] truncate"><?= e($cat['name']) ?></span>
                                                    <span class="text-[10px] text-gray-500 block"><?= $cat['book_count'] ?? 0 ?> buku tersedia</span>
                                                </div>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="col-span-1 bg-[#F8F5EF] p-5 rounded-xl flex flex-col justify-between border border-[#EAE8E2]">
                                    <div>
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="px-2.5 py-1 bg-[#234638] text-white text-[10px] font-bold rounded-full uppercase tracking-wider">Rekomendasi</span>
                                            <span class="text-[10px] text-amber-800 font-bold bg-amber-100 px-2 py-0.5 rounded-full">★ Best Seller</span>
                                        </div>

                                        <!-- Gambar Sampul Buku Sesuai Judul yang Tertera (Filosofi Teras) -->
                                        <div class="mb-3.5 flex justify-center">
                                            <a href="/buku/filosofi-teras" class="group/cover block relative">
                                                <img src="/images/books/filosofi-teras.svg" 
                                                     alt="Cover Buku Filosofi Teras" 
                                                     class="w-24 h-36 object-cover rounded-lg shadow-md ring-1 ring-black/10 group-hover/cover:scale-105 transition-transform duration-200">
                                            </a>
                                        </div>

                                        <h4 class="font-serif font-bold text-sm text-[#234638] mb-1">Filosofi Teras</h4>
                                        <p class="text-xs text-gray-600 mb-2 leading-relaxed">Panduan Stoikisme praktis menghadapi kecemasan hidup.</p>
                                        <span class="text-sm font-extrabold text-[#234638] block mb-3">Rp 83.300</span>
                                    </div>
                                    <a href="/buku/filosofi-teras" class="w-full text-center py-2 bg-[#234638] hover:bg-[#193328] text-white rounded-lg text-xs font-bold transition shadow-xs">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="/katalog" class="text-sm font-semibold text-[#292D2B] hover:text-[#234638] transition">Katalog Buku</a>
                    <a href="/promo" class="text-sm font-semibold text-[#292D2B] hover:text-[#234638] transition flex items-center gap-1">
                        <span>Promo</span>
                        <span class="px-1.5 py-0.2 bg-rose-500 text-white text-[9px] font-extrabold rounded-full">HOT</span>
                    </a>
                    <a href="/blog" class="text-sm font-semibold text-[#292D2B] hover:text-[#234638] transition">Blog</a>
                </nav>

                <!-- Search Bar (Live Suggestion) -->
                <div class="flex-grow max-w-md hidden md:block search-container relative">
                    <form action="/katalog" method="GET" class="relative">
                        <input type="text" name="q" placeholder="Cari judul buku, penulis, ISBN, atau penerbit..." 
                               value="<?= e($_GET['q'] ?? '') ?>"
                               class="live-search-input w-full pl-10 pr-4 py-2.5 text-xs bg-[#F8F5EF] border border-[#EAE8E2] rounded-full focus:outline-none focus:border-[#234638] focus:bg-white transition duration-200">
                        <div class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </form>
                </div>

                <!-- Right Action Icons: Wishlist, Cart, Account -->
                <div class="flex items-center gap-2 sm:gap-4">
                    
                    <!-- Wishlist -->
                    <a href="/wishlist" class="relative p-2.5 rounded-full hover:bg-[#F8F5EF] text-gray-700 hover:text-[#234638] transition" title="Wishlist">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <span class="wishlist-badge-count absolute top-1 right-1 w-5 h-5 bg-[#A8B7A0] text-[#193328] font-extrabold text-[10px] rounded-full flex items-center justify-center border-2 border-white shadow-sm hidden">0</span>
                    </a>

                    <!-- Shopping Cart -->
                    <a href="/keranjang" class="relative p-2.5 rounded-full hover:bg-[#F8F5EF] text-gray-700 hover:text-[#234638] transition" title="Keranjang Belanja">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                        <span class="cart-badge-count absolute top-1 right-1 w-5 h-5 bg-[#234638] text-white font-extrabold text-[10px] rounded-full flex items-center justify-center border-2 border-white shadow-sm hidden">0</span>
                    </a>

                    <!-- Account Dropdown -->
                    <?php if (is_logged_in()): ?>
                        <div class="relative group py-2">
                            <button class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full border border-[#EAE8E2] hover:border-[#234638] bg-white transition duration-200">
                                <img src="<?= e($_SESSION['user']['avatar'] ?? '/images/default-avatar.png') ?>" alt="Avatar" class="w-7 h-7 rounded-full object-cover">
                                <span class="text-xs font-semibold text-gray-800 max-w-[100px] truncate hidden sm:inline"><?= e($_SESSION['user']['name']) ?></span>
                                <svg class="w-3.5 h-3.5 text-gray-400 group-hover:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>

                            <!-- User Menu Dropdown -->
                            <div class="absolute right-0 top-full mt-1 w-56 bg-white rounded-2xl shadow-xl border border-[#EAE8E2] py-2 hidden group-hover:block z-50">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-xs font-bold text-[#234638] truncate"><?= e($_SESSION['user']['name']) ?></p>
                                    <p class="text-[11px] text-gray-500 truncate"><?= e($_SESSION['user']['email']) ?></p>
                                    <span class="inline-block mt-1 px-2 py-0.5 text-[9px] font-bold rounded bg-gray-100 text-gray-700 uppercase">
                                        <?= e($_SESSION['user']['role_display'] ?? $_SESSION['user']['role_name']) ?>
                                    </span>
                                </div>

                                <?php if (is_owner()): ?>
                                    <a href="/owner/dashboard" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-[#234638] hover:bg-[#F8F5EF] transition">
                                        <svg class="w-4 h-4 text-[#234638]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                        Dashboard Pemilik
                                    </a>
                                <?php elseif (is_admin()): ?>
                                    <a href="/admin/dashboard" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-semibold text-[#234638] hover:bg-[#F8F5EF] transition">
                                        <svg class="w-4 h-4 text-[#234638]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                                        Dashboard Admin
                                    </a>
                                <?php endif; ?>

                                <a href="/pesanan" class="flex items-center gap-2.5 px-4 py-2 text-xs text-gray-700 hover:bg-[#F8F5EF] transition">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                    Pesanan Saya
                                </a>
                                <a href="/wishlist" class="flex items-center gap-2.5 px-4 py-2 text-xs text-gray-700 hover:bg-[#F8F5EF] transition">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    Wishlist Saya
                                </a>
                                <a href="/profil" class="flex items-center gap-2.5 px-4 py-2 text-xs text-gray-700 hover:bg-[#F8F5EF] transition">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    Profil Saya
                                </a>
                                <a href="/alamat" class="flex items-center gap-2.5 px-4 py-2 text-xs text-gray-700 hover:bg-[#F8F5EF] transition">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    Alamat Saya
                                </a>

                                <div class="border-t border-gray-100 my-1"></div>
                                <form action="/logout" method="POST" class="contents"><?= csrf_field() ?><button type="submit" class="flex items-center gap-2.5 px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 transition w-full text-left cursor-pointer">
                                    <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Keluar
                                </button></form>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="flex items-center gap-2">
                            <a href="/login" class="px-4 py-2 text-xs font-semibold text-[#234638] hover:text-[#193328] hover:bg-[#F8F5EF] rounded-xl transition">
                                Masuk
                            </a>
                            <a href="/register" class="px-4 py-2 text-xs font-semibold bg-[#234638] hover:bg-[#193328] text-white rounded-xl shadow-sm transition">
                                Daftar
                            </a>
                        </div>
                    <?php endif; ?>

                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" class="p-2 lg:hidden text-gray-700 rounded-lg hover:bg-gray-100" aria-label="Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                </div>

            </div>
        </div>

        <!-- Mobile Search (Small Screen Only) -->
        <div class="px-4 pb-3 md:hidden search-container relative">
            <form action="/katalog" method="GET">
                <input type="text" name="q" placeholder="Cari buku atau penulis..." 
                       value="<?= e($_GET['q'] ?? '') ?>"
                       class="live-search-input w-full pl-9 pr-3 py-2 text-xs bg-[#F8F5EF] border border-[#EAE8E2] rounded-full focus:outline-none focus:border-[#234638]">
                <div class="absolute left-7 top-1/2 -translate-y-1/2 -mt-1.5 text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </form>
        </div>
    </header>

    <!-- Mobile Drawer Menu -->
    <div id="mobile-menu" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm hidden lg:hidden">
        <div class="fixed top-0 bottom-0 left-0 w-4/5 max-w-sm bg-white shadow-2xl p-6 flex flex-col justify-between overflow-y-auto">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-[#234638] flex items-center justify-center text-white">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <span class="font-serif font-bold text-lg text-[#234638]">MENEMACA</span>
                    </div>
                    <button id="close-mobile-menu" class="p-1.5 text-gray-400 hover:text-gray-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <nav class="space-y-1">
                    <a href="/" class="block px-3 py-2 text-sm font-semibold text-gray-800 rounded-lg hover:bg-[#F8F5EF]">Beranda</a>
                    <a href="/katalog" class="block px-3 py-2 text-sm font-semibold text-gray-800 rounded-lg hover:bg-[#F8F5EF]">Katalog Buku</a>
                    <a href="/promo" class="block px-3 py-2 text-sm font-semibold text-gray-800 rounded-lg hover:bg-[#F8F5EF]">Promo Spesial</a>
                    <a href="/blog" class="block px-3 py-2 text-sm font-semibold text-gray-800 rounded-lg hover:bg-[#F8F5EF]">Blog & Artikel</a>
                    
                    <div class="pt-4 pb-2">
                        <p class="px-3 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Kategori Pilihan</p>
                    </div>
                    <div class="grid grid-cols-2 gap-1 px-1">
                        <?php foreach ($navCategories as $cat): ?>
                            <a href="/katalog?kategori=<?= e($cat['slug']) ?>" class="px-2.5 py-1.5 text-xs text-gray-600 hover:text-[#234638] rounded hover:bg-[#F8F5EF]">
                                <?= e($cat['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </nav>
            </div>

            <div class="border-t border-gray-100 pt-4 mt-6">
                <?php if (is_logged_in()): ?>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="<?= e($_SESSION['user']['avatar'] ?? '/images/default-avatar.png') ?>" alt="Avatar" class="w-10 h-10 rounded-full object-cover">
                        <div>
                            <p class="text-xs font-bold text-gray-900"><?= e($_SESSION['user']['name']) ?></p>
                            <p class="text-[11px] text-gray-500"><?= e($_SESSION['user']['email']) ?></p>
                        </div>
                    </div>
                    <a href="/pesanan" class="block py-2 text-xs font-semibold text-gray-700">Pesanan Saya</a>
                    <form action="/logout" method="POST" class="contents"><?= csrf_field() ?><button type="submit" class="block py-2 text-xs font-semibold text-rose-600 w-full text-left cursor-pointer">Keluar</button></form>
                <?php else: ?>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="/login" class="text-center py-2 text-xs font-semibold border border-[#234638] text-[#234638] rounded-xl">Masuk</a>
                        <a href="/register" class="text-center py-2 text-xs font-semibold bg-[#234638] text-white rounded-xl">Daftar</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Flash Messages (Alerts) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        <?php if ($success = get_flash('success')): ?>
            <div class="flex items-center gap-3 p-4 mb-4 text-sm text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-2xl shadow-sm">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <div class="flex-grow font-medium"><?= e($success) ?></div>
            </div>
        <?php endif; ?>

        <?php if ($error = get_flash('error')): ?>
            <div class="flex items-center gap-3 p-4 mb-4 text-sm text-rose-800 bg-rose-50 border border-rose-200 rounded-2xl shadow-sm">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                <div class="flex-grow font-medium"><?= e($error) ?></div>
            </div>
        <?php endif; ?>

        <?php if ($info = get_flash('info')): ?>
            <div class="flex items-center gap-3 p-4 mb-4 text-sm text-blue-800 bg-blue-50 border border-blue-200 rounded-2xl shadow-sm">
                <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div class="flex-grow font-medium"><?= e($info) ?></div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Dynamic Page Content -->
    <main class="flex-grow">
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer class="bg-[#193328] text-gray-300 pt-16 pb-8 border-t border-[#234638] mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-white/10">
                
                <!-- Col 1: Brand Info -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="/images/logo-mark.svg" alt="Logo MENEMACA" width="40" height="40" class="w-10 h-10 rounded-xl shadow">
                        <span class="text-2xl font-serif font-extrabold text-white tracking-wider">MENEMACA</span>
                    </div>
                    <p class="text-sm text-gray-300 leading-relaxed max-w-sm">
                        "Temukan Makna di Setiap Halaman." Toko buku online terkurasi yang menghadirkan bacaan bermutu untuk memperluas pemikiran, merawat nurani, dan menuntun rasa ingin tahu.
                    </p>
                    <div class="text-xs text-gray-400 space-y-1">
                        <p>📍 Jl. Literasi Bangsa No. 45, Jakarta Selatan 12190</p>
                        <p>✉️ halo@menemaca.com | 📞 +62 812-3456-7890</p>
                    </div>
                </div>

                <!-- Col 2: Kategori Buku -->
                <div>
                    <h4 class="text-sm font-serif font-bold text-white uppercase tracking-wider mb-4">Kategori Populer</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="/katalog?kategori=filsafat" class="hover:text-white transition">Filsafat</a></li>
                        <li><a href="/katalog?kategori=psikologi" class="hover:text-white transition">Psikologi</a></li>
                        <li><a href="/katalog?kategori=novel" class="hover:text-white transition">Novel & Sastra</a></li>
                        <li><a href="/katalog?kategori=self-development" class="hover:text-white transition">Self Development</a></li>
                        <li><a href="/katalog?kategori=sejarah" class="hover:text-white transition">Sejarah & Sains</a></li>
                        <li><a href="/katalog?kategori=bisnis" class="hover:text-white transition">Bisnis & Teknologi</a></li>
                    </ul>
                </div>

                <!-- Col 3: Layanan Pelanggan -->
                <div>
                    <h4 class="text-sm font-serif font-bold text-white uppercase tracking-wider mb-4">Bantuan & Layanan</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="/pesanan" class="hover:text-white transition">Lacak Pesanan</a></li>
                        <li><a href="/keranjang" class="hover:text-white transition">Keranjang Belanja</a></li>
                        <li><a href="/wishlist" class="hover:text-white transition">Wishlist</a></li>
                        <li><a href="/promo" class="hover:text-white transition">Informasi Promo</a></li>
                        <li><a href="/blog" class="hover:text-white transition">Ulasan & Artikel Buku</a></li>
                    </ul>
                </div>

                <!-- Col 4: Pembayaran & Kurir -->
                <div>
                    <h4 class="text-sm font-serif font-bold text-white uppercase tracking-wider mb-4">Metode Pembayaran</h4>
                    <div class="flex flex-wrap gap-2 mb-6">
                        <span class="px-2 py-1 bg-white/10 text-white text-[10px] font-bold rounded">BCA</span>
                        <span class="px-2 py-1 bg-white/10 text-white text-[10px] font-bold rounded">MANDIRI</span>
                        <span class="px-2 py-1 bg-white/10 text-white text-[10px] font-bold rounded">BRI</span>
                        <span class="px-2 py-1 bg-white/10 text-white text-[10px] font-bold rounded">BNI</span>
                        <span class="px-2 py-1 bg-white/10 text-white text-[10px] font-bold rounded">GOPAY</span>
                        <span class="px-2 py-1 bg-white/10 text-white text-[10px] font-bold rounded">OVO</span>
                        <span class="px-2 py-1 bg-white/10 text-white text-[10px] font-bold rounded">DANA</span>
                        <span class="px-2 py-1 bg-white/10 text-white text-[10px] font-bold rounded">COD</span>
                    </div>

                    <h4 class="text-sm font-serif font-bold text-white uppercase tracking-wider mb-3">Mitra Logistik</h4>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-2 py-1 bg-white/10 text-gray-300 text-[10px] font-medium rounded">JNE Express</span>
                        <span class="px-2 py-1 bg-white/10 text-gray-300 text-[10px] font-medium rounded">SiCepat</span>
                        <span class="px-2 py-1 bg-white/10 text-gray-300 text-[10px] font-medium rounded">J&T</span>
                        <span class="px-2 py-1 bg-white/10 text-gray-300 text-[10px] font-medium rounded">POS Indonesia</span>
                    </div>
                </div>

            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-400 gap-4">
                <p>&copy; <?= date('Y') ?> MENEMACA. Hak Cipta Dilindungi Undang-Undang. Tugas RPL Toko Buku.</p>
                <div class="flex gap-4">
                    <a href="/login?as=owner" class="text-gray-400 hover:text-white transition">Login Owner</a>
                    <span>•</span>
                    <a href="/login?as=admin" class="text-gray-400 hover:text-white transition">Login Admin</a>
                    <span>•</span>
                    <a href="/login?as=customer" class="text-gray-400 hover:text-white transition">Login Customer</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="/js/app.js"></script>
</body>
</html>
