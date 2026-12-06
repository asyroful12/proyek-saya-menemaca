-- ==========================================================
-- MENEMACA DATABASE SCHEMA (SQLite & Standard SQL)
-- E-Commerce Toko Buku Online "Temukan Makna di Setiap Halaman"
-- Multi-Role: Owner, Admin, Customer
-- ==========================================================

PRAGMA foreign_keys = ON;

-- 1. ROLES
CREATE TABLE IF NOT EXISTS roles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE, -- 'owner', 'admin', 'customer'
    display_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 2. USERS
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    role_id INTEGER NOT NULL,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30),
    password VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) DEFAULT '/images/default-avatar.png',
    status VARCHAR(20) DEFAULT 'active', -- 'active', 'inactive'
    remember_token VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
);
CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
CREATE INDEX IF NOT EXISTS idx_users_role ON users(role_id);

-- 3. CATEGORIES
CREATE TABLE IF NOT EXISTS categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT,
    icon VARCHAR(50) DEFAULT 'book',
    is_active INTEGER DEFAULT 1,
    display_order INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_categories_slug ON categories(slug);

-- 4. BOOKS
CREATE TABLE IF NOT EXISTS books (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    category_id INTEGER NOT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(280) NOT NULL UNIQUE,
    author VARCHAR(150) NOT NULL,
    publisher VARCHAR(150) NOT NULL,
    publication_year INTEGER NOT NULL,
    isbn VARCHAR(50) NOT NULL,
    pages INTEGER NOT NULL DEFAULT 200,
    language VARCHAR(50) DEFAULT 'Bahasa Indonesia',
    weight_gram INTEGER DEFAULT 350,
    format VARCHAR(50) DEFAULT 'Soft Cover', -- 'Soft Cover', 'Hard Cover', 'E-book'
    normal_price REAL NOT NULL,
    discount_percent INTEGER DEFAULT 0,
    price REAL NOT NULL,
    stock INTEGER NOT NULL DEFAULT 0,
    sold_count INTEGER NOT NULL DEFAULT 0,
    rating REAL DEFAULT 5.0,
    rating_count INTEGER DEFAULT 0,
    description TEXT,
    cover_image VARCHAR(255) NOT NULL,
    is_featured INTEGER DEFAULT 0,
    is_bestseller INTEGER DEFAULT 0,
    is_new_arrival INTEGER DEFAULT 0,
    is_recommendation INTEGER DEFAULT 0,
    is_active INTEGER DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);
CREATE INDEX IF NOT EXISTS idx_books_slug ON books(slug);
CREATE INDEX IF NOT EXISTS idx_books_category ON books(category_id);
CREATE INDEX IF NOT EXISTS idx_books_bestseller ON books(is_bestseller);
CREATE INDEX IF NOT EXISTS idx_books_new_arrival ON books(is_new_arrival);

-- 5. BOOK_IMAGES
CREATE TABLE IF NOT EXISTS book_images (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    book_id INTEGER NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary INTEGER DEFAULT 0,
    display_order INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_book_images_book ON book_images(book_id);

-- 6. CARTS
CREATE TABLE IF NOT EXISTS carts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER UNIQUE,
    session_id VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_carts_user ON carts(user_id);

-- 7. CART_ITEMS
CREATE TABLE IF NOT EXISTS cart_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    cart_id INTEGER NOT NULL,
    book_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    UNIQUE(cart_id, book_id)
);
CREATE INDEX IF NOT EXISTS idx_cart_items_cart ON cart_items(cart_id);

-- 8. WISHLISTS
CREATE TABLE IF NOT EXISTS wishlists (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_wishlists_user ON wishlists(user_id);

-- 9. WISHLIST_ITEMS
CREATE TABLE IF NOT EXISTS wishlist_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    wishlist_id INTEGER NOT NULL,
    book_id INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (wishlist_id) REFERENCES wishlists(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    UNIQUE(wishlist_id, book_id)
);
CREATE INDEX IF NOT EXISTS idx_wishlist_items_wishlist ON wishlist_items(wishlist_id);

-- 10. ORDERS
CREATE TABLE IF NOT EXISTS orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    user_id INTEGER NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Menunggu Pembayaran',
    -- Status states:
    -- 1. 'Menunggu Pembayaran'
    -- 2. 'Pembayaran Dikonfirmasi'
    -- 3. 'Diproses'
    -- 4. 'Dikemas'
    -- 5. 'Dikirim'
    -- 6. 'Selesai'
    -- 7. 'Dibatalkan'
    subtotal REAL NOT NULL,
    shipping_cost REAL NOT NULL DEFAULT 0,
    discount_amount REAL NOT NULL DEFAULT 0,
    total_amount REAL NOT NULL,
    shipping_courier VARCHAR(100) DEFAULT 'JNE Regular',
    tracking_number VARCHAR(100),
    recipient_name VARCHAR(150) NOT NULL,
    recipient_phone VARCHAR(30) NOT NULL,
    shipping_address TEXT NOT NULL,
    shipping_city VARCHAR(100) NOT NULL,
    shipping_district VARCHAR(100) NOT NULL,
    shipping_postal_code VARCHAR(20) NOT NULL,
    notes TEXT,
    cancellation_reason TEXT,
    stock_deducted INTEGER NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);
CREATE INDEX IF NOT EXISTS idx_orders_user ON orders(user_id);
CREATE INDEX IF NOT EXISTS idx_orders_number ON orders(order_number);
CREATE INDEX IF NOT EXISTS idx_orders_status ON orders(status);

-- 11. ORDER_ITEMS
CREATE TABLE IF NOT EXISTS order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL,
    book_id INTEGER NOT NULL,
    book_title VARCHAR(255) NOT NULL,
    book_author VARCHAR(150),
    book_cover VARCHAR(255),
    book_price REAL NOT NULL,
    quantity INTEGER NOT NULL,
    subtotal REAL NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE RESTRICT
);
CREATE INDEX IF NOT EXISTS idx_order_items_order ON order_items(order_id);

-- 12. PAYMENTS
CREATE TABLE IF NOT EXISTS payments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL UNIQUE,
    payment_method VARCHAR(50) NOT NULL, -- 'QRIS', 'Bank Transfer', 'COD'
    payment_channel VARCHAR(50) NOT NULL, -- 'QRIS', 'BCA', 'Mandiri', 'BRI', 'BNI', 'COD'
    account_number VARCHAR(100),
    amount REAL NOT NULL,
    payment_status VARCHAR(30) NOT NULL DEFAULT 'pending', -- 'pending', 'waiting_verification', 'confirmed', 'rejected', 'failed', 'refunded'
    proof_image VARCHAR(255),
    sender_name VARCHAR(150),
    rejection_reason TEXT,
    paid_at DATETIME,
    confirmed_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_payments_order ON payments(order_id);

-- 13. SHIPPING_ADDRESSES
CREATE TABLE IF NOT EXISTS shipping_addresses (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    label VARCHAR(50) DEFAULT 'Rumah',
    recipient_name VARCHAR(150) NOT NULL,
    phone_number VARCHAR(30) NOT NULL,
    street_address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    district VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    is_primary INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_shipping_addresses_user ON shipping_addresses(user_id);

-- 14. REVIEWS
CREATE TABLE IF NOT EXISTS reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER,
    book_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    rating INTEGER NOT NULL CHECK(rating >= 1 AND rating <= 5),
    comment TEXT NOT NULL,
    is_verified_purchase INTEGER DEFAULT 1,
    status VARCHAR(30) DEFAULT 'approved', -- 'approved', 'pending', 'hidden'
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS idx_reviews_book ON reviews(book_id);
CREATE INDEX IF NOT EXISTS idx_reviews_user ON reviews(user_id);

-- 15. PROMOTIONS
CREATE TABLE IF NOT EXISTS promotions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code VARCHAR(50) NOT NULL UNIQUE,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    discount_type VARCHAR(20) NOT NULL DEFAULT 'percentage', -- 'percentage', 'fixed'
    discount_value REAL NOT NULL,
    min_spend REAL DEFAULT 0,
    max_discount REAL DEFAULT 0,
    start_date DATE,
    end_date DATE,
    is_active INTEGER DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX IF NOT EXISTS idx_promotions_code ON promotions(code);

-- 16. ACTIVITY_LOGS
CREATE TABLE IF NOT EXISTS activity_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    action VARCHAR(100) NOT NULL,
    description TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
CREATE INDEX IF NOT EXISTS idx_activity_logs_user ON activity_logs(user_id);

-- 17. SETTINGS (Store Information & Configuration)
CREATE TABLE IF NOT EXISTS settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ==========================================================
-- 18. DATABASE VIEWS
-- ==========================================================

-- View A: Katalog Buku Lengkap dengan Informasi Kategori
CREATE VIEW IF NOT EXISTS v_book_catalog AS
SELECT 
    b.id,
    b.title,
    b.slug,
    b.author,
    b.publisher,
    b.publication_year,
    b.isbn,
    b.format,
    b.normal_price,
    b.discount_percent,
    b.price,
    b.stock,
    b.sold_count,
    b.rating,
    b.rating_count,
    b.cover_image,
    b.is_featured,
    b.is_bestseller,
    b.is_new_arrival,
    b.is_recommendation,
    b.is_active,
    c.id AS category_id,
    c.name AS category_name,
    c.slug AS category_slug
FROM books b
JOIN categories c ON b.category_id = c.id;

-- View B: Ringkasan Penjualan Eksekutif
CREATE VIEW IF NOT EXISTS v_sales_summary AS
SELECT 
    COUNT(id) AS total_orders,
    SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS completed_orders,
    SUM(CASE WHEN status = 'Dibatalkan' THEN 1 ELSE 0 END) AS cancelled_orders,
    COALESCE(SUM(CASE WHEN status = 'Selesai' THEN total_amount ELSE 0 END), 0) AS total_revenue,
    COALESCE(AVG(CASE WHEN status = 'Selesai' THEN total_amount ELSE NULL END), 0) AS average_order_value
FROM orders;

-- View C: Top 10 Buku Paling Banyak Dipesan
CREATE VIEW IF NOT EXISTS v_popular_books AS
SELECT 
    b.id,
    b.title,
    b.slug,
    b.author,
    b.price,
    b.cover_image,
    c.name AS category_name,
    COALESCE(SUM(oi.quantity), 0) AS ordered_quantity,
    COALESCE(SUM(oi.subtotal), 0) AS total_gross_sales,
    b.stock
FROM books b
JOIN categories c ON b.category_id = c.id
LEFT JOIN order_items oi ON b.id = oi.book_id
LEFT JOIN orders o ON oi.order_id = o.id AND o.status != 'Dibatalkan'
GROUP BY b.id
ORDER BY ordered_quantity DESC;

-- View D: Detail Pesanan Lengkap dengan Pelanggan & Pembayaran
CREATE VIEW IF NOT EXISTS v_order_details AS
SELECT 
    o.id AS order_id,
    o.order_number,
    o.status AS order_status,
    o.created_at AS order_date,
    o.total_amount,
    o.recipient_name,
    o.recipient_phone,
    o.shipping_city,
    o.shipping_courier,
    o.tracking_number,
    u.id AS customer_id,
    u.name AS customer_name,
    u.email AS customer_email,
    p.payment_method,
    p.payment_channel,
    p.payment_status,
    (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) AS total_items
FROM orders o
JOIN users u ON o.user_id = u.id
LEFT JOIN payments p ON o.id = p.order_id;

-- ==========================================================
-- 19. TRIGGERS
-- ==========================================================

-- Trigger A: Auto Recalculate Book Rating Saat Review Baru Masuk
CREATE TRIGGER IF NOT EXISTS trg_after_review_insert
AFTER INSERT ON reviews
WHEN NEW.status = 'approved'
BEGIN
    UPDATE books 
    SET rating = ROUND((SELECT AVG(rating) FROM reviews WHERE book_id = NEW.book_id AND status = 'approved'), 1),
        rating_count = (SELECT COUNT(id) FROM reviews WHERE book_id = NEW.book_id AND status = 'approved')
    WHERE id = NEW.book_id;
END;

-- Trigger B: Auto Recalculate Book Rating Saat Review Dihapus
CREATE TRIGGER IF NOT EXISTS trg_after_review_delete
AFTER DELETE ON reviews
BEGIN
    UPDATE books 
    SET rating = COALESCE(ROUND((SELECT AVG(rating) FROM reviews WHERE book_id = OLD.book_id AND status = 'approved'), 1), 5.0),
        rating_count = (SELECT COUNT(id) FROM reviews WHERE book_id = OLD.book_id AND status = 'approved')
    WHERE id = OLD.book_id;
END;


-- 13. LOGIN_ATTEMPTS (pembatas percobaan login/registrasi - anti brute-force)
CREATE TABLE IF NOT EXISTS login_attempts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    scope VARCHAR(20) NOT NULL,
    identifier VARCHAR(190) NOT NULL,
    ip_address VARCHAR(45),
    created_ts INTEGER NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_attempts_lookup ON login_attempts(scope, identifier, created_ts);
