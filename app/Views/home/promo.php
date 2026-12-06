<?php
$pageTitle = 'Promo & Voucher Spesial';
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-12">
    <div>
        <h1 class="text-3xl font-serif font-extrabold text-[#234638]">Promo & Voucher Belanja</h1>
        <p class="text-sm text-gray-500">Gunakan voucher diskon berikut saat checkout untuk mendapatkan potongan harga eksklusif</p>
    </div>

    <!-- Active Voucher Codes Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php foreach ($promotions as $promo): ?>
            <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs flex flex-col justify-between space-y-4 relative overflow-hidden">
                <div class="absolute -right-6 -bottom-6 text-7xl font-bold text-gray-50 select-none pointer-events-none">
                    %
                </div>
                <div class="space-y-2 relative z-10">
                    <span class="px-2.5 py-1 bg-[#234638]/10 text-[#234638] text-[10px] font-bold rounded-full uppercase">Kupon Aktif</span>
                    <h3 class="font-serif font-bold text-lg text-gray-900"><?= e($promo['title']) ?></h3>
                    <p class="text-xs text-gray-600"><?= e($promo['description']) ?></p>
                    <p class="text-[11px] text-gray-400">Min. Belanja: <?= rupiah($promo['min_spend']) ?></p>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between relative z-10">
                    <span class="font-mono font-bold text-sm text-[#234638] bg-[#F8F5EF] px-3 py-1.5 rounded-xl border border-[#EAE8E2]"><?= e($promo['code']) ?></span>
                    <button onclick="copyToClipboard('<?= e($promo['code']) ?>', 'Kode kupon disalin!')" class="px-4 py-2 bg-[#234638] text-white text-xs font-bold rounded-xl hover:bg-[#193328] transition">
                        Salin Kode
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Discounted Books -->
    <div class="space-y-6">
        <h2 class="text-2xl font-serif font-extrabold text-[#234638]">Buku Pilihan Diskon Spesial</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            <?php foreach ($discountedBooks as $book): ?>
                <?php include __DIR__ . '/../books/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
