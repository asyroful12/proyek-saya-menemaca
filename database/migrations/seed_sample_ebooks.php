<?php
require_once __DIR__ . '/../../app/Config/App.php';
require_once __DIR__ . '/../../app/Config/Database.php';

use App\Config\Database;

$ebooksDir = __DIR__ . '/../../storage/ebooks';
if (!is_dir($ebooksDir)) {
    mkdir($ebooksDir, 0755, true);
}

// Minimal valid PDF generator
function createSimplePdf(string $title, string $author, string $filePath): void {
    $content = "%PDF-1.4\n" .
        "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj\n" .
        "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj\n" .
        "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >> endobj\n" .
        "4 0 obj << /Length 200 >> stream\n" .
        "BT /F1 24 Tf 50 750 Td (" . addcslashes($title, "()\n\r\\") . ") Tj ET\n" .
        "BT /F1 14 Tf 50 710 Td (Penulis: " . addcslashes($author, "()\n\r\\") . ") Tj ET\n" .
        "BT /F1 11 Tf 50 670 Td (E-Book Resmi Pembelian MENEMACA Toko Buku Online) Tj ET\n" .
        "BT /F1 10 Tf 50 640 Td (Selamat membaca dan menemukan makna di setiap halaman.) Tj ET\n" .
        "endstream\nendobj\n" .
        "5 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj\n" .
        "xref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000263 00000 n \n0000000516 00000 n \n" .
        "trailer << /Size 6 /Root 1 0 R >>\nstartxref\n593\n%%EOF";

    file_put_contents($filePath, $content);
}

createSimplePdf(
    "Filosofi Teras (E-Book Edition)",
    "Henry Manampiring",
    $ebooksDir . '/filosofi_teras_ebook.pdf'
);

createSimplePdf(
    "Clean Code (E-Book Edition)",
    "Robert C. Martin",
    $ebooksDir . '/clean_code_ebook.pdf'
);

// Update a book to E-book format in the database for testing
Database::execute(
    "UPDATE books SET format = 'E-book', ebook_file = 'filosofi_teras_ebook.pdf' WHERE slug = 'filosofi-teras' OR id = 1"
);

Database::execute(
    "UPDATE books SET format = 'E-book', ebook_file = 'clean_code_ebook.pdf' WHERE slug = 'clean-code' OR id = 10"
);

echo "✓ File e-book sample berhasil dibuat dan dikaitkan ke database!\n";
