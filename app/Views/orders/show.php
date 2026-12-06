<?php
$pageTitle = 'Lacak Pesanan #' . $order['order_number'];
ob_start();

// Status tracking states (6 langkah)
$statuses = [
    'Menunggu Pembayaran'     => ['step' => 1, 'desc' => 'Menunggu pembayaran / verifikasi'],
    'Pembayaran Dikonfirmasi' => ['step' => 2, 'desc' => 'Pembayaran telah diverifikasi oleh tim'],
    'Diproses'                => ['step' => 3, 'desc' => 'Pesanan sedang disiapkan di gudang'],
    'Dikemas'                 => ['step' => 4, 'desc' => 'Buku telah dikemas rapi dengan pelindung'],
    'Dikirim'                 => ['step' => 5, 'desc' => 'Paket telah diserahkan ke kurir'],
    'Selesai'                 => ['step' => 6, 'desc' => 'Buku telah diterima oleh pembeli'],
];

$isCancelled = ($order['status'] === 'Dibatalkan');
$isWaitingVerification = ($order['status'] === 'Menunggu Verifikasi Admin');
$currentStep = $isWaitingVerification ? 1 : ($statuses[$order['status']]['step'] ?? 1);
$isPaid = in_array($order['status'], ['Pembayaran Dikonfirmasi', 'Diproses', 'Dikemas', 'Dikirim', 'Selesai'], true);
?>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <!-- Header Navigation -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="/pesanan" class="text-xs font-bold text-[#234638] hover:underline flex items-center gap-1">
            &larr; Kembali ke Daftar Pesanan
        </a>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="px-3 py-1.5 bg-white border border-[#EAE8E2] rounded-xl text-xs font-bold text-gray-700 hover:border-[#234638] hover:text-[#234638] transition cursor-pointer print:hidden">
                Cetak Invoice
            </button>
            <?= order_status_badge($order['status']) ?>
        </div>
    </div>

    <!-- Order Tracking Visual Stepper -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="text-xs text-gray-500">Nomor Pesanan:</span>
                <h2 class="text-xl sm:text-2xl font-serif font-extrabold text-[#234638]">#<?= e($order['order_number']) ?></h2>
                <p class="text-xs text-gray-500 mt-0.5">Dibuat pada: <?= date('d F Y, H:i', strtotime($order['created_at'])) ?> WIB</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-[11px] text-gray-500 block">Metode Pembayaran</span>
                <span class="text-sm font-bold text-[#234638]"><?= e($payment['payment_method'] ?? 'QRIS') ?> (<?= e($payment['payment_channel'] ?? 'QRIS') ?>)</span>
            </div>
        </div>

        <?php if ($isCancelled): ?>
            <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl flex items-center gap-3 text-rose-800 text-xs">
                <svg class="w-5 h-5 flex-shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <span class="font-bold block">Pesanan Ini Telah Dibatalkan</span>
                    <span class="text-[11px] text-rose-600">Alasan: <?= e($order['cancellation_reason'] ?? 'Permintaan pembeli / waktu pembayaran habis') ?></span>
                </div>
            </div>
        <?php else: ?>
            <!-- 6 Step Progress Tracker Bar -->
            <div class="py-4 overflow-x-auto">
                <div class="min-w-[620px] flex items-center justify-between relative">
                    <div class="absolute top-4 left-6 right-6 h-1 bg-gray-200 -z-0"></div>
                    <div class="absolute top-4 left-6 h-1 bg-[#234638] -z-0 transition-all duration-500" style="width: <?= (($currentStep - 1) / 5) * 100 ?>%;"></div>

                    <?php foreach ($statuses as $name => $info): 
                        $stepNum = $info['step'];
                        $isPast = $currentStep >= $stepNum;
                        $isCurrent = $currentStep === $stepNum;
                        $displayName = ($stepNum === 1 && $isWaitingVerification) ? 'Menunggu Verifikasi' : $name;
                    ?>
                        <div class="flex flex-col items-center text-center z-10 w-24">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-xs transition duration-300 <?= $isCurrent ? 'bg-[#234638] text-white ring-4 ring-[#A8B7A0]/50 shadow-md' : ($isPast ? 'bg-[#234638] text-white' : 'bg-gray-200 text-gray-500') ?>">
                                <?= $isPast && !$isCurrent ? '✓' : $stepNum ?>
                            </div>
                            <span class="text-[11px] font-bold mt-2 <?= $isCurrent ? 'text-[#234638]' : ($isPast ? 'text-gray-900' : 'text-gray-400') ?>">
                                <?= e($displayName) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if (!empty($order['tracking_number'])): ?>
                <div class="p-4 bg-[#F8F5EF] rounded-2xl border border-[#EAE8E2] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div>
                        <span class="text-gray-500 block">Nomor Resi Pengiriman:</span>
                        <strong class="text-sm font-bold text-[#234638] tracking-wider"><?= e($order['tracking_number']) ?></strong>
                        <span class="text-gray-600 ml-2">(<?= e($order['shipping_courier']) ?>)</span>
                    </div>
                    <button onclick="copyToClipboard('<?= e($order['tracking_number']) ?>', 'Nomor resi berhasil disalin!')" class="px-3 py-1.5 bg-white border border-[#EAE8E2] rounded-lg font-bold text-gray-700 hover:text-[#234638] transition cursor-pointer">
                        Salin Resi
                    </button>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>


    <!-- ================================================================== -->
    <!-- KARTU PEMBAYARAN: MENUNGGU PEMBAYARAN (QRIS / TRANSFER BANK / COD) -->
    <!-- ================================================================== -->
    <?php if ($order['status'] === 'Menunggu Pembayaran' && !empty($payment)): ?>
        <?php if (($payment['payment_status'] ?? '') === 'rejected' && !empty($payment['rejection_reason'])): ?>
            <div class="p-5 bg-rose-50 border border-rose-200 rounded-3xl flex items-start gap-3 text-rose-900 text-xs shadow-xs">
                <svg class="w-5 h-5 flex-shrink-0 text-rose-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/></svg>
                <div class="space-y-1">
                    <span class="font-bold text-sm block">Bukti Pembayaran Sebelumnya Ditolak Admin</span>
                    <p class="text-rose-700">Alasan: <strong><?= e($payment['rejection_reason']) ?></strong></p>
                    <p class="text-rose-600">Silakan lakukan pengecekan kembali dan unggah ulang bukti pembayaran yang valid di bawah ini.</p>
                </div>
            </div>
        <?php endif; ?>

        <?php if (($payment['payment_method'] ?? '') === 'QRIS'): ?>
            <!-- KARTU PEMBAYARAN SCAN QRIS TOKO -->
            <div class="bg-white rounded-3xl border border-[#EAE8E2] shadow-lg overflow-hidden print:hidden">
                <div class="bg-gradient-to-r from-[#234638] to-[#193328] text-white px-6 sm:px-8 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="text-[11px] text-[#E8CD8A] font-bold uppercase tracking-widest block">Pembayaran Non-Tunai Terpadu</span>
                        <h3 class="text-xl font-serif font-bold text-white">Scan QRIS Toko MENEMACA</h3>
                    </div>
                    <div class="text-left sm:text-right">
                        <span class="text-[11px] text-gray-300 block">Total yang Harus Dibayar</span>
                        <strong class="text-2xl font-extrabold text-[#E8CD8A]"><?= rupiah($order['total_amount']) ?></strong>
                    </div>
                </div>

                <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                    <!-- Kolom Kiri: Gambar QRIS & Tombol Download -->
                    <div class="md:col-span-5 flex flex-col items-center text-center bg-[#F8F5EF] border border-[#EAE8E2] rounded-2xl p-5 space-y-4">
                        <div class="bg-white p-3 rounded-2xl shadow-md border border-gray-100">
                            <img src="<?= e($qrisImageUrl) ?>" alt="Kode QRIS Resmi MENEMACA" class="w-56 sm:w-64 max-w-full rounded-xl object-contain">
                        </div>

                        <div class="space-y-1">
                            <p class="text-xs font-bold text-[#234638]"><?= e($qrisMerchantName) ?></p>
                            <p class="text-[11px] text-gray-500">Mendukung GoPay, OVO, DANA, ShopeePay, LinkAja &amp; Semua M-Banking</p>
                        </div>

                        <a href="<?= e($qrisImageUrl) ?>" download="QRIS-MENEMACA-<?= e($order['order_number']) ?>.png"
                           class="w-full py-2.5 px-4 bg-[#234638] hover:bg-[#193328] text-white font-bold text-xs rounded-xl shadow flex items-center justify-center gap-2 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Download Kode QRIS</span>
                        </a>
                    </div>

                    <!-- Kolom Kanan: Langkah Scan & Form Upload Bukti -->
                    <div class="md:col-span-7 space-y-6">
                        <div class="space-y-2.5">
                            <h4 class="font-serif font-bold text-base text-[#234638]">Langkah Pembayaran QRIS</h4>
                            <ol class="space-y-2 text-xs text-gray-600 list-decimal list-inside bg-[#F8F5EF]/70 p-4 rounded-2xl border border-[#EAE8E2]">
                                <li>Buka aplikasi e-wallet (<strong>GoPay, OVO, DANA, ShopeePay, LinkAja</strong>) atau <strong>M-Banking</strong> di HP Anda.</li>
                                <li>Pilih menu <strong>Scan / Bayar QRIS</strong>. Jika membuka situs lewat HP, klik <em>Download Kode QRIS</em> lalu unggah gambar QR dari galeri aplikasi pembayaran Anda.</li>
                                <li>Periksa nama merchant <strong><?= e($qrisMerchantName) ?></strong> dan bayar tepat sebesar <strong class="text-[#234638]"><?= rupiah($order['total_amount']) ?></strong>.</li>
                                <li>Screenshot/simpan bukti transfer berhasil, lalu unggah pada formulir di bawah ini agar diverifikasi Admin.</li>
                            </ol>
                        </div>

                        <!-- Form Upload Bukti QRIS -->
                        <form action="/pesanan/<?= e($order['order_number']) ?>/konfirmasi" method="POST" enctype="multipart/form-data" onsubmit="return lockProofBtn()" class="space-y-4 pt-4 border-t border-gray-100 text-xs">
                            <?= csrf_field() ?>
                            <h4 class="font-bold text-sm text-gray-900">Unggah Bukti Pembayaran QRIS</h4>

                            <div>
                                <label for="sender_name" class="block font-bold text-gray-700 mb-1">Nama Pengirim / Pemilik Akun E-Wallet atau Bank *</label>
                                <input id="sender_name" type="text" name="sender_name" required maxlength="150"
                                       value="<?= e($payment['sender_name'] ?? $_SESSION['user']['name'] ?? '') ?>"
                                       placeholder="Contoh: Budi Santoso (GoPay)"
                                       class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638] focus:bg-white transition">
                            </div>

                            <div>
                                <label for="payment_proof" class="block font-bold text-gray-700 mb-1">Foto / Screenshot Bukti Pembayaran * <span class="font-normal text-gray-400">(JPG, PNG, WEBP, PDF - maks. 4 MB)</span></label>
                                <input id="payment_proof" type="file" name="payment_proof" required accept="image/jpeg,image/png,image/webp,application/pdf"
                                       onchange="previewProofFile(this)"
                                       class="w-full p-2 bg-[#F8F5EF] border border-dashed border-[#234638]/40 rounded-xl file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#234638] file:text-white hover:file:bg-[#193328] cursor-pointer">
                                <div id="proof-preview-wrap" class="hidden mt-3 p-2 bg-gray-50 rounded-xl border border-gray-200 w-fit">
                                    <img id="proof-preview-img" src="" alt="Preview Bukti Pembayaran" class="max-h-40 rounded-lg object-contain">
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                                <button type="submit" id="proof-submit-btn" class="px-6 py-3 bg-[#234638] hover:bg-[#193328] text-white font-bold text-xs rounded-xl shadow-md transition cursor-pointer disabled:opacity-60">
                                    <span id="proof-btn-label">Kirim Bukti Pembayaran</span>
                                </button>
                                <button type="button" onclick="document.getElementById('cancel-order-form').submit()" class="px-3 py-2 text-rose-600 hover:underline text-xs font-semibold cursor-pointer">
                                    Batalkan Pesanan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        <?php elseif (($payment['payment_method'] ?? '') === 'Bank Transfer'): ?>
            <!-- KARTU PEMBAYARAN TRANSFER BANK MANUAL -->
            <div class="bg-gradient-to-r from-[#234638] to-[#193328] text-white rounded-3xl p-6 sm:p-8 shadow-xl space-y-5 print:hidden">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="text-xs text-[#A8B7A0] font-bold uppercase tracking-wider block">Instruksi Transfer Bank</span>
                        <h3 class="text-xl font-serif font-bold text-white"><?= e($payment['payment_method']) ?> (<?= e($payment['payment_channel']) ?>)</h3>
                    </div>
                    <span class="px-3 py-1 bg-amber-400 text-amber-950 font-black text-xs rounded-full">Menunggu Pembayaran</span>
                </div>

                <div class="p-4 bg-white/10 rounded-2xl border border-white/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <span class="text-xs text-gray-300 block">Nomor Rekening Tujuan:</span>
                        <strong class="text-2xl font-mono font-black text-[#A8B7A0] tracking-wider"><?= e($payment['account_number']) ?></strong>
                        <span class="text-xs text-gray-300 block mt-0.5">a.n. PT Menemaca Literasi Nusantara &bull; Nominal: <strong class="text-white"><?= rupiah($order['total_amount']) ?></strong></span>
                    </div>
                    <button type="button" onclick="copyToClipboard('<?= e($payment['account_number']) ?>', 'Nomor rekening tersalin!')" class="px-4 py-2 bg-white text-[#234638] font-bold text-xs rounded-xl shadow hover:bg-gray-100 transition self-start sm:self-center cursor-pointer">
                        Salin Rekening
                    </button>
                </div>

                <!-- Form Upload Bukti Transfer Bank -->
                <form action="/pesanan/<?= e($order['order_number']) ?>/konfirmasi" method="POST" enctype="multipart/form-data" onsubmit="return lockProofBtn()" class="bg-white text-gray-800 rounded-2xl p-5 space-y-4 text-xs">
                    <?= csrf_field() ?>
                    <h4 class="font-serif font-bold text-sm text-[#234638]">Unggah Bukti Transfer Bank</h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="sender_name" class="block font-bold text-gray-700 mb-1">Nama Pengirim Rekening *</label>
                            <input id="sender_name" type="text" name="sender_name" required maxlength="150"
                                   value="<?= e($payment['sender_name'] ?? $_SESSION['user']['name'] ?? '') ?>"
                                   placeholder="Nama sesuai rekening pengirim"
                                   class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638]">
                        </div>
                        <div>
                            <label for="payment_proof" class="block font-bold text-gray-700 mb-1">Foto / Bukti Transfer * (JPG/PNG/WEBP/PDF)</label>
                            <input id="payment_proof" type="file" name="payment_proof" required accept="image/jpeg,image/png,image/webp,application/pdf"
                                   onchange="previewProofFile(this)"
                                   class="w-full p-2 bg-[#F8F5EF] border border-dashed border-[#234638]/40 rounded-xl file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-[#234638] file:text-white cursor-pointer">
                        </div>
                    </div>

                    <div id="proof-preview-wrap" class="hidden p-2 bg-gray-50 rounded-xl border border-gray-200 w-fit">
                        <img id="proof-preview-img" src="" alt="Preview Bukti Transfer" class="max-h-36 rounded-lg object-contain">
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                        <button type="submit" id="proof-submit-btn" class="px-5 py-2.5 bg-[#234638] hover:bg-[#193328] text-white font-bold text-xs rounded-xl shadow transition cursor-pointer disabled:opacity-60">
                            <span id="proof-btn-label">Kirim Bukti Transfer</span>
                        </button>
                        <button type="button" onclick="document.getElementById('cancel-order-form').submit()" class="px-3 py-2 text-rose-600 hover:underline text-xs font-semibold cursor-pointer">
                            Batalkan Pesanan
                        </button>
                    </div>
                </form>
            </div>

        <?php else: ?>
            <!-- COD -->
            <div class="bg-[#F8F5EF] border border-[#EAE8E2] rounded-3xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
                <div class="space-y-1">
                    <span class="px-2.5 py-0.5 bg-[#234638] text-white rounded-full text-[10px] font-bold uppercase">Cash on Delivery (COD)</span>
                    <h3 class="font-serif font-bold text-base text-[#234638] pt-1">Bayar Tunai ke Kurir Saat Paket Tiba</h3>
                    <p class="text-gray-600">Siapkan uang tunai sebesar <strong><?= rupiah($order['total_amount']) ?></strong>. Tim kami akan segera memproses pengiriman Anda.</p>
                </div>
                <button type="button" onclick="document.getElementById('cancel-order-form').submit()" class="px-4 py-2 border border-rose-200 text-rose-700 hover:bg-rose-50 rounded-xl font-bold transition self-start sm:self-center cursor-pointer">
                    Batalkan Pesanan
                </button>
            </div>
        <?php endif; ?>

        <!-- Hidden Cancel Form -->
        <form id="cancel-order-form" action="/pesanan/<?= e($order['order_number']) ?>/batal" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')" class="hidden">
            <?= csrf_field() ?>
        </form>

    <?php elseif ($order['status'] === 'Menunggu Verifikasi Admin' && !empty($payment)): ?>
        <!-- KARTU MENUNGGU VERIFIKASI ADMIN -->
        <div class="bg-sky-50 border border-sky-200 rounded-3xl p-6 sm:p-8 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-sky-600 text-white flex items-center justify-center flex-shrink-0 font-bold text-lg">
                        ⏳
                    </div>
                    <div class="space-y-1">
                        <h3 class="font-serif font-bold text-lg text-sky-950">Bukti Pembayaran Menunggu Verifikasi Admin</h3>
                        <p class="text-xs text-sky-800">
                            Terima kasih! Bukti pembayaran atas nama <strong><?= e($payment['sender_name'] ?? '-') ?></strong> telah kami terima
                            <?= !empty($payment['paid_at']) ? 'pada ' . date('d M Y, H:i', strtotime($payment['paid_at'])) . ' WIB' : '' ?>.
                            Tim Admin kami sedang memeriksa transaksi Anda.
                        </p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-sky-600 text-white font-bold text-xs rounded-full self-start">Menunggu Verifikasi</span>
            </div>

            <?php if (!empty($payment['proof_image'])): ?>
                <div class="pt-3 border-t border-sky-200/70 flex flex-col sm:flex-row sm:items-center gap-4 text-xs">
                    <a href="/pesanan/<?= e($order['order_number']) ?>/bukti" target="_blank" class="group block w-28 h-28 rounded-xl overflow-hidden border border-sky-200 bg-white shadow-xs flex-shrink-0">
                        <img src="/pesanan/<?= e($order['order_number']) ?>/bukti" alt="Bukti Pembayaran" class="w-full h-full object-cover group-hover:scale-105 transition">
                    </a>
                    <div class="space-y-1 text-sky-900">
                        <p class="font-bold">Bukti Pembayaran Terlampir</p>
                        <p class="text-sky-700">Klik gambar di samping untuk memperbesar bukti pembayaran Anda.</p>
                        <a href="/pesanan/<?= e($order['order_number']) ?>/bukti" target="_blank" class="inline-block font-bold text-sky-700 hover:underline mt-1">
                            Lihat Bukti Ukuran Penuh &rarr;
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>


    <!-- Order Items & Invoice Breakdown -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-6">
        <h3 class="font-serif font-bold text-lg text-[#234638] pb-3 border-b border-gray-100">
            Rincian Buku yang Dipesan
        </h3>

        <div class="divide-y divide-gray-100">
            <?php foreach ($items as $item): 
                $isItemEbook = strtolower($item['book_format'] ?? '') === 'e-book';
            ?>
                <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <img src="<?= e($item['book_cover']) ?>" alt="<?= e($item['book_title']) ?>" class="w-12 h-16 object-cover rounded shadow-xs flex-shrink-0">
                        <div>
                            <div class="flex items-center gap-2">
                                <h4 class="font-serif font-bold text-sm text-gray-900"><?= e($item['book_title']) ?></h4>
                                <?php if ($isItemEbook): ?>
                                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-bold rounded-full">E-Book</span>
                                <?php endif; ?>
                            </div>
                            <p class="text-xs text-gray-500"><?= e($item['book_author']) ?></p>
                            <span class="text-xs text-gray-600"><?= $item['quantity'] ?> buku x <?= rupiah($item['book_price']) ?></span>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 self-end sm:self-center">
                        <span class="font-bold text-sm text-[#234638]"><?= rupiah($item['subtotal']) ?></span>

                        <!-- Tombol Unduh E-Book Aktif Otomatis Setelah Pembayaran Terkonfirmasi -->
                        <?php if ($isItemEbook): ?>
                            <?php if ($isPaid && !empty($item['book_ebook_file'])): ?>
                                <a href="/pesanan/<?= e($order['order_number']) ?>/unduh-ebook/<?= (int) $item['book_id'] ?>"
                                   class="px-3.5 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-lg shadow-xs transition flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    <span>Unduh E-Book (PDF)</span>
                                </a>
                            <?php elseif (!$isCancelled): ?>
                                <span class="px-3 py-1 bg-amber-50 text-amber-800 border border-amber-200 text-[11px] font-semibold rounded-lg">
                                    🔒 Unduh aktif setelah lunas
                                </span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- Review Button if Order is Selesai -->
                        <?php if ($order['status'] === 'Selesai'): ?>
                            <?php if (in_array($item['book_id'], $reviewedBookIds)): ?>
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-lg">Sudah Diulas</span>
                            <?php else: ?>
                                <button onclick="openReviewModal(<?= $order['id'] ?>, <?= $item['book_id'] ?>, '<?= addslashes(e($item['book_title'])) ?>')" class="px-3 py-1.5 bg-[#234638] text-white text-xs font-bold rounded-lg hover:bg-[#193328] transition cursor-pointer">
                                    ★ Beri Ulasan
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Invoice Calculation Table -->
        <div class="pt-4 border-t border-gray-100 space-y-2 text-xs max-w-sm ml-auto">
            <div class="flex justify-between text-gray-600">
                <span>Subtotal Buku:</span>
                <span class="font-bold text-gray-900"><?= rupiah($order['subtotal']) ?></span>
            </div>
            <div class="flex justify-between text-gray-600">
                <span>Ongkos Kirim (<?= e($order['shipping_courier']) ?>):</span>
                <span class="font-bold text-gray-900"><?= $order['shipping_cost'] > 0 ? rupiah($order['shipping_cost']) : 'Gratis' ?></span>
            </div>
            <?php if ($order['discount_amount'] > 0): ?>
                <div class="flex justify-between text-emerald-700 font-semibold">
                    <span>Diskon Promo:</span>
                    <span>- <?= rupiah($order['discount_amount']) ?></span>
                </div>
            <?php endif; ?>
            <div class="flex justify-between text-base font-extrabold text-[#234638] pt-2 border-t border-gray-200">
                <span>Total Tagihan:</span>
                <span><?= rupiah($order['total_amount']) ?></span>
            </div>
        </div>
    </div>


    <!-- Shipping Address & Receiver Info -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
        <div>
            <h4 class="font-serif font-bold text-sm text-[#234638] uppercase tracking-wider mb-2">Alamat Pengiriman</h4>
            <p class="font-bold text-gray-900 text-sm"><?= e($order['recipient_name']) ?></p>
            <p class="text-gray-600"><?= e($order['recipient_phone']) ?></p>
            <p class="text-gray-700 mt-1"><?= e($order['shipping_address']) ?></p>
            <p class="text-gray-700"><?= e($order['shipping_district']) ?>, <?= e($order['shipping_city']) ?> <?= e($order['shipping_postal_code']) ?></p>
        </div>

        <div class="space-y-1.5">
            <h4 class="font-serif font-bold text-sm text-[#234638] uppercase tracking-wider mb-2">Informasi Pembayaran</h4>
            <p class="text-gray-600">Metode: <strong class="text-gray-900"><?= e($payment['payment_method'] ?? 'QRIS') ?> (<?= e($payment['payment_channel'] ?? 'QRIS') ?>)</strong></p>
            <?php
            $payStatusMap = [
                'pending'              => 'Menunggu Pembayaran',
                'waiting_verification' => 'Menunggu Verifikasi Admin',
                'confirmed'            => 'Terverifikasi / Lunas',
                'rejected'             => 'Ditolak (Perlu Unggah Ulang)',
                'failed'               => 'Gagal / Dibatalkan',
                'refunded'             => 'Dikembalikan',
            ];
            $payStatusLabel = $payStatusMap[$payment['payment_status'] ?? 'pending'] ?? ucfirst($payment['payment_status'] ?? 'pending');
            ?>
            <p class="text-gray-600">Status Pembayaran: <strong class="text-gray-900"><?= e($payStatusLabel) ?></strong></p>
            <?php if (!empty($payment['sender_name'])): ?>
                <p class="text-gray-600">Nama Pengirim: <strong class="text-gray-900"><?= e($payment['sender_name']) ?></strong></p>
            <?php endif; ?>
            <?php if (!empty($payment['proof_image'])): ?>
                <p class="pt-1">
                    <a href="/pesanan/<?= e($order['order_number']) ?>/bukti" target="_blank" class="text-[#234638] font-bold hover:underline">
                        Lihat Bukti Pembayaran &rarr;
                    </a>
                </p>
            <?php endif; ?>
            <?php if (!empty($order['notes'])): ?>
                <p class="text-gray-600 pt-1">Catatan Pesanan: <em>"<?= e($order['notes']) ?>"</em></p>
            <?php endif; ?>
        </div>
    </div>

</div>

<!-- Modal Review Dialog -->
<div id="review-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-[#EAE8E2] space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-gray-100">
            <h3 class="font-serif font-bold text-lg text-[#234638]">Beri Ulasan Buku</h3>
            <button onclick="closeReviewModal()" class="text-gray-400 hover:text-gray-700 font-bold">✕</button>
        </div>

        <form action="/pesanan/ulasan" method="POST" class="space-y-4 text-xs">
            <?= csrf_field() ?>
            <input type="hidden" id="modal-order-id" name="order_id" value="">
            <input type="hidden" id="modal-book-id" name="book_id" value="">

            <div>
                <span class="text-gray-500 block mb-1">Judul Buku:</span>
                <p id="modal-book-title" class="font-bold text-gray-900 text-sm"></p>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1">Rating Bintang *</label>
                <select name="rating" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-bold text-amber-600 focus:outline-none">
                    <option value="5">★★★★★ (5 - Sangat Puas)</option>
                    <option value="4">★★★★☆ (4 - Puas)</option>
                    <option value="3">★★★☆☆ (3 - Cukup)</option>
                    <option value="2">★★☆☆☆ (2 - Kurang)</option>
                    <option value="1">★☆☆☆☆ (1 - Kecewa)</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1">Tulis Ulasan Anda *</label>
                <textarea name="comment" rows="4" required placeholder="Bagikan kesan Anda tentang isi buku, gaya penulisan, atau kualitas cetakan..." class="w-full p-3 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638]"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeReviewModal()" class="px-4 py-2 border border-gray-300 rounded-xl text-gray-700 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 bg-[#234638] text-white font-bold rounded-xl shadow hover:bg-[#193328] transition">Kirim Ulasan</button>
            </div>
        </form>
    </div>
</div>

<script>
function previewProofFile(input) {
    const wrap = document.getElementById('proof-preview-wrap');
    const img = document.getElementById('proof-preview-img');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                img.src = e.target.result;
                wrap.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            wrap.classList.add('hidden');
        }
    }
}

function lockProofBtn() {
    const btn = document.getElementById('proof-submit-btn');
    const lbl = document.getElementById('proof-btn-label');
    if (!btn || btn.disabled) return false;
    btn.disabled = true;
    lbl.textContent = 'Mengunggah Bukti...';
    return true;
}

function openReviewModal(orderId, bookId, bookTitle) {
    document.getElementById('modal-order-id').value = orderId;
    document.getElementById('modal-book-id').value = bookId;
    document.getElementById('modal-book-title').textContent = bookTitle;
    document.getElementById('review-modal').classList.remove('hidden');
}

function closeReviewModal() {
    document.getElementById('review-modal').classList.add('hidden');
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
