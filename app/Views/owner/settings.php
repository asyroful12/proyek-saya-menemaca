<?php
$pageTitle = 'Pengaturan Toko & Website';
$qrisUrl = $qrisImageUrl ?? \App\Models\Setting::getQrisImage();
$isDefaultQris = ($qrisUrl === '/images/qris-menemaca.png');
ob_start();
?>

<div class="max-w-4xl space-y-8">
    <div>
        <h2 class="text-xl font-serif font-bold text-[#234638]">Pengaturan Toko & Informasi Bisnis</h2>
        <p class="text-xs text-gray-500">Konfigurasi nama toko, kontak layanan, kode QRIS resmi toko, serta rekening bank tujuan transfer.</p>
    </div>

    <form action="/owner/settings" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-8 text-xs">
        <?= csrf_field() ?>

        <!-- 1. Identitas Toko -->
        <div class="space-y-4">
            <h3 class="font-serif font-bold text-base text-[#234638] pb-2 border-b border-gray-100">Identitas Toko Buku</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nama Brand / Toko</label>
                    <input type="text" name="site_title" value="<?= e($settings['site_title'] ?? 'MENEMACA') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-bold">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Tagline Utama</label>
                    <input type="text" name="site_tagline" value="<?= e($settings['site_tagline'] ?? 'Temukan Makna di Setiap Halaman') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
            </div>
        </div>

        <!-- 2. Kontak & Lokasi -->
        <div class="space-y-4">
            <h3 class="font-serif font-bold text-base text-[#234638] pb-2 border-b border-gray-100">Kontak & Lokasi</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Email Layanan</label>
                    <input type="email" name="store_email" value="<?= e($settings['store_email'] ?? 'halo@menemaca.com') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Telepon / WhatsApp CS</label>
                    <input type="text" name="store_phone" value="<?= e($settings['store_phone'] ?? '+62 812-3456-7890') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-bold text-gray-700 mb-1">Alamat Kantor / Gudang Toko</label>
                    <input type="text" name="store_address" value="<?= e($settings['store_address'] ?? 'Jl. Literasi Bangsa No. 45, Jakarta Selatan 12190') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
            </div>
        </div>

        <!-- 3. Pengaturan Kode QRIS Toko -->
        <div class="space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-gray-100">
                <div>
                    <h3 class="font-serif font-bold text-base text-[#234638]">Kode QRIS Toko (Pembayaran Non-Tunai)</h3>
                    <p class="text-[11px] text-gray-500">Unggah gambar QRIS resmi toko agar dapat dipindai pembeli via GoPay, OVO, DANA, ShopeePay, LinkAja &amp; M-Banking.</p>
                </div>
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold <?= $isDefaultQris ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' ?>">
                    <?= $isDefaultQris ? 'Placeholder Default' : 'QRIS Kustom Aktif' ?>
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                <!-- Preview QRIS -->
                <div class="md:col-span-5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-2xl p-4 flex flex-col items-center text-center space-y-3">
                    <img id="qris-preview-img" src="<?= e($qrisUrl) ?>?v=<?= time() ?>" alt="Preview QRIS Toko" class="w-48 max-w-full rounded-xl shadow-md border border-white bg-white object-contain">
                    <span class="text-[11px] text-gray-500">Tampilan QRIS saat ini di halaman pembeli</span>
                </div>

                <!-- Form Upload & Pengaturan QRIS -->
                <div class="md:col-span-7 space-y-4">
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Nama Merchant Tertera di QRIS</label>
                        <input type="text" name="qris_merchant_name" value="<?= e($settings['qris_merchant_name'] ?? 'PT Menemaca Literasi Nusantara') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-semibold">
                    </div>

                    <div>
                        <label class="block font-bold text-gray-700 mb-1.5">Unggah Gambar QRIS Baru (JPG / PNG / WEBP, maks. 3 MB)</label>
                        <input type="file" name="store_qris_image" id="store_qris_image" accept="image/jpeg,image/png,image/webp"
                               onchange="previewQrisUpload(this)"
                               class="w-full p-2 bg-[#F8F5EF] border border-dashed border-[#234638]/40 rounded-xl file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#234638] file:text-white hover:file:bg-[#193328] cursor-pointer">
                        <p class="text-[11px] text-gray-400 mt-1">Biarkan kosong jika tidak ingin mengubah gambar QRIS saat ini.</p>
                    </div>

                    <div class="flex flex-wrap gap-4 pt-1">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="qris_enabled" value="1" <?= ($settings['qris_enabled'] ?? '1') === '1' ? 'checked' : '' ?> class="rounded text-[#234638] focus:ring-0">
                            <span class="font-bold text-gray-700">Aktifkan Pembayaran Scan QRIS</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="cod_enabled" value="1" <?= ($settings['cod_enabled'] ?? '1') === '1' ? 'checked' : '' ?> class="rounded text-[#234638] focus:ring-0">
                            <span class="font-bold text-gray-700">Aktifkan Pembayaran COD</span>
                        </label>
                    </div>

                    <?php if (!$isDefaultQris): ?>
                        <label class="inline-flex items-center gap-2 cursor-pointer text-rose-700 pt-1">
                            <input type="checkbox" name="reset_qris" value="1" class="rounded text-rose-600 focus:ring-0">
                            <span class="font-semibold">Kembalikan ke QRIS Placeholder Default</span>
                        </label>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 4. Rekening Transfer Resmi -->
        <div class="space-y-4">
            <h3 class="font-serif font-bold text-base text-[#234638] pb-2 border-b border-gray-100">Rekening Transfer Bank Resmi</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Bank Central Asia (BCA)</label>
                    <input type="text" name="bank_bca" value="<?= e($settings['bank_bca'] ?? '8040-1234-5678') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Bank Mandiri</label>
                    <input type="text" name="bank_mandiri" value="<?= e($settings['bank_mandiri'] ?? '1370-0987-6543') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Bank Rakyat Indonesia (BRI)</label>
                    <input type="text" name="bank_bri" value="<?= e($settings['bank_bri'] ?? '0206-0100-2345') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Bank Negara Indonesia (BNI)</label>
                    <input type="text" name="bank_bni" value="<?= e($settings['bank_bni'] ?? '0123-4567-890') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-[#234638] text-white font-bold rounded-xl shadow hover:bg-[#193328] transition cursor-pointer">
                Simpan Konfigurasi
            </button>
        </div>
    </form>
</div>

<script>
function previewQrisUpload(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('qris-preview-img').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/owner.php';
?>
