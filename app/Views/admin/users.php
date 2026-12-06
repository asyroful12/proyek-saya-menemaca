<?php
$pageTitle = 'Data Pelanggan Toko';
ob_start();
?>

<div class="space-y-8">
    <div>
        <h2 class="text-xl font-serif font-bold text-[#234638]">Data Pelanggan</h2>
        <p class="text-xs text-gray-500">Daftar pelanggan terdaftar yang bertransaksi di MENEMACA (Akses operasional toko).</p>
    </div>

    <!-- Users Table (Read-Only for Admin) -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-gray-400 font-bold uppercase text-[10px] border-b border-gray-100 pb-2">
                    <th class="py-3 px-3">Nama Pelanggan</th>
                    <th class="py-3 px-3">Email</th>
                    <th class="py-3 px-3">Telepon</th>
                    <th class="py-3 px-3">Total Pesanan</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 px-3">Bergabung Sejak</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($customers as $c): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3.5 px-3">
                            <div class="flex items-center gap-3">
                                <img src="<?= e($c['avatar'] ?? '/images/default-avatar.png') ?>" alt="Avatar" class="w-8 h-8 rounded-full object-cover">
                                <span class="font-bold text-gray-900"><?= e($c['name']) ?></span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 text-gray-600"><?= e($c['email']) ?></td>
                        <td class="py-3.5 px-3 text-gray-600"><?= e($c['phone'] ?? '-') ?></td>
                        <td class="py-3.5 px-3 font-semibold text-gray-800"><?= $c['total_orders'] ?> pesanan</td>
                        <td class="py-3.5 px-3">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold <?= $c['status'] === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' ?>">
                                <?= strtoupper($c['status']) ?>
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-gray-400"><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/admin.php';
?>
