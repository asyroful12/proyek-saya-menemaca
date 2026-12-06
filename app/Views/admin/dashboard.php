<?php
$pageTitle = 'Dashboard Operasional Admin';

// Siapkan data JSON untuk grafik Chart.js
$trendDates = [];
$trendRevenues = [];
$trendOrders = [];
if (!empty($stats['sales_trend'])) {
    foreach ($stats['sales_trend'] as $st) {
        $trendDates[] = date('d M', strtotime($st['sale_date']));
        $trendRevenues[] = (float) $st['daily_revenue'];
        $trendOrders[] = (int) $st['order_count'];
    }
}

// Status breakdown data
$statusLabels = [];
$statusCounts = [];
$statusColors = [
    'Menunggu Pembayaran' => '#f59e0b',
    'Pembayaran Dikonfirmasi' => '#3b82f6',
    'Diproses' => '#6366f1',
    'Dikemas' => '#8b5cf6',
    'Dikirim' => '#0ea5e9',
    'Selesai' => '#234638',
    'Dibatalkan' => '#ef4444'
];
$statusColorList = [];
if (!empty($stats['status_distribution'])) {
    foreach ($stats['status_distribution'] as $sd) {
        $statusLabels[] = $sd['status'];
        $statusCounts[] = (int) $sd['count'];
        $statusColorList[] = $statusColors[$sd['status']] ?? '#94a3b8';
    }
}

// Category sales & stock data
$catNames = [];
$catSold = [];
$catStock = [];
if (!empty($stats['category_sales'])) {
    foreach ($stats['category_sales'] as $cs) {
        $catNames[] = $cs['category_name'];
        $catSold[] = (int) $cs['total_sold'];
        $catStock[] = (int) $cs['total_stock'];
    }
}

ob_start();
?>

<div class="space-y-8">

    <!-- Admin Top 6 Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
        
        <!-- 1. Total Produk -->
        <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Total Produk</span>
            <span class="text-2xl font-extrabold text-gray-900 mt-2"><?= $totalProducts ?></span>
            <span class="text-[10px] text-gray-500 block mt-1">Judul buku</span>
        </div>

        <!-- 2. Produk Tersedia -->
        <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Produk Tersedia</span>
            <span class="text-2xl font-extrabold text-emerald-700 mt-2"><?= $availableProducts ?></span>
            <span class="text-[10px] text-emerald-600 block mt-1">Stok &gt; 0</span>
        </div>

        <!-- 3. Stok Menipis -->
        <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Stok Menipis</span>
            <span class="text-2xl font-extrabold text-rose-600 mt-2"><?= $lowStockProducts ?></span>
            <span class="text-[10px] text-rose-600 block mt-1">Sisa &le; 20 buku</span>
        </div>

        <!-- 4. Pesanan Baru -->
        <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Pesanan Baru</span>
            <span class="text-2xl font-extrabold text-amber-700 mt-2"><?= $stats['new_orders'] ?></span>
            <span class="text-[10px] text-amber-600 block mt-1">Perlu konfirmasi</span>
        </div>

        <!-- 5. Pesanan Diproses -->
        <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Pesanan Diproses</span>
            <span class="text-2xl font-extrabold text-blue-700 mt-2"><?= $stats['processing_orders'] ?></span>
            <span class="text-[10px] text-blue-600 block mt-1">Sedang disiapkan</span>
        </div>

        <!-- 6. Pesanan Selesai -->
        <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Pesanan Selesai</span>
            <span class="text-2xl font-extrabold text-[#234638] mt-2"><?= $stats['completed_orders'] ?></span>
            <span class="text-[10px] text-[#234638] block mt-1">Telah diterima</span>
        </div>

    </div>

    <!-- Section: Grafik Operasional & Penjualan (Admin) -->
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-serif font-bold text-[#234638]">Grafik Penjualan & Operasional</h2>
                <p class="text-xs text-gray-500">Visualisasi statistik transaksi harian, status pesanan, dan distribusi stok buku</p>
            </div>
            <span class="px-3 py-1 bg-emerald-50 text-emerald-800 text-[11px] font-bold rounded-full border border-emerald-200">
                Data Real-Time
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- 1. Grafik Tren Penjualan & Transaksi Harian (2 cols) -->
            <div class="lg:col-span-2 bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-gray-100">
                    <div>
                        <h3 class="font-bold text-sm text-gray-900">Tren Penjualan & Volume Pesanan</h3>
                        <p class="text-[11px] text-gray-400">Pendapatan (Rp) dan jumlah pesanan masuk</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs">
                        <span class="flex items-center gap-1.5 text-gray-600 font-medium">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#234638]"></span> Pendapatan
                        </span>
                        <span class="flex items-center gap-1.5 text-gray-600 font-medium">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#E8CD8A]"></span> Jumlah Order
                        </span>
                    </div>
                </div>

                <div class="relative h-72 w-full">
                    <canvas id="adminSalesTrendChart"></canvas>
                </div>
            </div>

            <!-- 2. Grafik Status Operasional Pesanan (1 col) -->
            <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs space-y-4">
                <div class="pb-3 border-b border-gray-100">
                    <h3 class="font-bold text-sm text-gray-900">Distribusi Status Pesanan</h3>
                    <p class="text-[11px] text-gray-400">Komposisi pemenuhan pesanan pelanggan</p>
                </div>

                <div class="relative h-56 w-full flex items-center justify-center">
                    <canvas id="adminOrderStatusChart"></canvas>
                </div>

                <div class="pt-2 border-t border-gray-100 grid grid-cols-2 gap-2 text-[11px]">
                    <div class="p-2 bg-gray-50 rounded-lg text-center">
                        <span class="text-gray-400 block text-[10px]">Total Pesanan</span>
                        <span class="font-extrabold text-gray-900 text-sm"><?= $stats['total_orders'] ?></span>
                    </div>
                    <div class="p-2 bg-emerald-50 rounded-lg text-center">
                        <span class="text-emerald-700 block text-[10px]">Sukses Selesai</span>
                        <span class="font-extrabold text-emerald-800 text-sm"><?= $stats['completed_orders'] ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Grafik Distribusi Stok & Penjualan Kategori -->
        <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-gray-100">
                <div>
                    <h3 class="font-bold text-sm text-gray-900">Performa Kategori: Buku Terjual vs Stok Tersedia</h3>
                    <p class="text-[11px] text-gray-400">Memantau korelasi penjualan dengan persediaan stok di gudang per kategori</p>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span class="flex items-center gap-1.5 text-gray-600 font-medium">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#234638]"></span> Terjual (Qty)
                    </span>
                    <span class="flex items-center gap-1.5 text-gray-600 font-medium">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#A8B7A0]"></span> Stok Gudang
                    </span>
                </div>
            </div>

            <div class="relative h-64 w-full">
                <canvas id="adminCategoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Middle: Low Stock Alerts & Recent Incoming Orders -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Low Stock Alert Box -->
        <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div class="flex items-center gap-2 text-rose-600 font-bold text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <span>Peringatan Stok Menipis (&le; 20)</span>
                </div>
                <a href="/admin/stock" class="text-xs text-[#234638] font-bold hover:underline">Kelola Stok &rarr;</a>
            </div>

            <div class="divide-y divide-gray-100 space-y-3">
                <?php if (empty($lowStockList)): ?>
                    <p class="text-xs text-gray-400 py-6 text-center">Semua stok buku berada dalam jumlah aman.</p>
                <?php else: ?>
                    <?php foreach (array_slice($lowStockList, 0, 5) as $ls): ?>
                        <div class="pt-3 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-gray-900 block"><?= e($ls['title']) ?></span>
                                <span class="text-[11px] text-gray-500"><?= e($ls['category_name']) ?> &bull; <?= e($ls['author']) ?></span>
                            </div>
                            <div class="text-right">
                                <span class="px-2.5 py-1 bg-rose-100 text-rose-800 rounded-lg font-extrabold text-xs">
                                    Sisa: <?= $ls['stock'] ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Incoming Orders -->
        <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <h3 class="font-serif font-bold text-sm text-[#234638]">Pesanan Terbaru Memerlukan Tindakan</h3>
                <a href="/admin/orders" class="text-xs text-[#234638] font-bold hover:underline">Semua Pesanan &rarr;</a>
            </div>

            <div class="divide-y divide-gray-100 space-y-3">
                <?php if (empty($recentOrders)): ?>
                    <p class="text-xs text-gray-400 py-6 text-center">Belum ada pesanan yang masuk.</p>
                <?php else: ?>
                    <?php foreach (array_slice($recentOrders, 0, 5) as $ro): ?>
                        <div class="pt-3 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-bold text-gray-900 block"><?= e($ro['order_number']) ?></span>
                                <span class="text-[11px] text-gray-500"><?= e($ro['customer_name']) ?> (<?= rupiah($ro['total_amount']) ?>)</span>
                            </div>
                            <div>
                                <?= order_status_badge($ro['status']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

</div>

<!-- Inisialisasi Script Chart.js -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rupiahFmt = (val) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val);

    // 1. Grafik Tren Penjualan & Pesanan
    const trendCtx = document.getElementById('adminSalesTrendChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($trendDates) ?>,
                datasets: [
                    {
                        label: 'Pendapatan (Rp)',
                        data: <?= json_encode($trendRevenues) ?>,
                        borderColor: '#234638',
                        backgroundColor: 'rgba(35, 70, 56, 0.12)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#234638',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Jumlah Order',
                        data: <?= json_encode($trendOrders) ?>,
                        type: 'bar',
                        backgroundColor: 'rgba(232, 205, 138, 0.85)',
                        hoverBackgroundColor: '#C9A24D',
                        borderRadius: 6,
                        barThickness: 18,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#193328',
                        padding: 10,
                        titleFont: { size: 12, weight: 'bold' },
                        bodyFont: { size: 11 },
                        cornerRadius: 8,
                        callbacks: {
                            label: function (ctx) {
                                if (ctx.dataset.yAxisID === 'y') {
                                    return ' Pendapatan: ' + rupiahFmt(ctx.raw);
                                }
                                return ' Pesanan: ' + ctx.raw + ' order';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: {
                            font: { size: 10 },
                            callback: function (value) {
                                if (value >= 1000000) return (value / 1000000) + ' Jt';
                                if (value >= 1000) return (value / 1000) + ' Rb';
                                return value;
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: {
                            stepSize: 1,
                            font: { size: 10 }
                        }
                    }
                }
            }
        });
    }

    // 2. Grafik Status Operasional Pesanan
    const statusCtx = document.getElementById('adminOrderStatusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($statusLabels) ?>,
                datasets: [{
                    data: <?= json_encode($statusCounts) ?>,
                    backgroundColor: <?= json_encode($statusColorList) ?>,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 10,
                            padding: 10,
                            font: { size: 10 }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#193328',
                        padding: 8,
                        cornerRadius: 8,
                        callbacks: {
                            label: function (ctx) {
                                return ' ' + ctx.label + ': ' + ctx.raw + ' pesanan';
                            }
                        }
                    }
                }
            }
        });
    }

    // 3. Grafik Distribusi Stok & Penjualan Kategori
    const catCtx = document.getElementById('adminCategoryChart');
    if (catCtx) {
        new Chart(catCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($catNames) ?>,
                datasets: [
                    {
                        label: 'Terjual (Buku)',
                        data: <?= json_encode($catSold) ?>,
                        backgroundColor: '#234638',
                        borderRadius: 6,
                        barThickness: 16
                    },
                    {
                        label: 'Stok Gudang',
                        data: <?= json_encode($catStock) ?>,
                        backgroundColor: '#A8B7A0',
                        borderRadius: 6,
                        barThickness: 16
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#193328',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function (ctx) {
                                return ' ' + ctx.dataset.label + ': ' + ctx.raw.toLocaleString('id-ID') + ' buku';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    },
                    y: {
                        grid: { color: 'rgba(0,0,0,0.05)' },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    }
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/admin.php';
?>
