<?php
$pageTitle = 'Keranjang Belanja';
ob_start();
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    
    <!-- Title -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-serif font-extrabold text-[#234638]">Keranjang Belanja Anda</h1>
        <p class="text-xs sm:text-sm text-gray-500">Periksa kembali buku-buku yang ingin Anda bawa pulang</p>
    </div>

    <?php if (empty($summary['items'])): ?>
        <div class="bg-white p-16 rounded-3xl border border-[#EAE8E2] text-center space-y-4 shadow-xs">
            <div class="w-20 h-20 bg-[#F8F5EF] text-[#234638] rounded-full flex items-center justify-center mx-auto text-3xl">
                🛒
            </div>
            <h3 class="font-serif font-bold text-xl text-gray-800">Keranjang Belanja Anda Masih Kosong</h3>
            <p class="text-xs text-gray-500 max-w-sm mx-auto">
                Temukan buku-buku penuh makna dan tambahkan ke keranjang untuk memulai perjalanan literasi Anda.
            </p>
            <a href="/katalog" class="inline-block px-7 py-3 bg-[#234638] hover:bg-[#193328] text-white rounded-xl text-xs font-bold shadow-md transition">
                Jelajahi Katalog Buku &rarr;
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Left: Cart Items Table (8 cols) -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs space-y-6">
                <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Daftar Buku (<?= $summary['total_items'] ?> item)</span>
                    <form action="/keranjang/kosongkan" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan seluruh isi keranjang?')">
                        <button type="submit" class="text-xs text-rose-600 hover:underline font-semibold">Kosongkan Keranjang</button>
                    </form>
                </div>

                <div class="divide-y divide-gray-100">
                    <?php foreach ($summary['items'] as $item): ?>
                        <div class="py-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <!-- Book Info -->
                            <div class="flex items-center gap-4 min-w-0">
                                <a href="/buku/<?= e($item['slug']) ?>" class="w-16 h-24 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0">
                                    <img src="<?= e($item['cover_image']) ?>" alt="<?= e($item['title']) ?>" class="w-full h-full object-cover">
                                </a>
                                <div class="space-y-1 min-w-0">
                                    <span class="text-[10px] font-bold text-[#234638] bg-[#F8F5EF] px-2 py-0.5 rounded"><?= e($item['category_name']) ?></span>
                                    <a href="/buku/<?= e($item['slug']) ?>" class="font-serif font-bold text-sm text-gray-900 hover:text-[#234638] block truncate max-w-xs">
                                        <?= e($item['title']) ?>
                                    </a>
                                    <p class="text-xs text-gray-500"><?= e($item['author']) ?></p>
                                    <span class="text-xs font-extrabold text-[#234638] block"><?= rupiah($item['price']) ?></span>
                                </div>
                            </div>

                            <!-- Quantity Stepper & Subtotal -->
                            <div class="flex items-center gap-6 self-end sm:self-center">
                                <div class="flex items-center border border-[#EAE8E2] rounded-xl bg-white overflow-hidden">
                                    <button onclick="updateCartItem(<?= $item['id'] ?>, <?= $item['quantity'] - 1 ?>)" class="px-3 py-1.5 text-gray-600 hover:bg-[#F8F5EF] transition font-bold text-xs">-</button>
                                    <span class="w-10 text-center text-xs font-bold text-gray-900"><?= $item['quantity'] ?></span>
                                    <button onclick="updateCartItem(<?= $item['id'] ?>, <?= $item['quantity'] + 1 ?>)" class="px-3 py-1.5 text-gray-600 hover:bg-[#F8F5EF] transition font-bold text-xs" <?= ($item['quantity'] >= $item['stock']) ? 'disabled' : '' ?>>+</button>
                                </div>

                                <div class="text-right min-w-[90px]">
                                    <span class="text-xs font-extrabold text-[#234638] block">
                                        <?= rupiah($item['item_subtotal']) ?>
                                    </span>
                                    <span class="text-[10px] text-gray-400">@ <?= rupiah($item['price']) ?></span>
                                </div>

                                <!-- Remove Button -->
                                <form action="/keranjang/hapus" method="POST">
                                    <input type="hidden" name="book_id" value="<?= $item['id'] ?>">
                                    <button type="submit" class="p-2 text-gray-400 hover:text-rose-600 transition" title="Hapus dari keranjang">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-between items-center text-xs">
                    <a href="/katalog" class="font-bold text-[#234638] hover:underline flex items-center gap-1">
                        &larr; Lanjut Pilih Buku Lainnya
                    </a>
                </div>
            </div>

            <!-- Right: Order Summary Sidebar (4 cols) -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs space-y-6 sticky top-28">
                <h3 class="font-serif font-bold text-base text-[#234638] pb-3 border-b border-gray-100">
                    Ringkasan Belanja
                </h3>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between text-gray-600">
                        <span>Total Jumlah Buku</span>
                        <span class="font-semibold text-gray-900"><?= $summary['total_items'] ?> buku</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Estimasi Total Berat</span>
                        <span class="font-semibold text-gray-900"><?= number_format($summary['total_weight'] / 1000, 2) ?> kg</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal Produk</span>
                        <span class="font-bold text-gray-900"><?= rupiah($summary['subtotal']) ?></span>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100">
                    <div class="flex justify-between items-baseline mb-6">
                        <span class="text-sm font-bold text-gray-900">Total Pembayaran</span>
                        <span class="text-2xl font-serif font-extrabold text-[#234638]">
                            <?= rupiah($summary['subtotal']) ?>
                        </span>
                    </div>

                    <a href="/checkout" class="w-full py-3.5 bg-[#234638] hover:bg-[#193328] text-white font-bold text-sm rounded-xl shadow-lg transition flex items-center justify-center gap-2">
                        <span>Lanjut ke Pembayaran</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>

                <div class="p-4 bg-[#F8F5EF] rounded-2xl text-[11px] text-gray-500 space-y-1">
                    <p class="font-bold text-gray-800">Jaminan MENEMACA:</p>
                    <p>✓ 100% Buku Asli (Original) bergaransi resmi penerbit.</p>
                    <p>✓ Packing kardus tebal dan bubble wrap aman terjamin.</p>
                </div>
            </div>

        </div>
    <?php endif; ?>

</div>

<script>
function updateCartItem(bookId, qty) {
    const formData = new FormData();
    formData.append('book_id', bookId);
    formData.append('quantity', qty);

    fetch('/keranjang/update', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            showToast(data.message, 'error');
        }
    });
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
