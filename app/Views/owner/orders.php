<?php
$pageTitle = 'Manajemen Seluruh Pesanan';
ob_start();
?>

<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#234638]">Daftar Pesanan Toko</h2>
            <p class="text-xs text-gray-500">Pantau seluruh siklus pesanan, verifikasi pembayaran, dan pengiriman.</p>
        </div>
        
        <!-- Filter Status Dropdown -->
        <form action="/owner/orders" method="GET" class="flex items-center gap-2">
            <select name="status" onchange="this.form.submit()" class="text-xs bg-white border border-[#EAE8E2] rounded-xl px-3 py-2 font-medium">
                <option value="all" <?= ($filters['status'] === 'all') ? 'selected' : '' ?>>Semua Status</option>
                <option value="Menunggu Pembayaran" <?= ($filters['status'] === 'Menunggu Pembayaran') ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                <option value="Menunggu Verifikasi Admin" <?= ($filters['status'] === 'Menunggu Verifikasi Admin') ? 'selected' : '' ?>>Menunggu Verifikasi Admin</option>
                <option value="Pembayaran Dikonfirmasi" <?= ($filters['status'] === 'Pembayaran Dikonfirmasi') ? 'selected' : '' ?>>Pembayaran Dikonfirmasi</option>
                <option value="Diproses" <?= ($filters['status'] === 'Diproses') ? 'selected' : '' ?>>Diproses</option>
                <option value="Dikemas" <?= ($filters['status'] === 'Dikemas') ? 'selected' : '' ?>>Dikemas</option>
                <option value="Dikirim" <?= ($filters['status'] === 'Dikirim') ? 'selected' : '' ?>>Dikirim</option>
                <option value="Selesai" <?= ($filters['status'] === 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                <option value="Dibatalkan" <?= ($filters['status'] === 'Dibatalkan') ? 'selected' : '' ?>>Dibatalkan</option>
            </select>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-gray-400 font-bold uppercase text-[10px] border-b border-gray-100 pb-2">
                    <th class="py-3 px-3">No. Pesanan</th>
                    <th class="py-3 px-3">Waktu</th>
                    <th class="py-3 px-3">Pelanggan & Kota</th>
                    <th class="py-3 px-3">Metode Bayar</th>
                    <th class="py-3 px-3">Total Belanja</th>
                    <th class="py-3 px-3">Status Saat Ini</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($orders as $ord): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3.5 px-3 font-bold text-gray-900"><?= e($ord['order_number']) ?></td>
                        <td class="py-3.5 px-3 text-gray-400"><?= date('d M Y, H:i', strtotime($ord['created_at'])) ?></td>
                        <td class="py-3.5 px-3">
                            <span class="font-bold text-gray-900 block"><?= e($ord['customer_name']) ?></span>
                            <span class="text-[10px] text-gray-500"><?= e($ord['shipping_city']) ?> (<?= e($ord['shipping_courier']) ?>)</span>
                        </td>
                        <td class="py-3.5 px-3">
                            <span class="px-2 py-0.5 bg-gray-100 text-gray-700 rounded text-[10px] font-semibold"><?= e($ord['payment_channel'] ?? 'BCA') ?></span>
                        </td>
                        <td class="py-3.5 px-3 font-extrabold text-[#234638]"><?= rupiah($ord['total_amount']) ?></td>
                        <td class="py-3.5 px-3"><?= order_status_badge($ord['status']) ?></td>
                        <td class="py-3.5 px-3 text-right">
                            <a href="/pesanan/<?= e($ord['order_number']) ?>" target="_blank" class="px-3 py-1.5 bg-[#F8F5EF] hover:bg-[#234638] text-[#234638] hover:text-white rounded-lg font-bold transition">
                                Detail & Resi
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/owner.php';
?>
