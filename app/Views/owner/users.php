<?php
$pageTitle = 'Manajemen Pengguna (Pelanggan)';
ob_start();
?>

<div class="space-y-8">
    <div>
        <h2 class="text-xl font-serif font-bold text-[#234638]">Daftar Pelanggan Terdaftar</h2>
        <p class="text-xs text-gray-500">Pantau profil pelanggan, jumlah transaksi, total kontribusi belanja, dan status akun.</p>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-gray-400 font-bold uppercase text-[10px] border-b border-gray-100 pb-2">
                    <th class="py-3 px-3">Nama Pelanggan</th>
                    <th class="py-3 px-3">Email</th>
                    <th class="py-3 px-3">Telepon</th>
                    <th class="py-3 px-3">Total Pesanan</th>
                    <th class="py-3 px-3">Total Belanja</th>
                    <th class="py-3 px-3">Status Akun</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($customers as $cust): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3.5 px-3">
                            <div class="flex items-center gap-3">
                                <img src="<?= e($cust['avatar'] ?? '/images/default-avatar.png') ?>" alt="Avatar" class="w-8 h-8 rounded-full object-cover">
                                <span class="font-bold text-gray-900"><?= e($cust['name']) ?></span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 text-gray-600"><?= e($cust['email']) ?></td>
                        <td class="py-3.5 px-3 text-gray-600"><?= e($cust['phone'] ?? '-') ?></td>
                        <td class="py-3.5 px-3">
                            <span class="font-bold text-gray-800"><?= $cust['total_orders'] ?> pesanan</span>
                        </td>
                        <td class="py-3.5 px-3 font-extrabold text-[#234638]"><?= rupiah($cust['total_spend']) ?></td>
                        <td class="py-3.5 px-3">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold <?= $cust['status'] === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' ?>">
                                <?= strtoupper($cust['status']) ?>
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-right">
                            <a href="/owner/users/status/<?= $cust['id'] ?>" onclick="return confirm('Ubah status aktif/nonaktif untuk pelanggan ini?')" class="<?= $cust['status'] === 'active' ? 'text-rose-600' : 'text-emerald-600' ?> font-bold hover:underline">
                                <?= $cust['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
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
