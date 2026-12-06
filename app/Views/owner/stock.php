<?php
$pageTitle = 'Manajemen Stok Buku';
ob_start();
?>

<div class="space-y-8">
    <div>
        <h2 class="text-xl font-serif font-bold text-[#234638]">Manajemen Stok & Inventaris</h2>
        <p class="text-xs text-gray-500">Pantau ketersediaan buku dan lakukan restock cepat untuk buku-buku yang menipis.</p>
    </div>

    <!-- Stock Table -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-gray-400 font-bold uppercase text-[10px] border-b border-gray-100 pb-2">
                    <th class="py-3 px-3">Buku</th>
                    <th class="py-3 px-3">Kategori</th>
                    <th class="py-3 px-3">Sisa Stok</th>
                    <th class="py-3 px-3">Status Stok</th>
                    <th class="py-3 px-3 text-right">Perbarui Stok Cepat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($books as $b): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3.5 px-3">
                            <span class="font-bold text-gray-900 block"><?= e($b['title']) ?></span>
                            <span class="text-[11px] text-gray-500"><?= e($b['author']) ?></span>
                        </td>
                        <td class="py-3.5 px-3 font-semibold text-[#234638]"><?= e($b['category_name']) ?></td>
                        <td class="py-3.5 px-3 font-extrabold text-sm <?= $b['stock'] <= 20 ? 'text-rose-600' : 'text-gray-900' ?>">
                            <?= $b['stock'] ?>
                        </td>
                        <td class="py-3.5 px-3">
                            <?php if ($b['stock'] <= 0): ?>
                                <span class="px-2.5 py-1 bg-rose-100 text-rose-800 rounded-full font-bold text-[10px]">HABIS</span>
                            <?php elseif ($b['stock'] <= 20): ?>
                                <span class="px-2.5 py-1 bg-amber-100 text-amber-800 rounded-full font-bold text-[10px]">MENIPIS (&le;20)</span>
                            <?php else: ?>
                                <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 rounded-full font-bold text-[10px]">AMAN</span>
                            <?php endif; ?>
                        </td>
                        <td class="py-3.5 px-3 text-right">
                            <form action="/owner/stock/update/<?= $b['id'] ?>" method="POST" class="inline-flex items-center gap-2">
                                <input type="number" name="stock" value="<?= $b['stock'] ?>" min="0" class="w-20 px-2 py-1 bg-[#F8F5EF] border border-[#EAE8E2] rounded-lg text-xs font-bold text-center">
                                <button type="submit" class="px-3 py-1 bg-[#234638] text-white rounded-lg text-xs font-bold hover:bg-[#193328] transition">
                                    Simpan
                                </button>
                            </form>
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
