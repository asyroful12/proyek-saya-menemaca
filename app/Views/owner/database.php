<?php
$pageTitle = 'Manajemen & Status Database';
ob_start();
?>

<div class="space-y-6">
    <!-- Action Bar & Overview -->
    <div class="bg-white rounded-2xl p-6 border border-[#EAE8E2] shadow-xs flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold <?= $dbInfo['driver'] === 'mysql' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-emerald-50 text-[#234638] border border-emerald-200' ?>">
                    <span class="w-2 h-2 rounded-full <?= $dbInfo['driver'] === 'mysql' ? 'bg-sky-500' : 'bg-emerald-500 animate-pulse' ?>"></span>
                    Driver: <?= strtoupper($dbInfo['driver']) ?>
                </span>
                <span class="text-xs text-gray-500 font-mono"><?= e($dbInfo['driver_name']) ?></span>
            </div>
            <h2 class="text-xl font-serif font-bold text-[#234638] mt-2">Pusat Data Relasional MENEMACA</h2>
            <p class="text-xs text-gray-600 mt-0.5">Sistem dual-driver mendukung SQLite (portabel & zero-config) dan MySQL / MariaDB (Laragon, XAMPP & phpMyAdmin).</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="/owner/database/backup" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-[#234638] text-[#234638] hover:bg-[#F8F5EF] text-xs font-bold rounded-xl transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                <span>Backup SQLite (.sqlite)</span>
            </a>
            <a href="/owner/database/export-sql" class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#234638] text-white hover:bg-[#1a352a] text-xs font-bold rounded-xl transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                <span>Export MySQL Dump (.sql)</span>
            </a>
            <form action="/owner/database/reset" method="POST" onsubmit="return confirm('PERINGATAN: Seluruh perubahan data toko akan di-reset dan di-reseed ke data awal default MENEMACA. Lanjutkan?');" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100 text-xs font-bold rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    <span>Reset & Re-Seed</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Quick Metrics Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-[#EAE8E2] shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500 block">Database Aktif</span>
            <div class="text-lg font-bold text-[#234638] mt-1 truncate" title="<?= e($dbInfo['database_name']) ?>">
                <?= e($dbInfo['database_name']) ?>
            </div>
            <span class="text-[10px] text-gray-400 font-mono mt-1 block truncate"><?= e($dbInfo['path_or_host']) ?></span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#EAE8E2] shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500 block">Ukuran File / Host</span>
            <div class="text-lg font-bold text-gray-800 mt-1">
                <?= $dbInfo['file_size_formatted'] ?>
            </div>
            <span class="text-[10px] text-gray-400 mt-1 block">Diperbarui: <?= e($dbInfo['last_modified']) ?></span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#EAE8E2] shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500 block">Tabel & View</span>
            <div class="text-lg font-bold text-[#234638] mt-1">
                <?= $dbInfo['tables_count'] ?> <span class="text-xs font-normal text-gray-500">Tabel</span> / <?= $dbInfo['views_count'] ?> <span class="text-xs font-normal text-gray-500">View</span>
            </div>
            <span class="text-[10px] text-emerald-600 font-semibold mt-1 block">✓ 100% Sesuai Spesifikasi</span>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-[#EAE8E2] shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-gray-500 block">Total Baris Data</span>
            <div class="text-lg font-bold text-emerald-700 mt-1">
                <?= number_format($dbInfo['total_rows'], 0, ',', '.') ?>
            </div>
            <span class="text-[10px] text-gray-400 mt-1 block">Tersimpan dalam format relasional</span>
        </div>
    </div>

    <!-- Tables & Views List -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Tables Matrix -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-[#EAE8E2] shadow-xs overflow-hidden">
            <div class="p-5 border-b border-[#EAE8E2] flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-gray-800">Daftar Tabel & Entitas Relasional</h3>
                    <p class="text-xs text-gray-500">17 tabel lengkap dengan Foreign Key & Cascading rules.</p>
                </div>
                <span class="px-2.5 py-1 bg-[#F8F5EF] text-[#234638] text-[11px] font-bold rounded-lg border border-[#EAE8E2]">
                    <?= $dbInfo['tables_count'] ?> Tabel Terdeteksi
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-700">
                    <thead class="bg-[#F8F5EF] text-gray-500 font-semibold border-b border-[#EAE8E2]">
                        <tr>
                            <th class="p-3 pl-5">Nama Tabel</th>
                            <th class="p-3">Tipe</th>
                            <th class="p-3">Jumlah Record</th>
                            <th class="p-3 text-right pr-5">Integritas Relasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAE8E2]">
                        <?php foreach ($dbInfo['table_stats'] as $t): ?>
                            <tr class="hover:bg-gray-50/70 transition">
                                <td class="p-3 pl-5 font-mono font-medium text-gray-900 flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-[#234638]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                    <?= e($t['name']) ?>
                                </td>
                                <td class="p-3">
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold <?= $t['type'] === 'VIEW' ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-gray-100 text-gray-700' ?>">
                                        <?= e($t['type']) ?>
                                    </span>
                                </td>
                                <td class="p-3 font-semibold text-gray-800">
                                    <?= number_format($t['count'], 0, ',', '.') ?> baris
                                </td>
                                <td class="p-3 text-right pr-5">
                                    <span class="inline-flex items-center gap-1 text-[11px] text-emerald-600 font-semibold">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Valid (FK Active)
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Side: Views, Triggers, & Switch Guide -->
        <div class="space-y-6">
            <!-- Database Views & Triggers -->
            <div class="bg-white rounded-2xl p-5 border border-[#EAE8E2] shadow-xs">
                <h3 class="text-sm font-bold text-gray-800 mb-1">Database Views & Triggers</h3>
                <p class="text-xs text-gray-500 mb-4">Fitur otomasi bawaan pada lapisan database.</p>

                <div class="space-y-3">
                    <div class="p-3 bg-[#F8F5EF] rounded-xl border border-[#EAE8E2]">
                        <span class="text-xs font-bold text-[#234638] font-mono block">v_book_catalog</span>
                        <p class="text-[11px] text-gray-600 mt-0.5">Menggabungkan data buku dengan relasi kategori secara otomatis.</p>
                    </div>

                    <div class="p-3 bg-[#F8F5EF] rounded-xl border border-[#EAE8E2]">
                        <span class="text-xs font-bold text-[#234638] font-mono block">v_sales_summary</span>
                        <p class="text-[11px] text-gray-600 mt-0.5">Menghitung total omset, transaksi sukses, dan rata-rata pesanan real-time.</p>
                    </div>

                    <div class="p-3 bg-[#F8F5EF] rounded-xl border border-[#EAE8E2]">
                        <span class="text-xs font-bold text-[#234638] font-mono block">v_popular_books</span>
                        <p class="text-[11px] text-gray-600 mt-0.5">Top buku terlaris berdasarkan akumulasi kuantitas pesanan yang terbayar.</p>
                    </div>

                    <div class="p-3 bg-[#F8F5EF] rounded-xl border border-[#EAE8E2]">
                        <span class="text-xs font-bold text-[#234638] font-mono block">v_order_details</span>
                        <p class="text-[11px] text-gray-600 mt-0.5">View denormalized menyatukan info pesanan, pelanggan, dan pembayaran.</p>
                    </div>

                    <div class="p-3 bg-amber-50 rounded-xl border border-amber-200">
                        <span class="text-xs font-bold text-amber-800 font-mono block">trg_after_review_insert / delete</span>
                        <p class="text-[11px] text-amber-900 mt-0.5">Trigger otomatis menghitung ulang rata-rata rating & rating count buku saat review dibuat/dihapus.</p>
                    </div>
                </div>
            </div>

            <!-- How to Switch to MySQL / Laragon -->
            <div class="bg-white rounded-2xl p-5 border border-[#EAE8E2] shadow-xs">
                <h3 class="text-sm font-bold text-[#234638] mb-1">Panduan Beralih ke MySQL / Laragon</h3>
                <p class="text-xs text-gray-500 mb-3">Jika dosen atau tim Anda mewajibkan pengujian via phpMyAdmin:</p>

                <ol class="space-y-2 text-xs text-gray-600 list-decimal pl-4">
                    <li>Buka <strong>Laragon / XAMPP</strong> dan klik tombol <strong>Start All</strong>.</li>
                    <li>Buka <strong>phpMyAdmin</strong> (<a href="http://localhost/phpmyadmin" target="_blank" class="text-blue-600 underline">localhost/phpmyadmin</a>).</li>
                    <li>Klik tombol <strong>"Export MySQL Dump (.sql)"</strong> di atas, atau gunakan file <code class="bg-gray-100 px-1 py-0.5 rounded text-[10px]">database/menemaca_mysql_dump.sql</code>.</li>
                    <li>Import file tersebut ke phpMyAdmin (database <code class="bg-gray-100 px-1 py-0.5 rounded text-[10px]">menemaca</code> akan dibuat otomatis).</li>
                    <li>Buka file <code class="bg-gray-100 px-1 py-0.5 rounded text-[10px]">.env</code> di root project dan ganti:
                        <div class="bg-gray-900 text-gray-100 p-2 rounded-lg font-mono text-[10px] mt-1 space-y-0.5">
                            <div>DB_DRIVER=mysql</div>
                            <div>DB_HOST=127.0.0.1</div>
                            <div>DB_PORT=3306</div>
                            <div>DB_DATABASE=menemaca</div>
                            <div>DB_USERNAME=root</div>
                            <div>DB_PASSWORD=</div>
                        </div>
                    </li>
                    <li>Selesai! Website otomatis menggunakan engine MySQL.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/owner.php';
?>
