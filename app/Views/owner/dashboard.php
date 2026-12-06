<?php
$pageTitle = 'Executive Business Dashboard';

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

// Category sales
$catNames = [];
$catRevenue = [];
$catSold = [];
if (!empty($stats['category_sales'])) {
    foreach ($stats['category_sales'] as $cs) {
        $catNames[] = $cs['category_name'];
        $catRevenue[] = (float) $cs['total_revenue'];
        $catSold[] = (int) $cs['total_sold'];
    }
}

// Status breakdown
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

// Top books chart data
$topBookTitles = [];
$topBookSold = [];
if (!empty($stats['top_books'])) {
    foreach ($stats['top_books'] as $tb) {
        $topBookTitles[] = mb_strimwidth($tb['book_title'], 0, 24, '...');
        $topBookSold[] = (int) $tb['total_qty'];
    }
}

ob_start();
?>

<div class="space-y-8">

    <!-- Top KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        
        <!-- 1. Total Pendapatan -->
        <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Total Pendapatan</span>
                <span class="p-2 bg-emerald-100 text-emerald-800 rounded-lg text-xs font-bold">Rp</span>
            </div>
            <div>
                <span class="text-xl font-extrabold text-[#234638]"><?= rupiah($stats['total_revenue']) ?></span>
                <span class="text-[10px] text-emerald-700 block mt-0.5">✓ Dari seluruh pesanan selesai</span>
            </div>
        </div>

        <!-- 2. Total Transaksi -->
        <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Total Transaksi</span>
                <span class="p-2 bg-blue-100 text-blue-800 rounded-lg text-xs font-bold">🛒</span>
            </div>
            <div>
                <span class="text-2xl font-extrabold text-gray-900"><?= $stats['total_orders'] ?></span>
                <span class="text-[10px] text-gray-500 block mt-0.5"><?= $stats['completed_orders'] ?> berhasil diselesaikan</span>
            </div>
        </div>

        <!-- 3. Total Produk -->
        <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Total Produk</span>
                <span class="p-2 bg-purple-100 text-purple-800 rounded-lg text-xs font-bold">📚</span>
            </div>
            <div>
                <span class="text-2xl font-extrabold text-gray-900"><?= $totalProducts ?></span>
                <span class="text-[10px] text-gray-500 block mt-0.5">Judul buku dalam katalog</span>
            </div>
        </div>

        <!-- 4. Total Pengguna -->
        <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Total Pengguna</span>
                <span class="p-2 bg-amber-100 text-amber-800 rounded-lg text-xs font-bold">👥</span>
            </div>
            <div>
                <span class="text-2xl font-extrabold text-gray-900"><?= $totalCustomers ?></span>
                <span class="text-[10px] text-gray-500 block mt-0.5">Pelanggan terdaftar</span>
            </div>
        </div>

        <!-- 5. Total Admin -->
        <div class="p-5 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between text-gray-500 mb-2">
                <span class="text-xs font-bold uppercase tracking-wider">Total Admin</span>
                <span class="p-2 bg-teal-100 text-teal-800 rounded-lg text-xs font-bold">🛡️</span>
            </div>
            <div>
                <span class="text-2xl font-extrabold text-gray-900"><?= $totalAdmins ?></span>
                <span class="text-[10px] text-teal-700 block mt-0.5">Staf operasional aktif</span>
            </div>
        </div>

    </div>

    <!-- Section 1: Executive Sales Trend & Order Status (2 cols + 1 col) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- 1. Grafik Tren Penjualan & Omzet Eksekutif (2 cols) -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-gray-100">
                <div>
                    <h3 class="font-serif font-bold text-lg text-[#234638]">Grafik Pertumbuhan Omzet & Penjualan</h3>
                    <p class="text-xs text-gray-500">Aktivitas volume pesanan dan total pendapatan toko buku</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-3 text-xs">
                        <span class="flex items-center gap-1.5 text-gray-600 font-medium">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#234638]"></span> Omzet (Rp)
                        </span>
                        <span class="flex items-center gap-1.5 text-gray-600 font-medium">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#C9A24D]"></span> Pesanan
                        </span>
                    </div>
                    <a href="/owner/reports" class="text-xs font-bold text-[#234638] hover:underline">Laporan Lengkap &rarr;</a>
                </div>
            </div>

            <!-- Chart.js Trend Line/Bar Combo -->
            <div class="relative h-72 w-full">
                <canvas id="ownerSalesTrendChart"></canvas>
            </div>

            <div class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-100 text-xs">
                <div class="p-3 bg-[#F8F5EF] rounded-xl text-center">
                    <span class="text-gray-500 block">Pesanan Baru</span>
                    <strong class="text-base text-amber-700"><?= $stats['new_orders'] ?></strong>
                </div>
                <div class="p-3 bg-[#F8F5EF] rounded-xl text-center">
                    <span class="text-gray-500 block">Sedang Diproses</span>
                    <strong class="text-base text-blue-700"><?= $stats['processing_orders'] ?></strong>
                </div>
                <div class="p-3 bg-[#F8F5EF] rounded-xl text-center">
                    <span class="text-gray-500 block">Selesai Terkirim</span>
                    <strong class="text-base text-emerald-700"><?= $stats['completed_orders'] ?></strong>
                </div>
            </div>
        </div>

        <!-- 2. Grafik Status Transaksi & Konversi (1 col) -->
        <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-6 flex flex-col justify-between">
            <div>
                <h3 class="font-serif font-bold text-lg text-[#234638]">Status Transaksi</h3>
                <p class="text-xs text-gray-500">Rasio keberhasilan dan status pesanan saat ini</p>
            </div>

            <div class="relative h-56 w-full flex items-center justify-center">
                <canvas id="ownerOrderStatusChart"></canvas>
            </div>

            <div class="pt-4 border-t border-gray-100 space-y-2 text-xs">
                <div class="flex items-center justify-between text-gray-600">
                    <span>Tingkat Penyelesaian:</span>
                    <span class="font-bold text-emerald-700">
                        <?= $stats['total_orders'] > 0 ? round(($stats['completed_orders'] / $stats['total_orders']) * 100) : 0 ?>%
                    </span>
                </div>
                <div class="flex items-center justify-between text-gray-600">
                    <span>Pesanan Dibatalkan:</span>
                    <span class="font-bold text-rose-600"><?= $stats['cancelled_orders'] ?> pesanan</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Section 2: Kategori & Buku Terlaris -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- 3. Grafik Pendapatan per Kategori Buku -->
        <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div>
                    <h3 class="font-serif font-bold text-lg text-[#234638]">Omzet per Kategori Buku</h3>
                    <p class="text-xs text-gray-500">Kontribusi pendapatan bersih dari masing-masing kategori buku</p>
                </div>
                <a href="/owner/categories" class="text-xs font-bold text-[#234638] hover:underline">Kelola Kategori &rarr;</a>
            </div>

            <div class="relative h-64 w-full">
                <canvas id="ownerCategoryRevenueChart"></canvas>
            </div>
        </div>

        <!-- 4. Produk Terlaris (Visual List & Chart) -->
        <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-6">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div>
                    <h3 class="font-serif font-bold text-lg text-[#234638]">Buku Terlaris (Best Seller)</h3>
                    <p class="text-xs text-gray-500">Peringkat 5 buku dengan penjualan tertinggi</p>
                </div>
                <a href="/owner/books" class="text-xs font-bold text-[#234638] hover:underline">Semua Buku &rarr;</a>
            </div>
            
            <div class="divide-y divide-gray-100 space-y-3">
                <?php if (empty($stats['top_books'])): ?>
                    <p class="text-xs text-gray-500 py-6 text-center">Belum ada data penjualan tercatat.</p>
                <?php else: ?>
                    <?php foreach ($stats['top_books'] as $idx => $tb): ?>
                        <div class="pt-3 flex items-center gap-3 text-xs">
                            <span class="w-6 h-6 rounded-full bg-[#F8F5EF] text-[#234638] font-bold text-[11px] flex items-center justify-center flex-shrink-0">
                                #<?= $idx + 1 ?>
                            </span>
                            <img src="<?= e($tb['book_cover']) ?>" alt="Book" class="w-10 h-14 object-cover rounded shadow-xs flex-shrink-0">
                            <div class="min-w-0 flex-grow">
                                <h4 class="font-bold text-gray-900 truncate"><?= e($tb['book_title']) ?></h4>
                                <span class="text-[11px] text-gray-500 block">Terjual: <strong><?= $tb['total_qty'] ?> buku</strong></span>
                                <span class="text-[11px] text-[#234638] font-bold block"><?= rupiah($tb['total_sales']) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- 5. Riwayat Transaksi Terbaru -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <div>
                <h3 class="font-serif font-bold text-lg text-[#234638]">Riwayat Transaksi Terkini</h3>
                <p class="text-xs text-gray-500">Daftar transaksi pelanggan yang baru saja masuk ke sistem</p>
            </div>
            <a href="/owner/orders" class="text-xs font-bold text-[#234638] hover:underline">Lihat Semua Pesanan &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-gray-400 font-bold uppercase text-[10px] border-b border-gray-100 pb-2">
                        <th class="py-3 px-2">No. Pesanan</th>
                        <th class="py-3 px-2">Pelanggan</th>
                        <th class="py-3 px-2">Metode Bayar</th>
                        <th class="py-3 px-2">Total Belanja</th>
                        <th class="py-3 px-2">Status</th>
                        <th class="py-3 px-2 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($recentTransactions as $tx): ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="py-3.5 px-2 font-bold text-gray-900"><?= e($tx['order_number']) ?></td>
                            <td class="py-3.5 px-2">
                                <span class="font-semibold block text-gray-800"><?= e($tx['customer_name']) ?></span>
                                <span class="text-[10px] text-gray-400"><?= e($tx['shipping_city']) ?></span>
                            </td>
                            <td class="py-3.5 px-2">
                                <span class="px-2 py-0.5 bg-gray-100 text-gray-700 rounded text-[10px] font-semibold"><?= e($tx['payment_channel'] ?? 'BCA') ?></span>
                            </td>
                            <td class="py-3.5 px-2 font-extrabold text-[#234638]"><?= rupiah($tx['total_amount']) ?></td>
                            <td class="py-3.5 px-2"><?= order_status_badge($tx['status']) ?></td>
                            <td class="py-3.5 px-2 text-right">
                                <a href="/pesanan/<?= e($tx['order_number']) ?>" class="px-3 py-1.5 bg-[#F8F5EF] hover:bg-[#234638] text-[#234638] hover:text-white rounded-lg font-bold transition">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Inisialisasi Script Chart.js Owner -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rupiahFmt = (val) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val);

    // 1. Grafik Tren Omzet & Pesanan Eksekutif
    const salesTrendCtx = document.getElementById('ownerSalesTrendChart');
    if (salesTrendCtx) {
        new Chart(salesTrendCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode($trendDates) ?>,
                datasets: [
                    {
                        label: 'Omzet Penjualan (Rp)',
                        data: <?= json_encode($trendRevenues) ?>,
                        borderColor: '#234638',
                        backgroundColor: 'rgba(35, 70, 56, 0.12)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#234638',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Jumlah Pesanan',
                        data: <?= json_encode($trendOrders) ?>,
                        type: 'bar',
                        backgroundColor: 'rgba(201, 162, 77, 0.85)',
                        hoverBackgroundColor: '#C9A24D',
                        borderRadius: 6,
                        barThickness: 20,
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
                        cornerRadius: 8,
                        titleFont: { size: 12, weight: 'bold' },
                        callbacks: {
                            label: function (ctx) {
                                if (ctx.dataset.yAxisID === 'y') {
                                    return ' Omzet: ' + rupiahFmt(ctx.raw);
                                }
                                return ' Pesanan: ' + ctx.raw + ' order';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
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

    // 2. Grafik Status Transaksi
    const statusCtx = document.getElementById('ownerOrderStatusChart');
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
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 10,
                            padding: 8,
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

    // 3. Grafik Omzet per Kategori Buku
    const catRevenueCtx = document.getElementById('ownerCategoryRevenueChart');
    if (catRevenueCtx) {
        new Chart(catRevenueCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($catNames) ?>,
                datasets: [{
                    label: 'Omzet (Rp)',
                    data: <?= json_encode($catRevenue) ?>,
                    backgroundColor: '#234638',
                    hoverBackgroundColor: '#193328',
                    borderRadius: 8,
                    barThickness: 22
                }]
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
                                return ' Omzet: ' + rupiahFmt(ctx.raw);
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
                        ticks: {
                            font: { size: 10 },
                            callback: function (val) {
                                if (val >= 1000000) return (val / 1000000) + ' Jt';
                                if (val >= 1000) return (val / 1000) + ' Rb';
                                return val;
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/owner.php';
?>
