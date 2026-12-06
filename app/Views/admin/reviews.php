<?php
$pageTitle = 'Moderasi Ulasan Pembeli';
ob_start();
?>

<div class="space-y-8">
    <div>
        <h2 class="text-xl font-serif font-bold text-[#234638]">Moderasi Ulasan Produk</h2>
        <p class="text-xs text-gray-500">Tinjau ulasan dan testimoni yang masuk dari para pembeli buku.</p>
    </div>

    <!-- Reviews Table -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-gray-400 font-bold uppercase text-[10px] border-b border-gray-100 pb-2">
                    <th class="py-3 px-3">Buku</th>
                    <th class="py-3 px-3">Pembeli</th>
                    <th class="py-3 px-3">Rating</th>
                    <th class="py-3 px-3">Isi Komentar Ulasan</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 px-3 text-right">Moderasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($reviews)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-400">Belum ada ulasan yang perlu dimoderasi.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($reviews as $rev): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-3.5 px-3">
                                <div class="flex items-center gap-3">
                                    <img src="<?= e($rev['book_cover']) ?>" alt="Book" class="w-8 h-12 object-cover rounded shadow-xs flex-shrink-0">
                                    <span class="font-bold text-gray-900 block max-w-xs truncate"><?= e($rev['book_title']) ?></span>
                                </div>
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="font-bold text-gray-900 block"><?= e($rev['reviewer_name']) ?></span>
                                <span class="text-[10px] text-gray-500"><?= e($rev['reviewer_email']) ?></span>
                            </td>
                            <td class="py-3.5 px-3 text-amber-500 font-bold">
                                <?= str_repeat('★', (int)$rev['rating']) ?>
                            </td>
                            <td class="py-3.5 px-3 max-w-sm">
                                <p class="text-gray-700 leading-snug"><?= e($rev['comment']) ?></p>
                                <span class="text-[10px] text-gray-400 block mt-1"><?= date('d/m/Y H:i', strtotime($rev['created_at'])) ?></span>
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold <?= $rev['status'] === 'approved' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' ?>">
                                    <?= strtoupper($rev['status']) ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-right space-x-2">
                                <?php if ($rev['status'] !== 'approved'): ?>
                                    <form action="/admin/reviews/status/<?= $rev['id'] ?>" method="POST" class="inline">
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="text-emerald-600 font-bold hover:underline">Setujui</button>
                                    </form>
                                <?php else: ?>
                                    <form action="/admin/reviews/status/<?= $rev['id'] ?>" method="POST" class="inline">
                                        <input type="hidden" name="status" value="hidden">
                                        <button type="submit" class="text-rose-600 font-bold hover:underline">Sembunyikan</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/admin.php';
?>
