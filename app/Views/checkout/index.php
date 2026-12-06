<?php
$pageTitle = 'Proses Checkout & Pembayaran';
$initialShipping = !empty($isEbookOnly) ? 0 : 15000;
$firstPaymentKey = array_key_first($paymentMethods) ?: 'bank_transfer';
$firstPaymentChannel = $paymentMethods[$firstPaymentKey]['options'][0]['code'] ?? 'BCA';
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    
    <div>
        <h1 class="text-2xl sm:text-3xl font-serif font-extrabold text-[#234638]">Checkout Pesanan</h1>
        <p class="text-xs sm:text-sm text-gray-500">
            <?= !empty($isEbookOnly) ? 'Keranjang berisi E-Book — bebas ongkos kirim! Pilih metode pembayaran Anda.' : 'Lengkapi alamat pengiriman dan pilih metode pembayaran' ?>
        </p>
    </div>

    <form id="checkout-form" action="/checkout/proses" method="POST" onsubmit="return lockSubmitBtn()">
        <?= csrf_field() ?>
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left: Checkout Information Form (8 cols) -->
            <div class="lg:col-span-8 space-y-8">

                <?php if (!empty($isEbookOnly)): ?>
                    <!-- Info E-Book Digital -->
                    <div class="bg-emerald-50 border border-emerald-200 rounded-3xl p-6 flex items-start gap-4 text-xs text-emerald-900">
                        <div class="w-10 h-10 rounded-2xl bg-[#234638] text-white flex items-center justify-center flex-shrink-0 font-bold text-base">
                            📱
                        </div>
                        <div class="space-y-1">
                            <h2 class="font-serif font-bold text-base text-[#234638]">Pengiriman Digital (E-Book)</h2>
                            <p class="text-emerald-800 leading-relaxed">
                                Seluruh produk di keranjang Anda adalah <strong>E-Book digital</strong>. Anda tidak perlu mengisi alamat pengiriman fisik atau membayar ongkos kirim. Tautan unduh e-book akan aktif otomatis setelah pembayaran terverifikasi.
                            </p>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- 1. Alamat Pengiriman -->
                    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-6">
                        <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                            <div class="w-8 h-8 rounded-full bg-[#234638] text-white flex items-center justify-center font-bold text-xs">1</div>
                            <div>
                                <h2 class="font-serif font-bold text-lg text-[#234638]">Alamat Pengiriman</h2>
                                <p class="text-xs text-gray-500">Buku akan dikirimkan ke alamat tujuan ini</p>
                            </div>
                        </div>

                        <?php if (!empty($savedAddresses)): ?>
                            <div class="p-4 bg-[#F8F5EF] rounded-2xl border border-[#EAE8E2] space-y-2">
                                <span class="text-xs font-bold text-gray-700">Gunakan Alamat Tersimpan:</span>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                    <?php foreach ($savedAddresses as $addr): ?>
                                        <label class="p-3 bg-white rounded-xl border border-gray-200 hover:border-[#234638] flex flex-col justify-between cursor-pointer text-xs">
                                            <div>
                                                <div class="flex items-center justify-between mb-1">
                                                    <span class="font-bold text-gray-900"><?= e($addr['recipient_name']) ?></span>
                                                    <input type="radio" name="saved_addr_choice" 
                                                           data-name="<?= e($addr['recipient_name']) ?>"
                                                           data-phone="<?= e($addr['phone_number']) ?>"
                                                           data-street="<?= e($addr['street_address']) ?>"
                                                           data-city="<?= e($addr['city']) ?>"
                                                           data-district="<?= e($addr['district']) ?>"
                                                           data-postal="<?= e($addr['postal_code']) ?>"
                                                           onchange="fillAddress(this)" class="text-[#234638] focus:ring-0">
                                                </div>
                                                <p class="text-gray-500 text-[11px]"><?= e($addr['phone_number']) ?></p>
                                                <p class="text-gray-600 mt-1"><?= e($addr['street_address']) ?>, <?= e($addr['city']) ?></p>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Nama Penerima *</label>
                                <input id="recipient_name" type="text" name="recipient_name" required 
                                       value="<?= e($primaryAddress['recipient_name'] ?? $_SESSION['user']['name'] ?? '') ?>" 
                                       class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638] focus:bg-white transition">
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Nomor Telepon / WhatsApp *</label>
                                <input id="recipient_phone" type="tel" name="recipient_phone" required 
                                       value="<?= e($primaryAddress['phone_number'] ?? $_SESSION['user']['phone'] ?? '') ?>" 
                                       class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638] focus:bg-white transition">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-bold text-gray-700 mb-1">Alamat Lengkap (Jalan, No. Rumah, RT/RW, Patokan) *</label>
                                <textarea id="shipping_address" name="shipping_address" rows="2" required 
                                          class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638] focus:bg-white transition"><?= e($primaryAddress['street_address'] ?? '') ?></textarea>
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Kota / Kabupaten *</label>
                                <input id="shipping_city" type="text" name="shipping_city" required 
                                       value="<?= e($primaryAddress['city'] ?? 'Jakarta Selatan') ?>" 
                                       class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638] focus:bg-white transition">
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Kecamatan *</label>
                                <input id="shipping_district" type="text" name="shipping_district" required 
                                       value="<?= e($primaryAddress['district'] ?? 'Kebayoran Baru') ?>" 
                                       class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638] focus:bg-white transition">
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Kode Pos *</label>
                                <input id="shipping_postal_code" type="text" name="shipping_postal_code" required 
                                       value="<?= e($primaryAddress['postal_code'] ?? '12140') ?>" 
                                       class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638] focus:bg-white transition">
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1">Catatan Pesanan (Opsional)</label>
                                <input type="text" name="notes" placeholder="Contoh: Titipkan di pos satpam" 
                                       class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638] focus:bg-white transition">
                            </div>
                        </div>

                        <label class="flex items-center gap-2 text-xs text-gray-600 cursor-pointer pt-2">
                            <input type="checkbox" name="save_address" value="1" checked class="rounded text-[#234638] focus:ring-0">
                            <span>Simpan alamat ini ke buku alamat saya untuk pesanan berikutnya</span>
                        </label>
                    </div>

                    <!-- 2. Kurir & Pengiriman -->
                    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-4">
                        <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                            <div class="w-8 h-8 rounded-full bg-[#234638] text-white flex items-center justify-center font-bold text-xs">2</div>
                            <div>
                                <h2 class="font-serif font-bold text-lg text-[#234638]">Layanan Pengiriman</h2>
                                <p class="text-xs text-gray-500">Pilih mitra kurir terpercaya untuk mengirimkan paket buku Anda</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <?php foreach ($couriers as $idx => $cour): ?>
                                <label class="p-4 rounded-2xl border border-gray-200 hover:border-[#234638] flex items-center justify-between cursor-pointer transition bg-white has-[:checked]:border-[#234638] has-[:checked]:bg-[#F8F5EF]">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="shipping_courier" value="<?= e($cour['name']) ?>" 
                                               data-cost="<?= $cour['cost'] ?>" 
                                               <?= ($idx === 0) ? 'checked' : '' ?>
                                               onchange="updateShipping(this)" 
                                               class="text-[#234638] focus:ring-0">
                                        <div>
                                            <span class="font-bold text-xs text-gray-900 block"><?= e($cour['name']) ?></span>
                                            <span class="text-[11px] text-gray-500 block"><?= e($cour['service']) ?></span>
                                        </div>
                                    </div>
                                    <span class="font-bold text-xs text-[#234638]"><?= rupiah($cour['cost']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" id="input_shipping_cost" name="shipping_cost" value="15000">
                    </div>
                <?php endif; ?>


                <!-- 3. Metode Pembayaran (Scan QRIS, Transfer Bank, COD) -->
                <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                        <div class="w-8 h-8 rounded-full bg-[#234638] text-white flex items-center justify-center font-bold text-xs">
                            <?= !empty($isEbookOnly) ? '1' : '3' ?>
                        </div>
                        <div>
                            <h2 class="font-serif font-bold text-lg text-[#234638]">Metode Pembayaran</h2>
                            <p class="text-xs text-gray-500">Pilih Scan QRIS untuk semua e-wallet &amp; M-Banking, Transfer Bank, atau COD</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <?php foreach ($paymentMethods as $key => $method): ?>
                            <div class="border <?= $key === 'qris' ? 'border-[#234638]/40 ring-1 ring-[#234638]/10' : 'border-gray-200' ?> rounded-2xl overflow-hidden">
                                <div class="p-4 bg-[#F8F5EF] flex items-center justify-between gap-2">
                                    <div>
                                        <span class="text-xs font-bold text-[#234638] block"><?= e($method['title']) ?></span>
                                        <span class="text-[11px] text-gray-500 block"><?= e($method['description']) ?></span>
                                    </div>
                                    <?php if (!empty($method['badge'])): ?>
                                        <span class="px-2.5 py-1 bg-[#234638] text-white text-[10px] font-bold rounded-full flex-shrink-0">
                                            <?= e($method['badge']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="p-4 grid grid-cols-1 <?= count($method['options']) > 1 ? 'sm:grid-cols-2' : '' ?> gap-3 bg-white">
                                    <?php foreach ($method['options'] as $optIdx => $opt): 
                                        $isChecked = ($key === $firstPaymentKey && $optIdx === 0);
                                    ?>
                                        <label class="p-3.5 border rounded-xl flex items-center gap-3 cursor-pointer hover:border-[#234638] transition has-[:checked]:border-[#234638] has-[:checked]:bg-[#F8F5EF]/70">
                                            <input type="radio" name="payment_channel" value="<?= e($opt['code']) ?>" 
                                                   data-category="<?= e($key) ?>"
                                                   <?= $isChecked ? 'checked' : '' ?>
                                                   onchange="selectPaymentChannel(this)"
                                                   class="text-[#234638] focus:ring-0 flex-shrink-0">
                                            <?php if ($key === 'qris'): ?>
                                                <div class="w-10 h-10 rounded-xl bg-[#234638] text-white flex items-center justify-center flex-shrink-0 shadow-xs">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                                </div>
                                            <?php endif; ?>
                                            <div class="text-xs min-w-0">
                                                <span class="font-bold text-gray-900 block leading-snug"><?= e($opt['name']) ?></span>
                                                <?php if (!empty($opt['account'])): ?>
                                                    <span class="text-[11px] text-gray-500 block mt-0.5"><?= e($opt['account']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <input type="hidden" id="input_payment_category" name="payment_category" value="<?= e($firstPaymentKey) ?>">
                </div>

            </div>


            <!-- Right: Order Summary Sidebar (4 cols) -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-6 sticky top-28">
                <h3 class="font-serif font-bold text-base text-[#234638] pb-3 border-b border-gray-100">
                    Ringkasan Pesanan
                </h3>

                <!-- Purchased Items Brief -->
                <div class="space-y-3 max-h-60 overflow-y-auto pr-1">
                    <?php foreach ($summary['items'] as $item): ?>
                        <div class="flex items-center gap-3 text-xs">
                            <img src="<?= e($item['cover_image']) ?>" alt="<?= e($item['title']) ?>" class="w-10 h-14 object-cover rounded shadow-xs flex-shrink-0">
                            <div class="flex-grow min-w-0">
                                <h4 class="font-semibold text-gray-900 truncate"><?= e($item['title']) ?></h4>
                                <p class="text-gray-500 text-[11px]">
                                    <?= $item['quantity'] ?>x @ <?= rupiah($item['price']) ?>
                                    <?php if (strtolower($item['format'] ?? '') === 'e-book'): ?>
                                        <span class="ml-1 px-1.5 py-0.5 bg-emerald-100 text-emerald-800 rounded text-[9px] font-bold">E-Book</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <span class="font-bold text-[#234638] flex-shrink-0"><?= rupiah($item['item_subtotal']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Promo Coupon Form -->
                <div class="pt-4 border-t border-gray-100 space-y-2">
                    <label class="block text-xs font-bold text-gray-700">Punya Kode Promo?</label>
                    <div class="flex gap-2">
                        <input id="promo-code-input" type="text" name="promo_code" placeholder="MENEMACAHEMAT" class="w-full text-xs px-3 py-2 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl uppercase font-semibold">
                        <button type="button" onclick="applyCoupon()" class="px-4 py-2 bg-[#234638] text-white text-xs font-bold rounded-xl hover:bg-[#193328] transition flex-shrink-0 cursor-pointer">
                            Pakai
                        </button>
                    </div>
                    <p id="promo-feedback" class="text-[11px] hidden font-semibold"></p>
                </div>

                <!-- Price Calculations -->
                <div class="pt-4 border-t border-gray-100 space-y-3 text-xs">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal Produk</span>
                        <span class="font-bold text-gray-900" id="display-subtotal"><?= rupiah($summary['subtotal']) ?></span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Ongkos Kirim</span>
                        <span class="font-bold text-gray-900" id="display-shipping"><?= $initialShipping > 0 ? rupiah($initialShipping) : 'Gratis (E-Book)' ?></span>
                    </div>
                    <div id="row-discount" class="flex justify-between text-emerald-700 hidden">
                        <span>Diskon Voucher</span>
                        <span class="font-bold" id="display-discount">- Rp 0</span>
                    </div>
                </div>

                <!-- Total Amount -->
                <div class="pt-4 border-t border-gray-100">
                    <div class="flex justify-between items-baseline mb-6">
                        <span class="text-sm font-bold text-gray-900">Total Pembayaran</span>
                        <span id="display-total" class="text-2xl font-serif font-extrabold text-[#234638]">
                            <?= rupiah($summary['subtotal'] + $initialShipping) ?>
                        </span>
                    </div>

                    <button type="submit" id="checkout-submit-btn" class="w-full py-4 bg-[#234638] hover:bg-[#193328] text-white font-bold text-sm rounded-xl shadow-xl hover:shadow-2xl transition duration-200 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60">
                        <span id="checkout-btn-label">Buat Pesanan &amp; Lanjut Bayar</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </button>
                </div>

            </div>

        </div>
    </form>

</div>

<script>
let currentSubtotal = <?= (float)$summary['subtotal'] ?>;
let currentShipping = <?= (float)$initialShipping ?>;
let currentDiscount = 0;

function fillAddress(radio) {
    document.getElementById('recipient_name').value = radio.dataset.name;
    document.getElementById('recipient_phone').value = radio.dataset.phone;
    document.getElementById('shipping_address').value = radio.dataset.street;
    document.getElementById('shipping_city').value = radio.dataset.city;
    document.getElementById('shipping_district').value = radio.dataset.district;
    document.getElementById('shipping_postal_code').value = radio.dataset.postal;
}

function updateShipping(radio) {
    currentShipping = parseFloat(radio.dataset.cost) || 15000;
    document.getElementById('input_shipping_cost').value = currentShipping;
    document.getElementById('display-shipping').textContent = 'Rp ' + currentShipping.toLocaleString('id-ID');
    recalculateTotal();
}

function selectPaymentChannel(radio) {
    const category = radio.dataset.category;
    document.getElementById('input_payment_category').value = category;
}

function applyCoupon() {
    const code = document.getElementById('promo-code-input').value.trim();
    const feedback = document.getElementById('promo-feedback');
    if (!code) return;

    const formData = new FormData();
    formData.append('code', code);
    formData.append('subtotal', currentSubtotal);
    formData.append('shipping', currentShipping);

    fetch('/checkout/kupon', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        feedback.classList.remove('hidden');
        if (data.success) {
            feedback.className = 'text-[11px] text-emerald-700 block font-semibold';
            feedback.textContent = `✓ ${data.message} (${data.discount_formatted})`;
            currentDiscount = data.discount;
            document.getElementById('row-discount').classList.remove('hidden');
            document.getElementById('display-discount').textContent = '- ' + data.discount_formatted;
            recalculateTotal();
        } else {
            feedback.className = 'text-[11px] text-rose-600 block font-semibold';
            feedback.textContent = `✕ ${data.message}`;
            currentDiscount = 0;
            document.getElementById('row-discount').classList.add('hidden');
            recalculateTotal();
        }
    });
}

function recalculateTotal() {
    const total = Math.max(0, currentSubtotal + currentShipping - currentDiscount);
    document.getElementById('display-total').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

function lockSubmitBtn() {
    const btn = document.getElementById('checkout-submit-btn');
    const lbl = document.getElementById('checkout-btn-label');
    if (btn.disabled) return false;
    btn.disabled = true;
    lbl.textContent = 'Memproses Pesanan...';
    return true;
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
