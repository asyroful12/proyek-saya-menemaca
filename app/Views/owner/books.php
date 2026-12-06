<?php
$pageTitle = 'Manajemen Seluruh Produk';
ob_start();
?>

<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#234638]">Katalog Produk Toko</h2>
            <p class="text-xs text-gray-500">Pemilik dapat memantau seluruh inventaris, status aktif, dan harga jual buku.</p>
        </div>
        <a href="/admin/books/create" class="px-5 py-2.5 bg-[#234638] text-white font-bold text-xs rounded-xl shadow hover:bg-[#193328] transition flex items-center gap-2">
            <span>+ Tambah Judul Buku Baru</span>
        </a>
    </div>

    <!-- Books Table -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-gray-400 font-bold uppercase text-[10px] border-b border-gray-100 pb-2">
                    <th class="py-3 px-3">Buku & Penulis</th>
                    <th class="py-3 px-3">Kategori</th>
                    <th class="py-3 px-3">Harga Normal</th>
                    <th class="py-3 px-3">Harga Jual</th>
                    <th class="py-3 px-3">Diskon</th>
                    <th class="py-3 px-3">Stok</th>
                    <th class="py-3 px-3">Terjual</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($books as $b): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3.5 px-3">
                            <div class="flex items-center gap-3">
                                <img src="<?= e($b['cover_image']) ?>" alt="Cover" class="w-10 h-14 object-cover rounded shadow-xs flex-shrink-0">
                                <div class="min-w-0">
                                    <a href="/buku/<?= e($b['slug']) ?>" target="_blank" class="font-bold text-gray-900 hover:text-[#234638] block truncate max-w-xs">
                                        <?= e($b['title']) ?>
                                    </a>
                                    <span class="text-[11px] text-gray-500 block"><?= e($b['author']) ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 font-semibold text-[#234638]"><?= e($b['category_name']) ?></td>
                        <td class="py-3.5 px-3 text-gray-500"><?= rupiah($b['normal_price']) ?></td>
                        <td class="py-3.5 px-3 font-extrabold text-[#234638]"><?= rupiah($b['price']) ?></td>
                        <td class="py-3.5 px-3">
                            <?php if ($b['discount_percent'] > 0): ?>
                                <span class="px-2 py-0.5 bg-rose-100 text-rose-800 rounded font-bold text-[10px]">-<?= $b['discount_percent'] ?>%</span>
                            <?php else: ?>
                                <span class="text-gray-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3.5 px-3">
                            <span class="font-bold <?= $b['stock'] <= 20 ? 'text-rose-600' : 'text-gray-900' ?>">
                                <?= $b['stock'] ?>
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-gray-600"><?= $b['sold_count'] ?></td>
                        <td class="py-3.5 px-3 text-right space-x-2">
                            <a href="/admin/books/edit/<?= $b['id'] ?>" class="text-[#234638] font-bold hover:underline">Edit</a>
                            <a href="/buku/<?= e($b['slug']) ?>" target="_blank" class="text-blue-600 font-bold hover:underline">Lihat</a>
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
