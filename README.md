# MENEMACA — Toko Buku Online

> **Tagline:** *"Temukan Makna di Setiap Halaman."*

MENEMACA adalah sistem platform e-commerce toko buku online modern, elegan, dan profesional yang dirancang dengan arsitektur multi-role (Pemilik/Owner, Administrator, dan Pelanggan/Customer). Desain antarmuka terinspirasi dari standar industri toko buku terkemuka (seperti Gramedia dan Mizanstore) dengan identitas visual khas MENEMACA.

---

## 🎨 1. Design System & Identitas Visual

- **Palet Warna Utama:**
  - **Forest Green:** `#234638` (Warna utama identitas, ketenangan, dan wawasan)
  - **Cream:** `#F8F5EF` (Warna latar belakang hangat menyerupai kertas buku)
  - **White:** `#FFFFFF` (Warna kartu, modal, dan elemen fokus)
  - **Sage Green:** `#A8B7A0` (Warna aksen lembut dan highlight)
  - **Warm Gray:** `#EAE8E2` (Border dan pembatas halus)
  - **Charcoal:** `#292D2B` (Tipografi teks utama)
- **Tipografi:**
  - **Heading:** *Playfair Display* (Serif elegan, sastrawi, berwibawa)
  - **Body / Konten:** *Plus Jakarta Sans* / *Inter* (Sans-serif modern, jernih, mudah dibaca)

---

## 👥 2. Sistem Multi-Role & Hak Akses

Sistem membedakan tiga aktor dengan otentikasi ketat dan otorisasi berbasis peran (Role-Based Access Control):

| Role | Akun Awal (seed) | Kata Sandi Awal | Dashboard & Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Pemilik (Owner)** | `owner@menemaca.com` | `owner123` | `/owner/dashboard` — Total Pendapatan, Transaksi, Produk, Pengguna, Admin, Grafik Penjualan 7 Hari, Laporan Keuangan, Manajemen Admin (Tambah/Edit/Nonaktifkan), Laporan Bisnis, Konfigurasi Website. |
| **Admin** | `admin@menemaca.com` | `admin123` | `/admin/dashboard` — Stok Menipis, Pesanan Masuk, Kelola Data Buku (Tambah/Edit/Hapus), Update Resi/Status Pesanan, Moderasi Ulasan, Data Pelanggan. *(Dilarang mengubah akun pemilik).* |
| **Pelanggan (Customer)** | `budi@gmail.com` | `budi123` | `/` (Homepage) — Jelajahi Katalog, Live Search, Keranjang Belanja, Wishlist, Checkout Alamat Lengkap, Lacak Status 7 Tahap, Beri Rating/Ulasan. |

> ⚠️ **Wajib diganti sebelum situs dipublikasikan.** Kata sandi di atas hanya bawaan data awal (seed) untuk pengembangan lokal.
> Tombol "masuk cepat/demo" **sudah dihapus** karena membuka akses Owner/Admin tanpa kata sandi.

### 🔐 Keamanan Login & Sesi
- **Tanpa jalan pintas:** setiap peran wajib memasukkan email + kata sandi. Kolom tidak pernah terisi otomatis.
- **Portal peran:** halaman login punya jalur Pelanggan / Admin / Pemilik. Server memverifikasi bahwa akun benar-benar berperan sesuai jalur yang dipilih.
- **Anti brute-force:** 5 kali gagal per email (atau 20 per IP) dalam 15 menit → dikunci sementara, walau kata sandi berikutnya benar. Registrasi dibatasi 5 per jam per perangkat.
- **Sesi aman:** ID sesi diganti setelah login (anti session-fixation), cookie `HttpOnly` + `SameSite=Lax` (+ `Secure` otomatis di HTTPS), terikat pada browser, dan berakhir otomatis (staf 30 menit tidak aktif, pelanggan 4 jam, maksimal 12 jam).
- **Hak akses selalu dicek ke database:** akun yang dinonaktifkan atau diturunkan perannya langsung kehilangan akses tanpa menunggu login ulang.
- **Kata sandi:** bcrypt (cost 12), minimal 8 karakter berisi huruf+angka, menolak kata sandi umum / mengandung nama atau email. Pesan error tidak membocorkan apakah email terdaftar.
- **Lainnya:** token CSRF di semua form (dirotasi saat login), logout via POST, honeypot anti-bot, header keamanan HTTP, halaman sensitif tidak di-cache.

---

---

## 🌟 3. Fitur Utama Platform

### A. Beranda (Homepage)
1. **Header Toko Buku:** Logo MENEMACA, navigasi Beranda, Katalog, Promo, Blog, Live Search bar otomatis, badge notifikasi Wishlist dan Keranjang, serta menu akun pengguna.
2. **Mega Menu Kategori:** Dropdown navigasi 11 kategori lengkap (*Filsafat, Psikologi, Novel, Agama, Sejarah, Pendidikan, Self Development, Bisnis, Teknologi, Sastra, Sains*) dilengkapi kartu sorotan buku.
3. **Automatic Hero Slider (Autoplay 5 Detik):** 4 banner promosi berganti otomatis secara berkesinambungan (*Welcome to MENEMACA, Best Seller, New Arrivals, Special Promotion*) dengan tombol Previous/Next dan indikator dots interaktif.
4. **5 Bagian Produk Terkurasi:**
   - Produk Terlaris (*Best Seller*)
   - Buku Terbaru (*New Arrivals*)
   - Rekomendasi MENEMACA
   - Buku Pilihan (*Editor's Choice*)
   - Promo Spesial (*Diskon hingga 35%*)

### B. Halaman Detail Buku (Gramedia-Style Layout)
- Cover buku dengan efek bayangan jilid & galeri thumbnail.
- Informasi lengkap: Judul, Penulis, Penerbit, Harga Normal (dicoret), Harga Diskon, Persentase Diskon, Rating bintang, Jumlah terjual, Format buku (Soft Cover / Hard Cover), dan Sisa Stok.
- Quantity Stepper (+/-) dengan batas stok riil.
- Tombol aksi: Tambah ke Wishlist, Tambah ke Keranjang, Beli Sekarang.
- Tab Informasi: Sinopsis/Deskripsi Buku, Tabel Spesifikasi Lengkap (ISBN, Tahun Terbit, Jumlah Halaman, Bahasa, Berat), dan Ulasan Pembeli Terverifikasi.
- Rekomendasi Buku Serupa (kategori sama) & Buku Pilihan.
- **Sticky Purchase Bar:** Bar pembelian mengambang di bawah layar yang muncul otomatis saat pengguna melakukan scroll ke bawah, memuat thumbnail, judul, harga, wishlist, dan tombol beli sekarang.

### C. Sistem Keranjang & Checkout Transaksional
- Keranjang belanja interaktif (tambah, update jumlah, hapus, hitung berat & subtotal).
- Form alamat pengiriman lengkap: Nama penerima, Nomor telepon, Alamat jalan, Kota, Kecamatan, dan Kode Pos (didukung penyimpanan ke Buku Alamat).
- Pilihan kurir pengiriman (JNE Regular, SiCepat BEST, J&T Express, POS Indonesia) dengan kalkulasi ongkos kirim langsung.
- Input kode promo (*MENEMACAHEMAT*, *GRATISONGKIR*, *PESTABUKU10*).
- Metode pembayaran: Transfer Bank (BCA, Mandiri, BRI, BNI), Virtual Account, E-Wallet (GoPay, OVO, ShopeePay, Dana), dan Bayar di Tempat (COD).
- Database Transaction (`BEGIN TRANSACTION` / `COMMIT`) untuk menjamin keamanan stok dan integritas pesanan.

### D. Pelacakan Pesanan 7 Tahap (Order Tracking)
Status pesanan transparan dengan visual stepper progres:
1. `Menunggu Pembayaran`
2. `Pembayaran Dikonfirmasi`
3. `Diproses`
4. `Dikemas`
5. `Dikirim` (menampilkan nomor resi pengiriman kurir)
6. `Selesai` (membuka akses fitur tulis ulasan & rating bintang)
7. `Dibatalkan`

---

## 🗄️ 4. Struktur Database Relasional (17 Tabel, 4 Views, Triggers)

MENEMACA dilengkapi sistem database enterprise yang mendukung **Dual Database Engine** (SQLite & MySQL/MariaDB) secara dinamis:

### A. Tabel Utama (17 Tabel Terelasi Kuat)
1. `roles` (Daftar peran hak akses: owner, admin, customer)
2. `users` (Data akun dengan kata sandi terenkripsi BCRYPT)
3. `categories` (11 kategori buku beserta slug dan ikon)
4. `books` (Spesifikasi buku, harga, diskon, rating, dan stok)
5. `book_images` (Galeri foto cover dan halaman buku)
6. `carts` (Keranjang belanja per pengguna)
7. `cart_items` (Item buku di dalam keranjang belanja)
8. `wishlists` (Daftar keinginan pengguna)
9. `wishlist_items` (Buku yang disimpan dalam wishlist)
10. `orders` (Data pesanan, nomor invoice, alamat pengiriman, dan status)
11. `order_items` (Snapshot rincian buku yang dibeli pada pesanan)
12. `payments` (Informasi metode, kode bayar/VA, status, dan bukti transfer)
13. `shipping_addresses` (Buku alamat tujuan pelanggan)
14. `reviews` (Ulasan dan rating bintang 1-5 pembeli terverifikasi)
15. `promotions` (Kupon promo diskon dan gratis ongkir)
16. `activity_logs` (Audit log aktivitas sistem)
17. `settings` (Konfigurasi identitas toko dan rekening transfer)

### B. Database Views & Otomasi Triggers
- **`v_book_catalog`**: View relasi katalog buku lengkap dengan kategori.
- **`v_sales_summary`**: View ringkasan omset penjualan, total pesanan sukses, dan rerata keranjang.
- **`v_popular_books`**: View peringkat buku terlaris dan akumulasi pendapatan kotor.
- **`v_order_details`**: View denormalized detail pesanan, data pelanggan, dan status pembayaran.
- **`trg_after_review_insert` & `trg_after_review_delete`**: Triggers kalkulasi otomatis rating bintang dan jumlah ulasan pada buku.

---

## 💾 5. Dukungan Dual Database (SQLite & MySQL / phpMyAdmin)

Project MENEMACA dapat berjalan dengan **dua mode database**:

### Mode 1: SQLite (Default — Portabel & Zero-Config)
Langsung berjalan tanpa perlu konfigurasi atau menyalakan service MySQL. Cukup jalankan server dan database langsung aktif di `database/menemaca.sqlite`.

### Mode 2: MySQL / MariaDB (Untuk Laragon, XAMPP, dan phpMyAdmin)
1. Sediakan database MySQL di Laragon / XAMPP.
2. Import file **`database/menemaca_mysql_dump.sql`** ke phpMyAdmin. File ini berisi seluruh DDL skema 17 tabel, 4 views, dan data dummy lengkap dengan password bcrypt.
3. Buka file **`.env`** di folder project dan atur:
   ```env
   DB_DRIVER=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=menemaca
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Sistem otomatis terkoneksi ke MySQL!

### C. CLI Migrator & Database Tool (`database/migrate.php`)
```bash
php database/migrate.php                # Eksekusi migrasi skema
php database/migrate.php --seed         # Migrasi dan seeding data toko
php database/migrate.php --fresh        # Reset database dari awal (Drop & Re-create)
php database/migrate.php --export-mysql # Export data SQLite terkini menjadi dump MySQL
php database/migrate.php --status       # Tampilkan tabel, tipe, dan jumlah record
```

### D. Fitur Web Manajemen Database (Dashboard Owner)
Owner dapat mengakses menu **Manajemen Database** di `/owner/database`:
- 📊 Monitoring status engine aktif, path, ukuran database, dan total data baris.
- 📥 **Download Backup SQLite (.sqlite)** 1-klik.
- 📥 **Export Dump MySQL (.sql)** 1-klik untuk import ke phpMyAdmin.
- 🔄 **Reset & Re-Seed** data awal toko buku.

---

## 🚀 6. Cara Menjalankan Website

### Melalui File Batch:
Cukup klik ganda (double-click) file **`run.bat`** di folder project.

### Melalui Terminal / Command Prompt:
```bash
# Jalankan web server built-in PHP
php -S localhost:8000 -t public public/router.php
```
Buka peramban (browser) di alamat: **`http://localhost:8000`**

### Menjalankan Uji Otomatis (Test Suite):
```bash
php test_suite.php
```
*74/74 assertions test passing 100%.*

---
*Dikembangkan dengan dedikasi untuk kesempurnaan Rekayasa Perangkat Lunak (RPL) Toko Buku MENEMACA.*


---

## 📚 Katalog Buku (+50 per Genre)
Setiap dari 11 genre kini memiliki 50 buku tambahan (total 572 buku). Data di `database/data/books_extra.json`, sampul SVG lokal di `public/images/books/`.
Jalankan ulang kapan saja (aman, tidak menggandakan): `php database/seed_books_extra.php`.
> Judul dan penulis adalah buku nyata, sedangkan **penerbit, ISBN, tahun, harga, stok, rating, dan deskripsi adalah data contoh** untuk keperluan demo. Ganti dengan data asli sebelum dipakai berjualan.
