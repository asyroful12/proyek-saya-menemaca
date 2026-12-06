<?php
$pageTitle = 'Data & Pemrosesan Pesanan';
$statusCounts = $statusCounts ?? [];
$activeStatus = $filters['status'] ?? 'all';
$searchQ = $filters['q'] ?? '';
ob_start();
?>

<div class="space-y-6">
    <!-- Header & Pencarian -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#234638]">Pemrosesan &amp; Verifikasi Pesanan Masuk</h2>
            <p class="text-xs text-gray-500">Verifikasi bukti pembayaran QRIS/Transfer Bank, ubah status pemrosesan, dan input nomor resi pengiriman.</p>
        </div>
        
        <form action="/admin/orders" method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="<?= e($searchQ) ?>" placeholder="Cari no. pesanan / pelanggan..."
                   class="text-xs bg-white border border-[#EAE8E2] rounded-xl px-3.5 py-2 w-56 focus:outline-none focus:border-[#234638]">
            <select name="status" onchange="this.form.submit()" class="text-xs bg-white border border-[#EAE8E2] rounded-xl px-3 py-2 font-medium">
                <option value="all" <?= ($activeStatus === 'all') ? 'selected' : '' ?>>Semua Pesanan (<?= (int)($statusCounts['all'] ?? count($orders)) ?>)</option>
                <option value="Menunggu Pembayaran" <?= ($activeStatus === 'Menunggu Pembayaran') ? 'selected' : '' ?>>Menunggu Pembayaran (<?= (int)($statusCounts['Menunggu Pembayaran'] ?? 0) ?>)</option>
                <option value="Menunggu Verifikasi Admin" <?= ($activeStatus === 'Menunggu Verifikasi Admin') ? 'selected' : '' ?>>Menunggu Verifikasi Admin (<?= (int)($statusCounts['Menunggu Verifikasi Admin'] ?? 0) ?>)</option>
                <option value="Pembayaran Dikonfirmasi" <?= ($activeStatus === 'Pembayaran Dikonfirmasi') ? 'selected' : '' ?>>Pembayaran Dikonfirmasi (<?= (int)($statusCounts['Pembayaran Dikonfirmasi'] ?? 0) ?>)</option>
                <option value="Diproses" <?= ($activeStatus === 'Diproses') ? 'selected' : '' ?>>Diproses (<?= (int)($statusCounts['Diproses'] ?? 0) ?>)</option>
                <option value="Dikemas" <?= ($activeStatus === 'Dikemas') ? 'selected' : '' ?>>Dikemas (<?= (int)($statusCounts['Dikemas'] ?? 0) ?>)</option>
                <option value="Dikirim" <?= ($activeStatus === 'Dikirim') ? 'selected' : '' ?>>Dikirim (<?= (int)($statusCounts['Dikirim'] ?? 0) ?>)</option>
                <option value="Selesai" <?= ($activeStatus === 'Selesai') ? 'selected' : '' ?>>Selesai (<?= (int)($statusCounts['Selesai'] ?? 0) ?>)</option>
                <option value="Dibatalkan" <?= ($activeStatus === 'Dibatalkan') ? 'selected' : '' ?>>Dibatalkan (<?= (int)($statusCounts['Dibatalkan'] ?? 0) ?>)</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-[#234638] text-white text-xs font-bold rounded-xl hover:bg-[#193328] transition cursor-pointer">
                Cari
            </button>
            <?php if ($activeStatus !== 'all' || $searchQ !== ''): ?>
                <a href="/admin/orders" class="px-3 py-2 bg-white border border-[#EAE8E2] text-gray-600 text-xs font-bold rounded-xl hover:bg-gray-50">
                    Reset
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Filter Cepat Status (Pills) -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-[11px]">
        <?php
        $quickTabs = [
            'all' => 'Semua',
            'Menunggu Verifikasi Admin' => 'Perlu Verifikasi',
            'Menunggu Pembayaran' => 'Menunggu Bayar',
            'Pembayaran Dikonfirmasi' => 'Dikonfirmasi',
            'Diproses' => 'Diproses',
            'Dikemas' => 'Dikemas',
            'Dikirim' => 'Dikirim',
            'Selesai' => 'Selesai',
            'Dibatalkan' => 'Dibatalkan',
        ];
        foreach ($quickTabs as $val => $label):
            $cnt = $statusCounts[$val] ?? null;
            $isAct = ($activeStatus === $val);
        ?>
            <a href="/admin/orders?status=<?= urlencode($val) ?><?= $searchQ !== '' ? '&q=' . urlencode($searchQ) : '' ?>"
               class="px-3 py-1.5 rounded-xl font-bold whitespace-nowrap border transition <?= $isAct ? 'bg-[#234638] text-white border-[#234638] shadow-xs' : 'bg-white text-gray-600 border-[#EAE8E2] hover:border-[#234638]' ?>">
                <?= e($label) ?>
                <?php if ($cnt !== null): ?>
                    <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] <?= $isAct ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-700' ?>"><?= (int) $cnt ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (!empty($waitingVerificationCount) && $waitingVerificationCount > 0): ?>
        <div class="p-4 bg-sky-50 border border-sky-200 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-sky-900">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-xl bg-sky-600 text-white font-extrabold flex items-center justify-center flex-shrink-0">
                    <?= (int) $waitingVerificationCount ?>
                </span>
                <div>
                    <span class="font-bold block">Ada <?= (int) $waitingVerificationCount ?> pesanan menunggu verifikasi bukti pembayaran!</span>
                    <span class="text-sky-700">Periksa foto bukti pembayaran QRIS/Transfer Bank lalu klik Setujui atau Tolak.</span>
                </div>
            </div>
            <a href="/admin/orders?status=<?= urlencode('Menunggu Verifikasi Admin') ?>" class="px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-xl transition self-start sm:self-center">
                Filter Menunggu Verifikasi &rarr;
            </a>
        </div>
    <?php endif; ?>

    <!-- Orders Table -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-gray-400 font-bold uppercase text-[10px] border-b border-gray-100 pb-2">
                    <th class="py-3 px-3">No. Pesanan</th>
                    <th class="py-3 px-3">Pelanggan</th>
                    <th class="py-3 px-3">Pembayaran</th>
                    <th class="py-3 px-3">Kurir &amp; Resi</th>
                    <th class="py-3 px-3">Total Belanja</th>
                    <th class="py-3 px-3">Status Saat Ini</th>
                    <th class="py-3 px-3 text-right">Aksi Admin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="7" class="py-10 text-center text-gray-400">Belum ada pesanan pada filter status ini.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $ord): 
                        $needsVerification = ($ord['status'] === 'Menunggu Verifikasi Admin' || ($ord['payment_status'] ?? '') === 'waiting_verification');
                        $hasProof = !empty($ord['proof_image']);
                    ?>
                        <tr class="<?= $needsVerification ? 'bg-sky-50/40 hover:bg-sky-50' : 'hover:bg-gray-50' ?> transition">
                            <td class="py-3.5 px-3">
                                <a href="/pesanan/<?= e($ord['order_number']) ?>" target="_blank" class="font-bold text-[#234638] hover:underline block">
                                    <?= e($ord['order_number']) ?>
                                </a>
                                <span class="text-[10px] text-gray-400">
                                    <?= date('d/m/Y H:i', strtotime($ord['created_at'])) ?> &bull; <?= (int)($ord['item_count'] ?? 1) ?> item
                                </span>
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="font-bold text-gray-900 block"><?= e($ord['recipient_name']) ?></span>
                                <span class="text-[10px] text-gray-500"><?= e($ord['shipping_city']) ?> (<?= e($ord['recipient_phone']) ?>)</span>
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold <?= ($ord['payment_method'] ?? '') === 'QRIS' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' ?>">
                                    <?= e($ord['payment_method'] ?? 'QRIS') ?> (<?= e($ord['payment_channel'] ?? 'QRIS') ?>)
                                </span>
                                <?php if (!empty($ord['sender_name'])): ?>
                                    <span class="text-[10px] text-gray-500 block mt-1">a.n. <?= e($ord['sender_name']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="font-semibold text-gray-800 block"><?= e($ord['shipping_courier']) ?></span>
                                <span class="text-[10px] font-mono text-gray-500"><?= e($ord['tracking_number'] ?: 'Belum ada resi') ?></span>
                            </td>
                            <td class="py-3.5 px-3 font-extrabold text-[#234638]"><?= rupiah($ord['total_amount']) ?></td>
                            <td class="py-3.5 px-3"><?= order_status_badge($ord['status']) ?></td>
                            <td class="py-3.5 px-3 text-right">
                                <div class="inline-flex items-center gap-1.5 flex-wrap justify-end">
                                    <?php if ($hasProof || $needsVerification): ?>
                                        <button type="button" onclick='openVerifyPaymentModal(<?= htmlspecialchars(json_encode($ord), ENT_QUOTES, "UTF-8") ?>)'
                                                class="px-3 py-1.5 <?= $needsVerification ? 'bg-sky-600 hover:bg-sky-700 text-white shadow-xs' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200' ?> rounded-lg font-bold transition cursor-pointer">
                                            <?= $needsVerification ? 'Verifikasi Bukti' : 'Lihat Bukti' ?>
                                        </button>
                                    <?php endif; ?>
                                    <button type="button" onclick='openOrderStatusModal(<?= htmlspecialchars(json_encode($ord), ENT_QUOTES, "UTF-8") ?>)'
                                            class="px-3 py-1.5 bg-[#234638] text-white rounded-lg font-bold hover:bg-[#193328] transition cursor-pointer">
                                        Ubah Status
                                    </button>
                                    <a href="/pesanan/<?= e($ord['order_number']) ?>" target="_blank" title="Lihat Detail Pesanan"
                                       class="px-2.5 py-1.5 bg-[#F8F5EF] hover:bg-[#EAE8E2] text-[#234638] rounded-lg font-bold transition">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Verifikasi Bukti Pembayaran QRIS / Transfer Bank -->
<div id="verify-payment-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-2xl w-full shadow-2xl border border-[#EAE8E2] space-y-5 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="font-serif font-bold text-lg text-[#234638]">Verifikasi Pembayaran Pelanggan</h3>
                <p class="text-[11px] text-gray-500">Periksa nominal tagihan dan keaslian bukti transfer / scan QRIS sebelum menyetujui.</p>
            </div>
            <button type="button" onclick="closeVerifyModal()" class="text-gray-400 hover:text-gray-700 font-bold text-base cursor-pointer">✕</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
            <!-- Kiri: Foto Bukti Pembayaran -->
            <div class="bg-[#F8F5EF] border border-[#EAE8E2] rounded-2xl p-4 flex flex-col items-center justify-center space-y-3">
                <div id="verify-proof-img-wrap" class="w-full flex items-center justify-center">
                    <img id="verify-proof-img" src="" alt="Bukti Pembayaran" class="max-h-72 rounded-xl shadow-sm border border-white object-contain bg-white">
                </div>
                <a id="verify-proof-link" href="#" target="_blank" class="text-[11px] font-bold text-[#234638] hover:underline">
                    Buka Gambar Ukuran Penuh &rarr;
                </a>
            </div>

            <!-- Kanan: Info Pesanan & Form Persetujuan / Penolakan -->
            <div class="space-y-4">
                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100 space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-500">No. Pesanan:</span>
                        <strong id="verify-order-number" class="text-gray-900"></strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Pelanggan:</span>
                        <strong id="verify-customer-name" class="text-gray-900"></strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Metode Bayar:</span>
                        <strong id="verify-method" class="text-[#234638]"></strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nama Pengirim:</span>
                        <strong id="verify-sender-name" class="text-gray-900"></strong>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-gray-200">
                        <span class="text-gray-600 font-bold">Total Tagihan:</span>
                        <strong id="verify-total-amount" class="text-base font-extrabold text-[#234638]"></strong>
                    </div>
                </div>

                <!-- Form Approve -->
                <form id="verify-approve-form" action="/admin/orders" method="POST" class="space-y-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="decision" value="approve">
                    <button type="submit" id="btn-approve-payment" class="w-full py-3 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-xl shadow transition flex items-center justify-center gap-2 cursor-pointer">
                        <span>✓ Setujui Pembayaran &amp; Potong Stok</span>
                    </button>
                </form>

                <!-- Form Reject -->
                <form id="verify-reject-form" action="/admin/orders" method="POST" class="pt-3 border-t border-gray-100 space-y-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="decision" value="reject">
                    <label class="block font-bold text-rose-700">Tolak Pembayaran (Alasan Wajib Diisi):</label>
                    <textarea name="rejection_reason" id="verify-rejection-reason" rows="2" required
                              placeholder="Contoh: Nominal transfer kurang atau foto bukti buram/tidak terbaca."
                              class="w-full p-2.5 bg-rose-50/40 border border-rose-200 rounded-xl focus:outline-none focus:border-rose-500"></textarea>
                    <button type="submit" class="w-full py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-xl transition cursor-pointer">
                        ✕ Tolak Pembayaran
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Order Status -->
<div id="order-status-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-[#EAE8E2] space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-gray-100">
            <h3 class="font-serif font-bold text-lg text-[#234638]">Update Status Pesanan</h3>
            <button type="button" onclick="document.getElementById('order-status-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 font-bold cursor-pointer">✕</button>
        </div>

        <form id="order-status-form" action="/admin/orders" method="POST" class="space-y-4 text-xs">
            <?= csrf_field() ?>
            <div>
                <span class="text-gray-500 block">No. Pesanan:</span>
                <strong id="modal-order-number" class="text-sm text-gray-900 font-bold"></strong>
                <span id="modal-order-customer" class="text-[11px] text-gray-500 block mt-0.5"></span>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1">Status Baru *</label>
                <select id="modal-order-status" name="status" required onchange="toggleStatusFields()" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-bold">
                    <option value="Menunggu Pembayaran">Menunggu Pembayaran</option>
                    <option value="Menunggu Verifikasi Admin">Menunggu Verifikasi Admin</option>
                    <option value="Pembayaran Dikonfirmasi">Pembayaran Dikonfirmasi</option>
                    <option value="Diproses">Diproses</option>
                    <option value="Dikemas">Dikemas</option>
                    <option value="Dikirim">Dikirim</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Dibatalkan">Dibatalkan</option>
                </select>
            </div>

            <div>
                <label class="block font-bold text-gray-700 mb-1">Nomor Resi Pengiriman (Isi saat Dikirim)</label>
                <input id="modal-order-tracking" type="text" name="tracking_number" placeholder="Contoh: JNE882910392" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-mono">
            </div>

            <div id="modal-cancel-reason-wrap" class="hidden">
                <label class="block font-bold text-rose-700 mb-1">Alasan Pembatalan</label>
                <textarea id="modal-order-cancel-reason" name="cancellation_reason" rows="2" placeholder="Contoh: Pembeli membatalkan / stok habis" class="w-full p-2.5 bg-rose-50/40 border border-rose-200 rounded-xl"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="document.getElementById('order-status-modal').classList.add('hidden')" class="px-4 py-2 border rounded-xl font-bold text-gray-600 cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2 bg-[#234638] text-white font-bold rounded-xl shadow hover:bg-[#193328] cursor-pointer">Simpan Status</button>
            </div>
        </form>
    </div>
</div>

<script>
const APP_BASE = window.APP_BASE || '';

function toggleStatusFields() {
    const status = document.getElementById('modal-order-status').value;
    const cancelWrap = document.getElementById('modal-cancel-reason-wrap');
    if (status === 'Dibatalkan') {
        cancelWrap.classList.remove('hidden');
    } else {
        cancelWrap.classList.add('hidden');
    }
}

function openOrderStatusModal(order) {
    document.getElementById('order-status-form').action = APP_BASE + '/admin/orders/status/' + order.id;
    document.getElementById('modal-order-number').textContent = '#' + order.order_number;
    document.getElementById('modal-order-customer').textContent = (order.recipient_name || order.customer_name || '') + ' • ' + (order.shipping_courier || '');
    document.getElementById('modal-order-status').value = order.status;
    document.getElementById('modal-order-tracking').value = order.tracking_number || '';
    document.getElementById('modal-order-cancel-reason').value = order.cancellation_reason || '';
    toggleStatusFields();
    document.getElementById('order-status-modal').classList.remove('hidden');
}

function openVerifyPaymentModal(order) {
    const proofUrl = APP_BASE + '/pesanan/' + encodeURIComponent(order.order_number) + '/bukti';
    document.getElementById('verify-proof-img').src = proofUrl;
    document.getElementById('verify-proof-link').href = proofUrl;

    document.getElementById('verify-order-number').textContent = '#' + order.order_number;
    document.getElementById('verify-customer-name').textContent = order.customer_name || order.recipient_name;
    document.getElementById('verify-method').textContent = (order.payment_method || 'QRIS') + ' (' + (order.payment_channel || 'QRIS') + ')';
    document.getElementById('verify-sender-name').textContent = order.sender_name || '-';
    document.getElementById('verify-total-amount').textContent = 'Rp ' + Number(order.total_amount || 0).toLocaleString('id-ID');

    document.getElementById('verify-approve-form').action = APP_BASE + '/admin/orders/verifikasi/' + order.id;
    document.getElementById('verify-reject-form').action = APP_BASE + '/admin/orders/verifikasi/' + order.id;
    document.getElementById('verify-rejection-reason').value = order.rejection_reason || '';

    const approveBtn = document.getElementById('btn-approve-payment');
    if (order.payment_status === 'confirmed') {
        approveBtn.classList.add('hidden');
    } else {
        approveBtn.classList.remove('hidden');
    }

    document.getElementById('verify-payment-modal').classList.remove('hidden');
}

function closeVerifyModal() {
    document.getElementById('verify-payment-modal').classList.add('hidden');
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/admin.php';
?>
