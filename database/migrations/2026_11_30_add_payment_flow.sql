-- ==========================================================
-- MENEMACA MIGRATION: ADD PAYMENT FLOW & E-BOOK SUPPORT
-- Tanggal: 30 November 2026
-- Aman dijalankan ulang (Idempotent)
-- ==========================================================

-- 1. Penambahan Kolom pada Tabel PAYMENTS (Midtrans Gateway & Verifikasi Manual)
-- Catatan untuk MySQL 8.0+: Didukung klausa IF NOT EXISTS
-- Untuk kompatibilitas SQLite / MySQL lama, gunakan migrasi PHP runner.

-- Kolom pembayaran tambahan:
-- - order_id_gateway: ID transaksi gateway Midtrans (misal: MNM-20261130-XXXX)
-- - snap_token: Token Midtrans Snap untuk popup pembayaran
-- - snap_redirect_url: URL redirect Midtrans (jika Snap modal dialihkan)
-- - expired_at: Batas waktu pelunasan pembayaran (misal 24 jam)
-- - notification_payload: Raw JSON respon webhook Midtrans
-- - rejection_reason: Alasan penolakan bukti transfer manual oleh admin
-- - updated_at: Waktu pembaruan status pembayaran

-- 2. Penambahan Kolom pada Tabel BOOKS:
-- - ebook_file: Nama/path file e-book yang tersimpan di storage/ebooks/

-- 3. Indeks Tambahan:
-- CREATE INDEX idx_payments_gateway ON payments(order_id_gateway);
-- CREATE INDEX idx_payments_status ON payments(payment_status);
-- CREATE INDEX idx_payments_expired ON payments(expired_at);
