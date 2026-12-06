<?php
/**
 * Layout halaman autentikasi (login / daftar) — dua panel.
 * Variabel: $pageTitle, $content, $panelHeading (opsional), $panelText (opsional)
 */
$authBooks = [];
try { $authBooks = \App\Models\Book::getBestsellers(3); } catch (\Throwable $e) { $authBooks = []; }
$flashError = get_flash('error');
$flashSuccess = get_flash('success');
$flashInfo = get_flash('info');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($pageTitle ?? 'Masuk') ?> | MENEMACA</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <meta name="theme-color" content="#234638">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .auth-bg { background:
            radial-gradient(1200px 600px at 10% -10%, rgba(201,162,77,.18), transparent 60%),
            radial-gradient(900px 600px at 110% 110%, rgba(168,183,160,.28), transparent 55%),
            linear-gradient(160deg, #1d3b2e 0%, #193328 55%, #112219 100%); }
        .auth-dots { background-image: radial-gradient(rgba(248,245,239,.10) 1.2px, transparent 1.2px); background-size: 22px 22px; }
        @keyframes authFloat { 0%,100% { transform: translateY(0) rotate(var(--r,0deg)); } 50% { transform: translateY(-14px) rotate(var(--r,0deg)); } }
        @keyframes authFadeUp { from { opacity:0; transform: translateY(14px); } to { opacity:1; transform:none; } }
        @keyframes authShake { 10%,90% { transform: translateX(-1px); } 20%,80% { transform: translateX(3px); } 30%,50%,70% { transform: translateX(-5px); } 40%,60% { transform: translateX(5px); } }
        @keyframes authSpin { to { transform: rotate(360deg); } }
        .auth-float { animation: authFloat 7s ease-in-out infinite; }
        .auth-fade { animation: authFadeUp .6s cubic-bezier(.2,.8,.2,1) both; }
        .auth-shake { animation: authShake .5s both; }
        .auth-spin { animation: authSpin .8s linear infinite; }
        @media (prefers-reduced-motion: reduce) { .auth-float,.auth-fade,.auth-shake { animation: none; } }
    </style>
</head>
<body class="bg-[#F8F5EF] text-[#292D2B] min-h-screen">
<div class="min-h-screen grid lg:grid-cols-[1.05fr_1fr]">

    <!-- ============ PANEL KIRI: BRAND ============ -->
    <aside class="auth-bg relative hidden lg:flex flex-col justify-between p-12 text-white overflow-hidden">
        <div class="auth-dots absolute inset-0"></div>
        <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full border border-white/10"></div>
        <div class="absolute -bottom-32 -left-20 w-96 h-96 rounded-full border border-white/10"></div>

        <a href="/" class="relative z-10 flex items-center gap-3 w-fit group">
            <img src="/images/logo-mark.svg" alt="Logo MENEMACA" width="52" height="52" class="w-13 h-13 rounded-2xl shadow-xl group-hover:rotate-3 transition" style="width:52px;height:52px">
            <div>
                <span class="font-serif font-extrabold text-2xl tracking-wide block leading-none">MENEMACA</span>
                <span class="text-[10px] tracking-[.25em] uppercase text-[#A8B7A0] font-semibold">Toko Buku Online</span>
            </div>
        </a>

        <div class="relative z-10 space-y-8">
            <div class="space-y-4 max-w-md">
                <h2 class="font-serif font-extrabold text-4xl xl:text-5xl leading-tight"><?= $panelHeading ?? 'Temukan Makna<br>di Setiap <span class="italic text-[#E8CD8A]">Halaman.</span>' ?></h2>
                <p class="text-sm text-gray-300 leading-relaxed"><?= e($panelText ?? 'Masuk untuk menyimpan wishlist, melacak pesanan, dan menemukan bacaan yang menuntun rasa ingin tahu Anda.') ?></p>
            </div>

            <?php if ($authBooks): ?>
            <div class="relative h-56 max-w-md">
                <?php $rot = [-10, 0, 10]; $lft = [0, 28, 56]; $top = [22, 0, 30]; ?>
                <?php foreach (array_slice($authBooks, 0, 3) as $i => $b): ?>
                    <img src="<?= e($b['cover_image']) ?>" alt="<?= e($b['title']) ?>"
                         class="auth-float absolute h-48 w-32 object-cover rounded-lg shadow-2xl ring-1 ring-white/20"
                         style="--r:<?= $rot[$i] ?>deg; left:<?= $lft[$i] ?>%; top:<?= $top[$i] ?>px; animation-delay:<?= $i * 1.2 ?>s; z-index:<?= $i ?>">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <ul class="relative z-10 grid grid-cols-3 gap-3 text-[11px] text-gray-300">
            <li class="flex items-center gap-2"><span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center">🔒</span> Kata sandi terenkripsi</li>
            <li class="flex items-center gap-2"><span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center">🛡️</span> Anti peretasan massal</li>
            <li class="flex items-center gap-2"><span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center">⏱️</span> Sesi berakhir otomatis</li>
        </ul>
    </aside>

    <!-- ============ PANEL KANAN: FORM ============ -->
    <main class="flex items-center justify-center px-5 py-10 sm:px-10">
        <div class="w-full max-w-md auth-fade">
            <!-- Logo mobile -->
            <a href="/" class="lg:hidden flex items-center justify-center gap-3 mb-8">
                <img src="/images/logo-mark.svg" alt="Logo MENEMACA" width="44" height="44" class="rounded-xl shadow-md" style="width:44px;height:44px">
                <span class="font-serif font-extrabold text-2xl text-[#234638]">MENEMACA</span>
            </a>

            <?php if ($flashError): ?>
                <div role="alert" class="auth-shake mb-5 flex gap-3 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs leading-relaxed">
                    <svg class="w-5 h-5 flex-shrink-0 mt-px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
                    <span><?= e($flashError) ?></span>
                </div>
            <?php endif; ?>
            <?php if ($flashSuccess): ?>
                <div role="status" class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs"><?= e($flashSuccess) ?></div>
            <?php endif; ?>
            <?php if ($flashInfo): ?>
                <div role="status" class="mb-5 p-3.5 rounded-xl bg-sky-50 border border-sky-200 text-sky-800 text-xs"><?= e($flashInfo) ?></div>
            <?php endif; ?>

            <?= $content ?>

            <p class="mt-8 text-center text-[11px] text-gray-400">
                <a href="/" class="hover:text-[#234638] transition">&larr; Kembali ke beranda</a>
                <span class="mx-2">•</span> &copy; <?= date('Y') ?> MENEMACA
            </p>
        </div>
    </main>
</div>
<script src="/js/auth.js"></script>
</body>
</html>
