<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | Owner Portal' : 'Owner Portal | MENEMACA' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta name="theme-color" content="#234638">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="bg-[#F4F1EA] text-[#292D2B] font-sans min-h-screen flex">

    <!-- Owner Sidebar -->
    <aside class="w-64 bg-[#193328] text-gray-200 flex flex-col justify-between flex-shrink-0 min-h-screen sticky top-0">
        <div>
            <!-- Brand -->
            <div class="p-6 border-b border-white/10 flex items-center justify-between">
                <a href="/" class="flex items-center gap-3">
                    <img src="/images/logo-mark.svg" alt="Logo MENEMACA" width="36" height="36" class="w-9 h-9 rounded-xl shadow">
                    <div>
                        <span class="font-serif font-bold text-lg text-white block leading-tight">MENEMACA</span>
                        <span class="text-[10px] text-[#A8B7A0] font-bold tracking-widest uppercase block">Owner Portal</span>
                    </div>
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1 text-xs font-semibold">
                <?php
                $currentUri = $_SERVER['REQUEST_URI'] ?? '/';
                $navItems = [
                    ['href' => '/owner/dashboard', 'label' => 'Dashboard', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                    ['href' => '/owner/admins', 'label' => 'Manajemen Admin', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                    ['href' => '/owner/users', 'label' => 'Manajemen Pengguna', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
                    ['href' => '/owner/books', 'label' => 'Manajemen Produk', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                    ['href' => '/owner/categories', 'label' => 'Manajemen Kategori', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
                    ['href' => '/owner/stock', 'label' => 'Manajemen Stok', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                    ['href' => '/owner/orders', 'label' => 'Manajemen Pesanan', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'],
                    ['href' => '/owner/reports', 'label' => 'Laporan Penjualan & Keuangan', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    ['href' => '/owner/database', 'label' => 'Manajemen Database', 'icon' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4'],
                    ['href' => '/owner/settings', 'label' => 'Pengaturan Website', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                    ['href' => '/owner/profile', 'label' => 'Profil Saya', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z']
                ];
                foreach ($navItems as $item):
                    $isActive = str_starts_with($currentUri, $item['href']);
                ?>
                    <a href="<?= $item['href'] ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition duration-150 <?= $isActive ? 'bg-[#234638] text-white font-bold shadow-sm' : 'hover:bg-white/5 text-gray-300 hover:text-white' ?>">
                        <svg class="w-4 h-4 flex-shrink-0 <?= $isActive ? 'text-[#A8B7A0]' : 'text-gray-400' ?>" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $item['icon'] ?>"></path>
                        </svg>
                        <span class="truncate"><?= $item['label'] ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>

        <!-- Footer / Logout -->
        <div class="p-4 border-t border-white/10 space-y-2">
            <a href="/" target="_blank" class="flex items-center gap-2 px-3 py-2 text-xs text-[#A8B7A0] hover:text-white hover:bg-white/5 rounded-xl transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span>Buka Toko (Storefront)</span>
            </a>
            <form action="/logout" method="POST" class="contents"><?= csrf_field() ?><button type="submit" class="flex items-center gap-2 px-3 py-2 text-xs text-rose-400 hover:text-rose-300 hover:bg-rose-950/30 rounded-xl transition font-semibold w-full text-left cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span>Keluar (Logout)</span>
            </button></form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-grow flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="bg-white border-b border-[#EAE8E2] px-8 py-4 flex items-center justify-between sticky top-0 z-30 shadow-xs">
            <div>
                <h1 class="text-xl font-serif font-bold text-[#234638]"><?= $pageTitle ?? 'Owner Dashboard' ?></h1>
                <p class="text-xs text-gray-500">Akses penuh pengelolaan ekosistem MENEMACA.</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3 pl-4 border-l border-gray-200">
                    <img src="<?= e($_SESSION['user']['avatar'] ?? '') ?>" alt="Avatar" class="w-9 h-9 rounded-full object-cover border border-gray-200">
                    <div>
                        <span class="text-xs font-bold text-gray-800 block"><?= e($_SESSION['user']['name']) ?></span>
                        <span class="text-[10px] text-[#234638] font-bold block">Pemilik Toko</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Alert -->
        <div class="p-6 pb-0">
            <?php if ($success = get_flash('success')): ?>
                <div class="p-4 mb-4 text-xs font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-xl">
                    ✓ <?= e($success) ?>
                </div>
            <?php endif; ?>
            <?php if ($error = get_flash('error')): ?>
                <div class="p-4 mb-4 text-xs font-semibold text-rose-800 bg-rose-50 border border-rose-200 rounded-xl">
                    ✕ <?= e($error) ?>
                </div>
            <?php endif; ?>
            <?php if ($info = get_flash('info')): ?>
                <div class="p-4 mb-4 text-xs font-semibold text-blue-800 bg-blue-50 border border-blue-200 rounded-xl">
                    ℹ <?= e($info) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Content -->
        <main class="p-6 flex-grow">
            <?= $content ?? '' ?>
        </main>
    </div>

</body>
</html>
