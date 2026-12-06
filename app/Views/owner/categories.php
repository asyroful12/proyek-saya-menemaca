<?php
$pageTitle = 'Manajemen Kategori Buku';
ob_start();
?>

<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#234638]">Kategori Buku</h2>
            <p class="text-xs text-gray-500">Kelola 11 kategori buku utama MENEMACA beserta deskripsi dan status aktif.</p>
        </div>
        <button onclick="document.getElementById('add-cat-modal').classList.remove('hidden')" class="px-5 py-2.5 bg-[#234638] text-white font-bold text-xs rounded-xl shadow hover:bg-[#193328] transition">
            + Tambah Kategori
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($categories as $cat): ?>
            <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between space-y-3">
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-serif font-bold text-base text-[#234638]"><?= e($cat['name']) ?></span>
                        <span class="px-2 py-0.5 bg-[#F8F5EF] text-[#234638] text-[10px] font-bold rounded">
                            <?= $cat['book_count'] ?? 0 ?> buku
                        </span>
                    </div>
                    <p class="text-xs text-gray-500"><?= e($cat['description']) ?></p>
                </div>
                <div class="pt-2 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-400 font-mono">/<?= e($cat['slug']) ?></span>
                    <a href="/katalog?kategori=<?= e($cat['slug']) ?>" target="_blank" class="text-[#234638] font-bold hover:underline">
                        Lihat Buku &rarr;
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div id="add-cat-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-[#EAE8E2] space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-gray-100">
            <h3 class="font-serif font-bold text-lg text-[#234638]">Tambah Kategori Baru</h3>
            <button onclick="document.getElementById('add-cat-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 font-bold">✕</button>
        </div>

        <form action="/owner/categories/tambah" method="POST" class="space-y-3 text-xs">
            <?= csrf_field() ?>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Nama Kategori *</label>
                <input type="text" name="name" required placeholder="Contoh: Arsitektur" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Deskripsi Singkat</label>
                <textarea name="description" rows="2" placeholder="Deskripsi pemikiran dan buku di kategori ini..." class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl"></textarea>
            </div>
            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="document.getElementById('add-cat-modal').classList.add('hidden')" class="px-4 py-2 border rounded-xl font-bold text-gray-600">Batal</button>
                <button type="submit" class="px-5 py-2 bg-[#234638] text-white font-bold rounded-xl shadow hover:bg-[#193328]">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/owner.php';
?>
