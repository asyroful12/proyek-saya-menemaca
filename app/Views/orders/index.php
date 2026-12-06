<?php
$pageTitle = 'Pesanan Saya';
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    
    <div>
        <h1 class="text-2xl sm:text-3xl font-serif font-extrabold text-[#234638]">Riwayat Pesanan Saya</h1>
        <p class="text-xs sm:text-sm text-gray-500">Pantau status pengiriman dan riwayat pembelian buku Anda</p>
    </div>

    <!-- Status Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-[#EAE8E2] text-xs">
        <?php 
        $tabs = ['Semua', 'Menunggu Pembayaran', 'Menunggu Verifikasi Admin', 'Pembayaran Dikonfirmasi', 'Diproses', 'Dikemas', 'Dikirim', 'Selesai', 'Dibatalkan'];
        $activeTab = $_GET['status'] ?? 'Semua';
        foreach ($tabs as $tab):
            $isActive = ($activeTab === $tab);
        ?>
            <a href="/pesanan?status=<?= urlencode($tab) ?>" class="px-4 py-2 rounded-xl font-bold whitespace-nowrap transition <?= $isActive ? 'bg-[#234638] text-white shadow-xs' : 'bg-white text-gray-600 hover:bg-gray-100 border border-[#EAE8E2]' ?>">
                <?= e($tab) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Orders List -->
    <?php if (empty($orders)): ?>
        <div class="bg-white p-16 rounded-3xl border border-[#EAE8E2] text-center space-y-4">
            <div class="w-16 h-16 bg-[#F8F5EF] text-[#234638] rounded-full flex items-center justify-center mx-auto text-2xl font-bold">
                📦
            </div>
            <h3 class="font-serif font-bold text-lg text-gray-800">Tidak ada pesanan pada status ini</h3>
            <p class="text-xs text-gray-500 max-w-sm mx-auto">
                Silakan jelajahi katalog buku kami dan lakukan pemesanan buku favorit Anda.
            </p>
            <a href="/katalog" class="inline-block px-6 py-2.5 bg-[#234638] text-white rounded-xl text-xs font-bold">
                Mulai Belanja &rarr;
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($orders as $order): ?>
                <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs space-y-4">
                    <!-- Order Top Info -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-gray-100 text-xs">
                        <div class="flex items-center gap-3">
                            <span class="font-bold text-[#234638]"><?= e($order['order_number']) ?></span>
                            <span class="text-gray-400">&bull;</span>
                            <span class="text-gray-500"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?> WIB</span>
                        </div>
                        <div>
                            <?= order_status_badge($order['status']) ?>
                        </div>
                    </div>

                    <!-- Items Preview -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <?php if (!empty($order['first_item_cover'])): ?>
                                <img src="<?= e($order['first_item_cover']) ?>" alt="Book" class="w-12 h-16 object-cover rounded shadow-xs">
                            <?php endif; ?>
                            <div class="space-y-1">
                                <h4 class="font-serif font-bold text-sm text-gray-900"><?= e($order['first_item_title']) ?></h4>
                                <?php if ($order['item_count'] > 1): ?>
                                    <p class="text-xs text-gray-500">+ <?= $order['item_count'] - 1 ?> buku lainnya</p>
                                <?php endif; ?>
                                <p class="text-xs text-gray-600">Kurir: <?= e($order['shipping_courier']) ?></p>
                            </div>
                        </div>

                        <div class="text-left sm:text-right space-y-1">
                            <span class="text-xs text-gray-500">Total Belanja:</span>
                            <span class="text-base font-extrabold text-[#234638] block"><?= rupiah($order['total_amount']) ?></span>
                        </div>
                    </div>

                    <!-- Action Link -->
                    <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs">
                        <span class="text-gray-500">Penerima: <?= e($order['recipient_name']) ?> (<?= e($order['shipping_city']) ?>)</span>
                        <a href="/pesanan/<?= e($order['order_number']) ?>" class="px-4 py-2 bg-[#F8F5EF] hover:bg-[#234638] text-[#234638] hover:text-white rounded-xl font-bold transition">
                            Lihat Rincian & Lacak Pesanan &rarr;
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
