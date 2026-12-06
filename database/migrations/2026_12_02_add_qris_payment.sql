-- ==========================================================
-- MENEMACA SQL MIGRATION (MySQL 8.0+ / MariaDB 10.3+)
-- Perubahan: Sistem Scan QRIS Toko + Verifikasi Admin
-- Aman dijalankan tanpa menghapus data yang sudah ada
-- ==========================================================

-- 1. Tambah kolom pada tabel `payments`
ALTER TABLE `payments`
    ADD COLUMN IF NOT EXISTS `sender_name` VARCHAR(150) NULL AFTER `proof_image`,
    ADD COLUMN IF NOT EXISTS `rejection_reason` TEXT NULL AFTER `sender_name`,
    ADD COLUMN IF NOT EXISTS `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- 2. Tambah kolom `stock_deducted` pada tabel `orders`
-- Pesanan yang sudah ada sebelumnya otomatis bernilai 1
ALTER TABLE `orders`
    ADD COLUMN IF NOT EXISTS `stock_deducted` TINYINT(1) NOT NULL DEFAULT 1 AFTER `cancellation_reason`;

-- 3. Inisialisasi pengaturan QRIS default pada tabel `settings`
INSERT IGNORE INTO `settings` (`setting_key`, `setting_value`) VALUES
    ('store_qris_image', '/images/qris-menemaca.png'),
    ('qris_merchant_name', 'PT Menemaca Literasi Nusantara'),
    ('qris_enabled', '1'),
    ('cod_enabled', '1');

