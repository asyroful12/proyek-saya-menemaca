<?php
$pageTitle = 'Buku Alamat Saya';
ob_start();
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-serif font-extrabold text-[#234638]">Buku Alamat Pengiriman</h1>
        <p class="text-xs sm:text-sm text-gray-500">Kelola daftar alamat tujuan agar proses checkout semakin cepat</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Sidebar Navigation -->
        <div class="bg-white p-6 rounded-3xl border border-[#EAE8E2] space-y-4 shadow-xs h-fit">
            <nav class="space-y-1 text-xs font-semibold">
                <a href="/profil" class="block px-3 py-2 text-gray-700 hover:bg-[#F8F5EF] rounded-xl">Profil Saya</a>
                <a href="/alamat" class="block px-3 py-2 bg-[#234638] text-white rounded-xl">Buku Alamat</a>
                <a href="/pesanan" class="block px-3 py-2 text-gray-700 hover:bg-[#F8F5EF] rounded-xl">Pesanan Saya</a>
                <a href="/wishlist" class="block px-3 py-2 text-gray-700 hover:bg-[#F8F5EF] rounded-xl">Wishlist Saya</a>
            </nav>
        </div>

        <!-- Address List & Add Form -->
        <div class="md:col-span-2 space-y-6">
            <!-- Add Form Modal / Box -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EAE8E2] shadow-xs space-y-4">
                <h2 class="font-serif font-bold text-lg text-[#234638] pb-2 border-b border-gray-100">Tambah Alamat Baru</h2>
                <form action="/alamat/tambah" method="POST" class="space-y-3 text-xs">
                    <?= csrf_field() ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Label Alamat (cth: Rumah, Kantor)</label>
                            <input type="text" name="label" value="Rumah" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Nama Penerima *</label>
                            <input type="text" name="recipient_name" required value="<?= e($_SESSION['user']['name']) ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Nomor Telepon *</label>
                            <input type="tel" name="phone_number" required value="<?= e($_SESSION['user']['phone'] ?? '') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Kota / Kabupaten *</label>
                            <input type="text" name="city" required placeholder="Jakarta Selatan" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Kecamatan *</label>
                            <input type="text" name="district" required placeholder="Kebayoran Baru" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Kode Pos *</label>
                            <input type="text" name="postal_code" required placeholder="12140" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Alamat Lengkap *</label>
                        <textarea name="street_address" rows="2" required placeholder="Nama jalan, nomor rumah, RT/RW..." class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl"></textarea>
                    </div>
                    <label class="flex items-center gap-2 cursor-pointer text-gray-700">
                        <input type="checkbox" name="is_primary" value="1" class="rounded text-[#234638]">
                        <span>Jadikan sebagai alamat utama</span>
                    </label>
                    <button type="submit" class="px-5 py-2.5 bg-[#234638] text-white font-bold rounded-xl shadow hover:bg-[#193328] transition">
                        Simpan Alamat
                    </button>
                </form>
            </div>

            <!-- Existing Addresses -->
            <div class="space-y-3">
                <?php foreach ($addresses as $addr): ?>
                    <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex items-start justify-between gap-4 text-xs">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-gray-900 text-sm"><?= e($addr['recipient_name']) ?></span>
                                <span class="px-2 py-0.5 bg-gray-100 text-gray-700 rounded text-[10px] font-semibold"><?= e($addr['label']) ?></span>
                                <?php if ($addr['is_primary']): ?>
                                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 rounded text-[10px] font-bold">Utama</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-gray-500"><?= e($addr['phone_number']) ?></p>
                            <p class="text-gray-700"><?= e($addr['street_address']) ?></p>
                            <p class="text-gray-700"><?= e($addr['district']) ?>, <?= e($addr['city']) ?> <?= e($addr['postal_code']) ?></p>
                        </div>
                        <a href="/alamat/hapus/<?= $addr['id'] ?>" onclick="return confirm('Hapus alamat ini?')" class="text-rose-600 hover:underline font-semibold">
                            Hapus
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
