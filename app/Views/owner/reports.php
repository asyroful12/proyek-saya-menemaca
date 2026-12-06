<?php
$pageTitle = 'Laporan Penjualan & Keuangan';
ob_start();
$avgOrderValue = $completedCount > 0 ? ($totalIncome / $completedCount) : 0;
?>

<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#234638]">Laporan Keuangan & Penjualan Bisnis</h2>
            <p class="text-xs text-gray-500">Rekapitulasi omzet kotor, pesanan selesai, dan performa keuangan MENEMACA.</p>
        </div>
        
        <button onclick="window.print()" class="px-5 py-2.5 bg-white border border-[#EAE8E2] text-[#234638] font-bold text-xs rounded-xl shadow-xs hover:bg-gray-50 transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            <span>Cetak Laporan</span>
        </button>
    </div>

    <!-- Date Range Filter Form -->
    <div class="bg-white p-6 rounded-3xl border border-[#EAE8E2] shadow-xs">
        <form action="/owner/reports" method="GET" class="flex flex-col sm:flex-row items-end gap-4 text-xs">
            <div>
                <label class="block font-bold text-gray-700 mb-1">Dari Tanggal:</label>
                <input type="date" name="date_from" value="<?= e($dateFrom) ?>" class="p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-medium">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Sampai Tanggal:</label>
                <input type="date" name="date_to" value="<?= e($dateTo) ?>" class="p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-medium">
            </div>
            <button type="submit" class="px-5 py-2.5 bg-[#234638] text-white font-bold rounded-xl shadow hover:bg-[#193328] transition">
                Tampilkan Laporan
            </button>
        </form>
    </div>

    <!-- Report Metric Highlights -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="p-6 bg-white rounded-3xl border border-[#EAE8E2] shadow-xs space-y-1">
            <span class="text-xs text-gray-500 font-bold uppercase tracking-wider block">Total Pendapatan (Omzet Selesai)</span>
            <span class="text-2xl font-extrabold text-[#234638] block"><?= rupiah($totalIncome) ?></span>
            <span class="text-[11px] text-gray-400">Periode <?= date('d M Y', strtotime($dateFrom)) ?> - <?= date('d M Y', strtotime($dateTo)) ?></span>
        </div>

        <div class="p-6 bg-white rounded-3xl border border-[#EAE8E2] shadow-xs space-y-1">
            <span class="text-xs text-gray-500 font-bold uppercase tracking-wider block">Total Transaksi Selesai</span>
            <span class="text-2xl font-extrabold text-gray-900 block"><?= $completedCount ?> pesanan</span>
            <span class="text-[11px] text-gray-400">Dari total <?= count($reportOrders) ?> pesanan tercatat</span>
        </div>

        <div class="p-6 bg-white rounded-3xl border border-[#EAE8E2] shadow-xs space-y-1">
            <span class="text-xs text-gray-500 font-bold uppercase tracking-wider block">Rata-Rata Nilai Pesanan (AOV)</span>
            <span class="text-2xl font-extrabold text-blue-800 block"><?= rupiah($avgOrderValue) ?></span>
            <span class="text-[11px] text-gray-400">Per transaksi yang terselesaikan</span>
        </div>
    </div>

    <!-- Report Table Detail -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs overflow-x-auto">
        <h3 class="font-serif font-bold text-base text-[#234638] pb-3 border-b border-gray-100 mb-4">
            Rincian Transaksi Periode Terpilih
        </h3>

        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-gray-400 font-bold uppercase text-[10px] border-b border-gray-100 pb-2">
                    <th class="py-3 px-3">Tanggal</th>
                    <th class="py-3 px-3">No. Pesanan</th>
                    <th class="py-3 px-3">Pelanggan</th>
                    <th class="py-3 px-3">Metode Bayar</th>
                    <th class="py-3 px-3">Subtotal</th>
                    <th class="py-3 px-3">Ongkos Kirim</th>
                    <th class="py-3 px-3">Total Bersih</th>
                    <th class="py-3 px-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($reportOrders)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-8 text-gray-400">Tidak ada transaksi dalam rentang tanggal ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($reportOrders as $ro): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-3 px-3 text-gray-500"><?= date('d/m/Y H:i', strtotime($ro['created_at'])) ?></td>
                            <td class="py-3 px-3 font-bold text-gray-900"><?= e($ro['order_number']) ?></td>
                            <td class="py-3 px-3 text-gray-700"><?= e($ro['customer_name']) ?></td>
                            <td class="py-3 px-3 text-gray-600"><?= e($ro['payment_method'] ?? 'Transfer') ?></td>
                            <td class="py-3 px-3 text-gray-700"><?= rupiah($ro['subtotal']) ?></td>
                            <td class="py-3 px-3 text-gray-700"><?= rupiah($ro['shipping_cost']) ?></td>
                            <td class="py-3 px-3 font-extrabold text-[#234638]"><?= rupiah($ro['total_amount']) ?></td>
                            <td class="py-3 px-3"><?= order_status_badge($ro['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/owner.php';
?>
