<?php
$pageTitle = 'Tambah Judul Buku Baru';
ob_start();
?>

<div class="max-w-4xl space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#234638]">Tambah Buku Baru</h2>
            <p class="text-xs text-gray-500">Masukkan spesifikasi lengkap buku sesuai standar katalog toko buku profesional.</p>
        </div>
        <a href="/admin/books" class="text-xs font-bold text-gray-600 hover:text-[#234638]">&larr; Kembali</a>
    </div>

    <form action="/admin/books/tambah" method="POST" class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-6 text-xs">
        <?= csrf_field() ?>

        <!-- Basic Info -->
        <div class="space-y-4">
            <h3 class="font-serif font-bold text-base text-[#234638] pb-2 border-b border-gray-100">Informasi Utama Buku</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block font-bold text-gray-700 mb-1">Judul Buku *</label>
                    <input type="text" name="title" required placeholder="Contoh: Filosofi Teras" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-bold">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Kategori Buku *</label>
                    <select name="category_id" required class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-medium">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nama Penulis *</label>
                    <input type="text" name="author" required placeholder="Contoh: Henry Manampiring" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Penerbit *</label>
                    <input type="text" name="publisher" required placeholder="Penerbit Buku Kompas" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nomor ISBN *</label>
                    <input type="text" name="isbn" required placeholder="978-602-412-518-9" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-mono">
                </div>
            </div>
        </div>

        <!-- Specs & Pricing -->
        <div class="space-y-4">
            <h3 class="font-serif font-bold text-base text-[#234638] pb-2 border-b border-gray-100">Spesifikasi & Harga</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Harga Normal (Rp) *</label>
                    <input type="number" name="normal_price" required placeholder="98000" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-bold">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Diskon (%)</label>
                    <input type="number" name="discount_percent" value="0" min="0" max="90" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Stok Awal *</label>
                    <input type="number" name="stock" required value="20" min="0" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-bold">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Format Buku</label>
                    <select name="format" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-medium">
                        <option value="Soft Cover">Soft Cover</option>
                        <option value="Hard Cover">Hard Cover</option>
                        <option value="E-book">E-book</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Tahun Terbit</label>
                    <input type="number" name="publication_year" value="<?= date('Y') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Jumlah Halaman</label>
                    <input type="number" name="pages" value="280" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Bahasa</label>
                    <input type="text" name="language" value="Bahasa Indonesia" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Berat Buku (gram)</label>
                    <input type="number" name="weight_gram" value="350" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">URL Cover Buku</label>
                    <input type="url" name="cover_image" value="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=600&q=80" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
            </div>
        </div>

        <!-- Description & Badges -->
        <div class="space-y-4">
            <h3 class="font-serif font-bold text-base text-[#234638] pb-2 border-b border-gray-100">Sinopsis & Kategori Tampilan</h3>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Deskripsi Lengkap Buku</label>
                <textarea name="description" rows="4" placeholder="Tuliskan sinopsis lengkap buku di sini..." class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl"></textarea>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_bestseller" value="1" class="rounded text-[#234638]">
                    <span class="font-bold">Best Seller</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_new_arrival" value="1" checked class="rounded text-[#234638]">
                    <span class="font-bold">Buku Baru</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_recommendation" value="1" class="rounded text-[#234638]">
                    <span class="font-bold">Rekomendasi</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" class="rounded text-[#234638]">
                    <span class="font-bold">Buku Pilihan</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
            <a href="/admin/books" class="px-5 py-2.5 border border-gray-300 rounded-xl font-bold text-gray-700">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-[#234638] text-white font-bold rounded-xl shadow hover:bg-[#193328] transition">
                Simpan Buku Baru
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/admin.php';
?>
