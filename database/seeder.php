<?php
require_once __DIR__ . '/../app/Config/Database.php';

use App\Config\Database;

echo "=== Initializing MENEMACA Database ===\n";

$db = Database::getConnection();

// Execute schema
$schema = file_get_contents(__DIR__ . '/schema.sql');
$db->exec($schema);
echo "✓ Schema executed successfully.\n";

// 1. Roles
$roles = [
    ['name' => 'owner', 'display_name' => 'Pemilik Toko (Owner)', 'description' => 'Akses tertinggi sistem, mengelola seluruh aspek bisnis, keuangan, dan staf.'],
    ['name' => 'admin', 'display_name' => 'Administrator', 'description' => 'Mengelola operasional toko, data buku, stok, pesanan, dan ulasan.'],
    ['name' => 'customer', 'display_name' => 'Pelanggan (Customer)', 'description' => 'Pengguna toko buku online yang mencari dan membeli buku.']
];

foreach ($roles as $role) {
    $exists = Database::fetch("SELECT id FROM roles WHERE name = ?", [$role['name']]);
    if (!$exists) {
        Database::execute(
            "INSERT INTO roles (name, display_name, description) VALUES (?, ?, ?)",
            [$role['name'], $role['display_name'], $role['description']]
        );
    }
}
echo "✓ Roles seeded.\n";

$ownerRole = Database::fetch("SELECT id FROM roles WHERE name = 'owner'")['id'];
$adminRole = Database::fetch("SELECT id FROM roles WHERE name = 'admin'")['id'];
$customerRole = Database::fetch("SELECT id FROM roles WHERE name = 'customer'")['id'];

// 2. Users
$users = [
    [
        'role_id' => $ownerRole,
        'name' => 'Hendra Setiawan (Owner)',
        'email' => 'owner@menemaca.com',
        'phone' => '081122334455',
        'password' => password_hash('owner123', PASSWORD_BCRYPT),
        'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80',
        'status' => 'active'
    ],
    [
        'role_id' => $adminRole,
        'name' => 'Dewi Lestari (Admin)',
        'email' => 'admin@menemaca.com',
        'phone' => '081233445566',
        'password' => password_hash('admin123', PASSWORD_BCRYPT),
        'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300&q=80',
        'status' => 'active'
    ],
    [
        'role_id' => $customerRole,
        'name' => 'Budi Santoso',
        'email' => 'budi@gmail.com',
        'phone' => '081234567890',
        'password' => password_hash('budi123', PASSWORD_BCRYPT),
        'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80',
        'status' => 'active'
    ],
    [
        'role_id' => $customerRole,
        'name' => 'Siti Rahmawati',
        'email' => 'siti@gmail.com',
        'phone' => '081298765432',
        'password' => password_hash('siti123', PASSWORD_BCRYPT),
        'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=300&q=80',
        'status' => 'active'
    ],
    [
        'role_id' => $customerRole,
        'name' => 'Ahmad Fauzi',
        'email' => 'ahmad@gmail.com',
        'phone' => '085612345678',
        'password' => password_hash('ahmad123', PASSWORD_BCRYPT),
        'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
        'status' => 'active'
    ]
];

foreach ($users as $user) {
    $exists = Database::fetch("SELECT id FROM users WHERE email = ?", [$user['email']]);
    if (!$exists) {
        Database::execute(
            "INSERT INTO users (role_id, name, email, phone, password, avatar, status) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$user['role_id'], $user['name'], $user['email'], $user['phone'], $user['password'], $user['avatar'], $user['status']]
        );
    }
}
echo "✓ Users seeded.\n";

// 3. Categories
$categories = [
    ['name' => 'Filsafat', 'slug' => 'filsafat', 'description' => 'Buku-buku pemikiran, logika, etika, dan makna eksistensi manusia.', 'icon' => 'brain'],
    ['name' => 'Psikologi', 'slug' => 'psikologi', 'description' => 'Memahami pikiran, perilaku manusia, emosi, dan kesehatan mental.', 'icon' => 'activity'],
    ['name' => 'Novel', 'slug' => 'novel', 'description' => 'Kisah fiksi mendalam yang menggugah imajinasi dan rasa.', 'icon' => 'book-open'],
    ['name' => 'Agama', 'slug' => 'agama', 'description' => 'Spiritualitas, ketuhanan, fiqih, dan pendalaman nilai-nilai religi.', 'icon' => 'sun'],
    ['name' => 'Sejarah', 'slug' => 'sejarah', 'description' => 'Perjalanan peradaban dunia, bangsa, dan jejak waktu masa lalu.', 'icon' => 'landmark'],
    ['name' => 'Pendidikan', 'slug' => 'pendidikan', 'description' => 'Metodologi belajar, sains kognitif, dan pengembangan kurikulum.', 'icon' => 'graduation-cap'],
    ['name' => 'Self Development', 'slug' => 'self-development', 'description' => 'Kebiasaan baik, pengembangan diri, produktivitas, dan mindfulness.', 'icon' => 'sparkles'],
    ['name' => 'Bisnis', 'slug' => 'bisnis', 'description' => 'Strategi kewirausahaan, keuangan, manajemen, dan investasi.', 'icon' => 'trending-up'],
    ['name' => 'Teknologi', 'slug' => 'teknologi', 'description' => 'Pemrograman, kecerdasan buatan, arsitektur sistem, dan inovasi masa depan.', 'icon' => 'cpu'],
    ['name' => 'Sastra', 'slug' => 'sastra', 'description' => 'Puisi, antologi cerpen, esai sastra klasik, dan karya maestro bahasa.', 'icon' => 'feather'],
    ['name' => 'Sains', 'slug' => 'sains', 'description' => 'Eksplorasi alam semesta, fisika, biologi, dan sains mutakhir.', 'icon' => 'compass']
];

foreach ($categories as $index => $cat) {
    $exists = Database::fetch("SELECT id FROM categories WHERE slug = ?", [$cat['slug']]);
    if (!$exists) {
        Database::execute(
            "INSERT INTO categories (name, slug, description, icon, display_order) VALUES (?, ?, ?, ?, ?)",
            [$cat['name'], $cat['slug'], $cat['description'], $cat['icon'], $index + 1]
        );
    }
}
echo "✓ 11 Categories seeded.\n";

$catMap = [];
foreach (Database::fetchAll("SELECT id, slug FROM categories") as $row) {
    $catMap[$row['slug']] = $row['id'];
}

// 4. Books
$booksData = [
    // 1. Filosofi Teras
    [
        'category' => 'filsafat',
        'title' => 'Filosofi Teras: Panduan Stoikisme Menuju Pikiran Bebas dan Bahagia',
        'slug' => 'filosofi-teras',
        'author' => 'Henry Manampiring',
        'publisher' => 'Penerbit Buku Kompas',
        'year' => 2019,
        'isbn' => '978-602-412-518-9',
        'pages' => 344,
        'language' => 'Bahasa Indonesia',
        'weight' => 380,
        'format' => 'Soft Cover',
        'normal_price' => 98000,
        'discount_percent' => 15,
        'stock' => 45,
        'sold_count' => 1240,
        'rating' => 4.9,
        'rating_count' => 520,
        'cover_image' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 1,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Filosofi Teras adalah pengantar filsafat Stoikisme yang ditulis khusus untuk generasi masa kini dalam menghadapi kekhawatiran, rasa cemas, dan overthinking. Mengapa begitu banyak orang rentan tersulut amarah di media sosial? Mengapa kita begitu mudah terpuruk saat kenyataan tak seindah harapan? Buku ini memberikan panduan praktis bagaimana mengendalikan hal-hal yang berada di bawah kendali kita dan mengikhlaskan apa yang di luar kendali kita."
    ],
    // 2. Laut Bercerita
    [
        'category' => 'novel',
        'title' => 'Laut Bercerita (Sea Speaks His Name)',
        'slug' => 'laut-bercerita',
        'author' => 'Leila S. Chudori',
        'publisher' => 'Kepustakaan Populer Gramedia (KPG)',
        'year' => 2017,
        'isbn' => '978-602-424-694-5',
        'pages' => 379,
        'language' => 'Bahasa Indonesia',
        'weight' => 320,
        'format' => 'Soft Cover',
        'normal_price' => 115000,
        'discount_percent' => 20,
        'stock' => 38,
        'sold_count' => 2150,
        'rating' => 4.9,
        'rating_count' => 840,
        'cover_image' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 1,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Laut Bercerita bertutur tentang kisah keluarga yang kehilangan, sekumpulan sahabat yang merasakan kekosongan di dada, kelompok orang yang gemar menyiksa dan melenyapkan orang, serta cinta yang tak pernah luntur. Kisah Biru Laut, seorang mahasiswa aktivis yang diculik dan ditenggelamkan ke dasar laut Kepulauan Seribu pada masa-masa kelam 1998, dan adiknya Asmara Jati yang tak kenal lelah mencari keadilan."
    ],
    // 3. Atomic Habits
    [
        'category' => 'self-development',
        'title' => 'Atomic Habits: Perubahan Kecil yang Memberikan Hasil Luar Biasa',
        'slug' => 'atomic-habits',
        'author' => 'James Clear',
        'publisher' => 'Gramedia Pustaka Utama',
        'year' => 2020,
        'isbn' => '978-602-063-317-6',
        'pages' => 352,
        'language' => 'Bahasa Indonesia',
        'weight' => 400,
        'format' => 'Soft Cover',
        'normal_price' => 108000,
        'discount_percent' => 10,
        'stock' => 60,
        'sold_count' => 3120,
        'rating' => 5.0,
        'rating_count' => 1240,
        'cover_image' => 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 1,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Orang sering mengira bahwa ketika Anda ingin mengubah hidup Anda, Anda perlu berpikir besar. Namun pakar kebiasaan terkenal di dunia, James Clear, telah menemukan cara lain. Dia tahu bahwa perubahan nyata datang dari efek gabungan dari ratusan keputusan kecil: melakukan dua push-up sehari, bangun lima menit lebih awal, atau membaca satu halaman buku saja. Dia menyebutnya 'Atomic Habits'."
    ],
    // 4. Berani Tidak Disukai
    [
        'category' => 'psikologi',
        'title' => 'Berani Tidak Disukai: Fenomena dari Jepang untuk Membebaskan Diri',
        'slug' => 'berani-tidak-disukai',
        'author' => 'Ichiro Kishimi & Fumitake Koga',
        'publisher' => 'Gramedia Pustaka Utama',
        'year' => 2019,
        'isbn' => '978-602-063-321-3',
        'pages' => 320,
        'language' => 'Bahasa Indonesia',
        'weight' => 340,
        'format' => 'Hard Cover',
        'normal_price' => 135000,
        'discount_percent' => 25,
        'stock' => 22,
        'sold_count' => 1480,
        'rating' => 4.8,
        'rating_count' => 670,
        'cover_image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 1,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Menggunakan teori psikologi Alfred Adler, buku ini dikemas dalam bentuk dialog percakapan antara seorang filsuf bijak dan seorang pemuda yang penuh keraguan. Buku ini mengupas keberanian untuk menjadi diri sendiri, melepaskan ekspektasi orang lain, dan menemukan kebahagiaan sejati tanpa harus takut tidak disukai oleh lingkungan sekitar."
    ],
    // 5. Cantik Itu Luka
    [
        'category' => 'sastra',
        'title' => 'Cantik Itu Luka (Beauty is a Wound)',
        'slug' => 'cantik-itu-luka',
        'author' => 'Eka Kurniawan',
        'publisher' => 'Gramedia Pustaka Utama',
        'year' => 2018,
        'isbn' => '978-602-031-258-3',
        'pages' => 520,
        'language' => 'Bahasa Indonesia',
        'weight' => 500,
        'format' => 'Soft Cover',
        'normal_price' => 145000,
        'discount_percent' => 15,
        'stock' => 19,
        'sold_count' => 890,
        'rating' => 4.8,
        'rating_count' => 410,
        'cover_image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Pada suatu sore di akhir pekan di bulan Maret, Dewi Ayu bangkit dari kuburnya setelah dua puluh satu tahun mati. Kebangkitannya mengawali kembali pusaran kisah tragis, magis, dan humor gelap di kota fiktif Halimunda. Karya masterpiece sastra kontemporer Indonesia yang telah diterjemahkan ke lebih dari 35 bahasa di dunia."
    ],
    // 6. Sapiens
    [
        'category' => 'sejarah',
        'title' => 'Sapiens: Riwayat Singkat Umat Manusia',
        'slug' => 'sapiens-riwayat-singkat',
        'author' => 'Yuval Noah Harari',
        'publisher' => 'Kepustakaan Populer Gramedia (KPG)',
        'year' => 2017,
        'isbn' => '978-602-424-416-3',
        'pages' => 528,
        'language' => 'Bahasa Indonesia',
        'weight' => 600,
        'format' => 'Soft Cover',
        'normal_price' => 150000,
        'discount_percent' => 15,
        'stock' => 31,
        'sold_count' => 1780,
        'rating' => 4.9,
        'rating_count' => 920,
        'cover_image' => 'https://images.unsplash.com/photo-1457369804613-52c61a468e7d?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Seratus ribu tahun lalu, setidaknya ada enam spesies manusia mendiami bumi. Hari ini hanya ada satu: Homo sapiens. Mengapa kita yang bertahan dan mendominasi planet ini? Harari membimbing kita melintasi revolusi kognitif, revolusi pertanian, hingga revolusi sains yang membentuk peradaban modern."
    ],
    // 7. Psikologi Uang
    [
        'category' => 'bisnis',
        'title' => 'Psikologi Uang (The Psychology of Money)',
        'slug' => 'psikologi-uang',
        'author' => 'Morgan Housel',
        'publisher' => 'Penerbit Baca',
        'year' => 2021,
        'isbn' => '978-602-6486-57-8',
        'pages' => 268,
        'language' => 'Bahasa Indonesia',
        'weight' => 280,
        'format' => 'Soft Cover',
        'normal_price' => 85000,
        'discount_percent' => 12,
        'stock' => 55,
        'sold_count' => 2340,
        'rating' => 4.9,
        'rating_count' => 780,
        'cover_image' => 'https://images.unsplash.com/photo-1553729459-efe14ef6055d?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 1,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Keberhasilan mengelola uang bukanlah soal kecerdasan matematika, melainkan bagaimana Anda berperilaku. Dan perilaku adalah sesuatu yang sulit diajarkan, bahkan kepada orang-orang yang sangat pintar sekalipun. Dalam 19 cerita pendek, Morgan Housel membagikan cara pandang unik tentang uang dan kebahagiaan."
    ],
    // 8. Dunia Sophie
    [
        'category' => 'filsafat',
        'title' => 'Dunia Sophie: Sebuah Novel Filsafat',
        'slug' => 'dunia-sophie',
        'author' => 'Jostein Gaarder',
        'publisher' => 'Mizan Pustaka',
        'year' => 2018,
        'isbn' => '978-979-433-574-1',
        'pages' => 798,
        'language' => 'Bahasa Indonesia',
        'weight' => 650,
        'format' => 'Soft Cover',
        'normal_price' => 165000,
        'discount_percent' => 20,
        'stock' => 18,
        'sold_count' => 950,
        'rating' => 4.9,
        'rating_count' => 380,
        'cover_image' => 'https://images.unsplash.com/photo-1495640388908-05fa85288e61?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 0,
        'is_new_arrival' => 1,
        'is_recommendation' => 1,
        'description' => "Sophie Amundsen, gadis berusia empat belas tahun, mendadak menerima surat misterius berisi dua pertanyaan sederhana: 'Siapakah kamu?' dan 'Dari manakah datangnya dunia?'. Dimulailah petualangan mengasyikkan menelusuri sejarah pemikiran manusia dari zaman pra-Sokrates hingga abad kontemporer."
    ],
    // 9. Bumi Manusia
    [
        'category' => 'sejarah',
        'title' => 'Bumi Manusia (Tetralogi Buru Buku 1)',
        'slug' => 'bumi-manusia',
        'author' => 'Pramoedya Ananta Toer',
        'publisher' => 'Lentera Dipantara',
        'year' => 2020,
        'isbn' => '978-979-973-123-4',
        'pages' => 535,
        'language' => 'Bahasa Indonesia',
        'weight' => 480,
        'format' => 'Soft Cover',
        'normal_price' => 135000,
        'discount_percent' => 10,
        'stock' => 40,
        'sold_count' => 1890,
        'rating' => 5.0,
        'rating_count' => 990,
        'cover_image' => 'https://images.unsplash.com/photo-1463320726281-696a485928c7?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 1,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Sebuah karya agung sastra realisme sosialis Indonesia yang melukiskan pergulatan batin Minke, pemuda pribumi terpelajar di era kolonial Hindia Belanda, dan Nyai Ontosoroh, perempuan mandiri yang mendobrak feodalisme dan ketidakadilan hukum kolonial."
    ],
    // 10. Clean Code
    [
        'category' => 'teknologi',
        'title' => 'Clean Code: Panduan Pengembang Perangkat Lunak Agile',
        'slug' => 'clean-code',
        'author' => 'Robert C. Martin (Uncle Bob)',
        'publisher' => 'Penerbit Andi & Pearson',
        'year' => 2021,
        'isbn' => '978-979-296-618-3',
        'pages' => 464,
        'language' => 'Bahasa Indonesia',
        'weight' => 520,
        'format' => 'Soft Cover',
        'normal_price' => 175000,
        'discount_percent' => 18,
        'stock' => 25,
        'sold_count' => 640,
        'rating' => 4.9,
        'rating_count' => 290,
        'cover_image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 0,
        'is_new_arrival' => 1,
        'is_recommendation' => 1,
        'description' => "Bahkan kode yang buruk pun bisa berfungsi. Tetapi jika kode itu tidak bersih, itu bisa membuat organisasi pengembang berlutut. Buku legendaris ini menyajikan prinsip-prinsip penulisan kode yang mudah dibaca, diuji, dan dipelihara dalam jangka panjang."
    ],
    // 11. Hujan
    [
        'category' => 'novel',
        'title' => 'Hujan (Edisi Cover Baru)',
        'slug' => 'hujan-tere-liye',
        'author' => 'Tere Liye',
        'publisher' => 'Gramedia Pustaka Utama',
        'year' => 2022,
        'isbn' => '978-602-032-478-4',
        'pages' => 320,
        'language' => 'Bahasa Indonesia',
        'weight' => 310,
        'format' => 'Soft Cover',
        'normal_price' => 95000,
        'discount_percent' => 15,
        'stock' => 50,
        'sold_count' => 2800,
        'rating' => 4.9,
        'rating_count' => 1100,
        'cover_image' => 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 0,
        'description' => "Tentang persahabatan. Tentang cinta. Tentang perpisahan. Tentang melupakan. Dan tentang hujan. Di masa depan tahun 2042 ketika bencana alam maha dahsyat melanda bumi, Lail dan Esok berjuang menjaga kenangan dan ketulusan rasa."
    ],
    // 12. Kosmos (Cosmos)
    [
        'category' => 'sains',
        'title' => 'Kosmos (Cosmos): Menjelajah Alam Semesta',
        'slug' => 'kosmos-carl-sagan',
        'author' => 'Carl Sagan',
        'publisher' => 'Kepustakaan Populer Gramedia (KPG)',
        'year' => 2019,
        'isbn' => '978-602-481-229-4',
        'pages' => 450,
        'language' => 'Bahasa Indonesia',
        'weight' => 490,
        'format' => 'Hard Cover',
        'normal_price' => 170000,
        'discount_percent' => 20,
        'stock' => 14,
        'sold_count' => 520,
        'rating' => 5.0,
        'rating_count' => 310,
        'cover_image' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 0,
        'is_new_arrival' => 1,
        'is_recommendation' => 1,
        'description' => "Kosmos adalah salah satu buku sains paling laris dan paling berpengaruh sepanjang sejarah. Ditulis dengan gaya sastrawi yang puitis, Carl Sagan menyingkap 15 miliar tahun evolusi kosmik, dari debu bintang hingga manusia yang kini menatap kembali ke langit."
    ],
    // 13. Islam Tuhan, Islam Manusia
    [
        'category' => 'agama',
        'title' => 'Islam Tuhan, Islam Manusia: Agama dan Spiritualitas di Zaman Kegalauan',
        'slug' => 'islam-tuhan-islam-manusia',
        'author' => 'Haidar Bagir',
        'publisher' => 'Mizan',
        'year' => 2020,
        'isbn' => '978-602-441-026-1',
        'pages' => 312,
        'language' => 'Bahasa Indonesia',
        'weight' => 320,
        'format' => 'Soft Cover',
        'normal_price' => 79000,
        'discount_percent' => 10,
        'stock' => 28,
        'sold_count' => 420,
        'rating' => 4.8,
        'rating_count' => 180,
        'cover_image' => 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 0,
        'is_new_arrival' => 1,
        'is_recommendation' => 0,
        'description' => "Buku ini mengajak kita membedakan antara agama dalam keabsolutan Tuhan dengan pemahaman keagamaan manusia yang selalu relatif dan berkonteks. Menegaskan pesan cinta kasih dan welas asih sebagai esensi terdalam Islam."
    ],
    // 14. Mindset
    [
        'category' => 'psikologi',
        'title' => 'Mindset: Teori Baru Tentang Psikologi Sukses',
        'slug' => 'mindset-carol-dweck',
        'author' => 'Carol S. Dweck, Ph.D.',
        'publisher' => 'Penerbit Baca',
        'year' => 2021,
        'isbn' => '978-602-6486-35-6',
        'pages' => 392,
        'language' => 'Bahasa Indonesia',
        'weight' => 380,
        'format' => 'Soft Cover',
        'normal_price' => 105000,
        'discount_percent' => 25,
        'stock' => 32,
        'sold_count' => 1100,
        'rating' => 4.8,
        'rating_count' => 490,
        'cover_image' => 'https://images.unsplash.com/photo-1499209974431-9dddcece7f88?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Setelah riset puluhan tahun, psikolog Stanford Carol Dweck menemukan rahasia pola pikir berkembang (Growth Mindset) versus pola pikir tetap (Fixed Mindset). Pola pikir ini menentukan kemampuan belajar, kepemimpinan, dan ketahanan menghadapi kegagalan."
    ],
    // 15. The Lean Startup
    [
        'category' => 'bisnis',
        'title' => 'The Lean Startup: Inovasi Berkelanjutan untuk Membangun Bisnis Sukses',
        'slug' => 'the-lean-startup',
        'author' => 'Eric Ries',
        'publisher' => 'Bentang Pustaka',
        'year' => 2019,
        'isbn' => '978-602-291-580-5',
        'pages' => 364,
        'language' => 'Bahasa Indonesia',
        'weight' => 390,
        'format' => 'Soft Cover',
        'normal_price' => 110000,
        'discount_percent' => 15,
        'stock' => 20,
        'sold_count' => 740,
        'rating' => 4.7,
        'rating_count' => 310,
        'cover_image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 0,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Pendekatan revolusioner dalam membangun dan mengelola perusahaan rintisan dengan siklus cepat Build-Measure-Learn. Membantu para pendiri bisnis menguji hipotesis secara ilmiah sebelum membuang banyak modal dan waktu."
    ],
    // 16. Sebuah Seni untuk Bersikap Bodo Amat
    [
        'category' => 'self-development',
        'title' => 'Sebuah Seni untuk Bersikap Bodo Amat: Pendekatan yang Waras Demi Hidup yang Baik',
        'slug' => 'sebuah-seni-untuk-bersikap-bodo-amat',
        'author' => 'Mark Manson',
        'publisher' => 'Grasindo',
        'year' => 2018,
        'isbn' => '978-602-051-229-7',
        'pages' => 256,
        'language' => 'Bahasa Indonesia',
        'weight' => 260,
        'format' => 'Soft Cover',
        'normal_price' => 88000,
        'discount_percent' => 20,
        'stock' => 52,
        'sold_count' => 3450,
        'rating' => 4.8,
        'rating_count' => 1350,
        'cover_image' => 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Kritik tajam dan menyegarkan terhadap budaya 'kepositifan beracun' yang menyuruh kita selalu merasa bahagia. Manson mengajarkan cara memilih hal-hal apa saja yang layak kita pedulikan dan mengabaikan hal-hal sepele yang menguras energi hidup."
    ],
    // 17. Madilog
    [
        'category' => 'filsafat',
        'title' => 'Madilog: Materialisme, Dialektika, dan Logika',
        'slug' => 'madilog-tan-malaka',
        'author' => 'Tan Malaka',
        'publisher' => 'Penerbit Narasi',
        'year' => 2021,
        'isbn' => '978-979-168-356-2',
        'pages' => 568,
        'language' => 'Bahasa Indonesia',
        'weight' => 550,
        'format' => 'Soft Cover',
        'normal_price' => 125000,
        'discount_percent' => 15,
        'stock' => 16,
        'sold_count' => 610,
        'rating' => 4.9,
        'rating_count' => 280,
        'cover_image' => 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 0,
        'is_new_arrival' => 0,
        'is_recommendation' => 0,
        'description' => "Karya pemikiran monumental dari salah seorang Bapak Bangsa Indonesia, Tan Malaka. Ditulis di tengah masa persembunyian masa penjajahan, Madilog menyerukan pembebasan akal budi rakyat Indonesia dari kungkungan takhayul menuju cara berpikir rasional dan ilmiah."
    ],
    // 18. Ihwal Sesat Pikir dan Cacat Logika
    [
        'category' => 'pendidikan',
        'title' => 'Ihwal Sesat Pikir dan Cacat Logika: Panduan Bernalar Kritis',
        'slug' => 'ihwal-sesat-pikir',
        'author' => 'Dr. Fahruddin Faiz',
        'publisher' => 'Mizan Pustaka',
        'year' => 2023,
        'isbn' => '978-602-441-289-0',
        'pages' => 240,
        'language' => 'Bahasa Indonesia',
        'weight' => 250,
        'format' => 'Soft Cover',
        'normal_price' => 75000,
        'discount_percent' => 10,
        'stock' => 35,
        'sold_count' => 820,
        'rating' => 4.9,
        'rating_count' => 320,
        'cover_image' => 'https://images.unsplash.com/photo-1476275466078-4007374efbbe?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 1,
        'is_bestseller' => 0,
        'is_new_arrival' => 1,
        'is_recommendation' => 1,
        'description' => "Pengantar logika praktis dan aneka bentuk logical fallacies yang sering menjebak dalam diskusi sehari-hari, debat publik, maupun media sosial. Disajikan secara ringan, jenaka, namun tetap berbobot akademis oleh pengasuh Ngaji Filsafat."
    ],
    // 19. Pulang
    [
        'category' => 'sastra',
        'title' => 'Pulang: Sebuah Novel Eksil',
        'slug' => 'pulang-leila-chudori',
        'author' => 'Leila S. Chudori',
        'publisher' => 'Kepustakaan Populer Gramedia (KPG)',
        'year' => 2019,
        'isbn' => '978-602-424-690-7',
        'pages' => 460,
        'language' => 'Bahasa Indonesia',
        'weight' => 410,
        'format' => 'Soft Cover',
        'normal_price' => 120000,
        'discount_percent' => 15,
        'stock' => 24,
        'sold_count' => 930,
        'rating' => 4.8,
        'rating_count' => 390,
        'cover_image' => 'https://images.unsplash.com/photo-1491841573634-28140fc7ced7?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 0,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Kisah para eksil politik Indonesia di Paris pasca peristiwa 1965 yang kehilangan paspor dan kerinduan mereka akan tanah air, bertemu dengan generasi muda 1998 di Jakarta yang menyulut reformasi."
    ],
    // 20. Garis Waktu
    [
        'category' => 'sastra',
        'title' => 'Garis Waktu: Sebuah Perjalanan Menghapus Luka',
        'slug' => 'garis-waktu-fiersa-besari',
        'author' => 'Fiersa Besari',
        'publisher' => 'Media Kita',
        'year' => 2021,
        'isbn' => '978-979-794-525-1',
        'pages' => 216,
        'language' => 'Bahasa Indonesia',
        'weight' => 220,
        'format' => 'Soft Cover',
        'normal_price' => 69000,
        'discount_percent' => 10,
        'stock' => 48,
        'sold_count' => 1650,
        'rating' => 4.7,
        'rating_count' => 540,
        'cover_image' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 0,
        'description' => "Untaian kalimat reflektif tentang pertemuan, kenangan manis, patah hati, dan keikhlasan melepaskan. Ditulis dengan gaya khas Fiersa Besari yang akrab di telinga anak muda."
    ],
    // 21. Man's Search for Meaning
    [
        'category' => 'psikologi',
        'title' => 'Man\'s Search for Meaning: Mencari Makna Hidup',
        'slug' => 'mans-search-for-meaning',
        'author' => 'Viktor E. Frankl',
        'publisher' => 'Noura Books',
        'year' => 2020,
        'isbn' => '978-602-385-455-4',
        'pages' => 236,
        'language' => 'Bahasa Indonesia',
        'weight' => 240,
        'format' => 'Soft Cover',
        'normal_price' => 78000,
        'discount_percent' => 15,
        'stock' => 30,
        'sold_count' => 1420,
        'rating' => 4.9,
        'rating_count' => 610,
        'cover_image' => 'https://images.unsplash.com/photo-1506880018603-83d5b814b5a6?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 1,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Kisah pengalaman nyata psikiater Viktor Frankl saat bertahan hidup di kamp konsentrasi Auschwitz. Dari penderitaan luar biasa itu, lahirlah Logoterapi: keyakinan bahwa motivasi utama manusia bukanlah kesenangan atau kekuasaan, melainkan penemuan makna hidup."
    ],
    // 22. Bicara Itu Ada Seninya
    [
        'category' => 'self-development',
        'title' => 'Bicara Itu Ada Seninya: Rahasia Komunikasi yang Memikat',
        'slug' => 'bicara-itu-ada-seninya',
        'author' => 'Oh Su Hyang',
        'publisher' => 'Bhuana Ilmu Populer (BIP)',
        'year' => 2021,
        'isbn' => '978-602-455-391-3',
        'pages' => 238,
        'language' => 'Bahasa Indonesia',
        'weight' => 250,
        'format' => 'Soft Cover',
        'normal_price' => 85000,
        'discount_percent' => 20,
        'stock' => 44,
        'sold_count' => 1980,
        'rating' => 4.8,
        'rating_count' => 720,
        'cover_image' => 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=600&q=80',
        'is_featured' => 0,
        'is_bestseller' => 1,
        'is_new_arrival' => 0,
        'is_recommendation' => 1,
        'description' => "Pakar komunikasi terkenal dari Korea Selatan menjabarkan teknik berbicara yang persuasif, mengubah rasa canggung menjadi percaya diri, dan memenangkan hati lawan bicara di tempat kerja maupun pergaulan."
    ]
];

foreach ($booksData as $book) {
    $categoryId = $catMap[$book['category']] ?? 1;
    $price = round($book['normal_price'] * (1 - ($book['discount_percent'] / 100)));
    
    $exists = Database::fetch("SELECT id FROM books WHERE slug = ?", [$book['slug']]);
    if (!$exists) {
        Database::execute(
            "INSERT INTO books (
                category_id, title, slug, author, publisher, publication_year, isbn,
                pages, language, weight_gram, format, normal_price, discount_percent,
                price, stock, sold_count, rating, rating_count, description, cover_image,
                is_featured, is_bestseller, is_new_arrival, is_recommendation, is_active
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $categoryId, $book['title'], $book['slug'], $book['author'], $book['publisher'],
                $book['year'], $book['isbn'], $book['pages'], $book['language'], $book['weight'],
                $book['format'], $book['normal_price'], $book['discount_percent'], $price,
                $book['stock'], $book['sold_count'], $book['rating'], $book['rating_count'],
                $book['description'], $book['cover_image'], $book['is_featured'], $book['is_bestseller'],
                $book['is_new_arrival'], $book['is_recommendation'], 1
            ]
        );
        $bookId = Database::lastInsertId();

        // Seed gallery images
        Database::execute(
            "INSERT INTO book_images (book_id, image_path, is_primary, display_order) VALUES (?, ?, 1, 1)",
            [$bookId, $book['cover_image']]
        );
        Database::execute(
            "INSERT INTO book_images (book_id, image_path, is_primary, display_order) VALUES (?, ?, 0, 2)",
            [$bookId, 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=600&q=80']
        );
    }
}
echo "✓ 22 Books with full specifications seeded.\n";

// 5. Promotions
$promotions = [
    [
        'code' => 'MENEMACAHEMAT',
        'title' => 'Diskon Pembaca Baru 20%',
        'description' => 'Potongan 20% untuk semua koleksi buku filsafat dan sastra.',
        'discount_type' => 'percentage',
        'discount_value' => 20,
        'min_spend' => 100000,
        'max_discount' => 50000
    ],
    [
        'code' => 'GRATISONGKIR',
        'title' => 'Gratis Ongkir Se-Indonesia',
        'description' => 'Potongan ongkos kirim flat Rp 15.000 dengan minimal belanja Rp 150.000.',
        'discount_type' => 'fixed',
        'discount_value' => 15000,
        'min_spend' => 150000,
        'max_discount' => 15000
    ],
    [
        'code' => 'PESTABUKU10',
        'title' => 'Pesta Buku Diskon Rp 10.000',
        'description' => 'Potongan langsung Rp 10.000 tanpa minimal belanja!',
        'discount_type' => 'fixed',
        'discount_value' => 10000,
        'min_spend' => 50000,
        'max_discount' => 10000
    ]
];

foreach ($promotions as $promo) {
    $exists = Database::fetch("SELECT id FROM promotions WHERE code = ?", [$promo['code']]);
    if (!$exists) {
        Database::execute(
            "INSERT INTO promotions (code, title, description, discount_type, discount_value, min_spend, max_discount, start_date, end_date, is_active)
             VALUES (?, ?, ?, ?, ?, ?, ?, '2026-01-01', '2027-12-31', 1)",
            [$promo['code'], $promo['title'], $promo['description'], $promo['discount_type'], $promo['discount_value'], $promo['min_spend'], $promo['max_discount']]
        );
    }
}
echo "✓ Promotions seeded.\n";

// 6. Shipping Addresses for Budi & Siti
$budiId = Database::fetch("SELECT id FROM users WHERE email = 'budi@gmail.com'")['id'] ?? null;
$sitiId = Database::fetch("SELECT id FROM users WHERE email = 'siti@gmail.com'")['id'] ?? null;

if ($budiId) {
    $addrExists = Database::fetch("SELECT id FROM shipping_addresses WHERE user_id = ?", [$budiId]);
    if (!$addrExists) {
        Database::execute(
            "INSERT INTO shipping_addresses (user_id, label, recipient_name, phone_number, street_address, city, district, postal_code, is_primary)
             VALUES (?, 'Rumah Utama', 'Budi Santoso', '081234567890', 'Jl. Radio Dalam Raya No. 18, RT 04 / RW 08', 'Jakarta Selatan', 'Kebayoran Baru', '12140', 1)",
            [$budiId]
        );
    }
}

if ($sitiId) {
    $addrExists = Database::fetch("SELECT id FROM shipping_addresses WHERE user_id = ?", [$sitiId]);
    if (!$addrExists) {
        Database::execute(
            "INSERT INTO shipping_addresses (user_id, label, recipient_name, phone_number, street_address, city, district, postal_code, is_primary)
             VALUES (?, 'Apartemen', 'Siti Rahmawati', '081298765432', 'Jl. Dago Asri No. 12, Tower B Lt. 8', 'Bandung', 'Coblong', '40135', 1)",
            [$sitiId]
        );
    }
}
echo "✓ Shipping addresses seeded.\n";

// 7. Seed Sample Orders with various statuses (for Owner & Admin dashboards)
$orderExists = Database::fetch("SELECT id FROM orders LIMIT 1");
if (!$orderExists && $budiId) {
    $sampleOrders = [
        [
            'order_number' => 'MNM-20261118-001',
            'user_id' => $budiId,
            'status' => 'Selesai',
            'subtotal' => 205000,
            'shipping' => 15000,
            'discount' => 20000,
            'total' => 200000,
            'courier' => 'JNE Regular',
            'tracking' => 'JNE1092837465',
            'method' => 'Bank Transfer',
            'channel' => 'BCA',
            'account' => '8040-1234-5678',
            'items' => [
                ['book_id' => 1, 'qty' => 1, 'price' => 83300, 'title' => 'Filosofi Teras'],
                ['book_id' => 2, 'qty' => 1, 'price' => 92000, 'title' => 'Laut Bercerita']
            ]
        ],
        [
            'order_number' => 'MNM-20261119-002',
            'user_id' => $budiId,
            'status' => 'Dikirim',
            'subtotal' => 97200,
            'shipping' => 12000,
            'discount' => 0,
            'total' => 109200,
            'courier' => 'SiCepat BEST',
            'tracking' => 'SCP992837411',
            'method' => 'Virtual Account',
            'channel' => 'Mandiri',
            'account' => '8801-0982-1234-5678',
            'items' => [
                ['book_id' => 3, 'qty' => 1, 'price' => 97200, 'title' => 'Atomic Habits']
            ]
        ],
        [
            'order_number' => 'MNM-20261120-003',
            'user_id' => $sitiId ?: $budiId,
            'status' => 'Diproses',
            'subtotal' => 101250,
            'shipping' => 15000,
            'discount' => 10000,
            'total' => 106250,
            'courier' => 'J&T Express',
            'tracking' => 'JNT882374612',
            'method' => 'E-Wallet',
            'channel' => 'GoPay',
            'account' => '0812-9876-5432',
            'items' => [
                ['book_id' => 4, 'qty' => 1, 'price' => 101250, 'title' => 'Berani Tidak Disukai']
            ]
        ],
        [
            'order_number' => 'MNM-20261120-004',
            'user_id' => $sitiId ?: $budiId,
            'status' => 'Menunggu Pembayaran',
            'subtotal' => 127500,
            'shipping' => 18000,
            'discount' => 0,
            'total' => 145500,
            'courier' => 'JNE Regular',
            'tracking' => null,
            'method' => 'Bank Transfer',
            'channel' => 'BCA',
            'account' => '8040-1234-5678',
            'items' => [
                ['book_id' => 6, 'qty' => 1, 'price' => 127500, 'title' => 'Sapiens: Riwayat Singkat Umat Manusia']
            ]
        ]
    ];

    foreach ($sampleOrders as $so) {
        Database::execute(
            "INSERT INTO orders (order_number, user_id, status, subtotal, shipping_cost, discount_amount, total_amount, shipping_courier, tracking_number, recipient_name, recipient_phone, shipping_address, shipping_city, shipping_district, shipping_postal_code, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Budi Santoso', '081234567890', 'Jl. Radio Dalam Raya No. 18', 'Jakarta Selatan', 'Kebayoran Baru', '12140', datetime('now', '-2 days'))",
            [
                $so['order_number'], $so['user_id'], $so['status'], $so['subtotal'], $so['shipping'], $so['discount'], $so['total'], $so['courier'], $so['tracking']
            ]
        );
        $orderId = Database::lastInsertId();

        foreach ($so['items'] as $item) {
            $book = Database::fetch("SELECT title, author, cover_image FROM books WHERE id = ?", [$item['book_id']]);
            Database::execute(
                "INSERT INTO order_items (order_id, book_id, book_title, book_author, book_cover, book_price, quantity, subtotal)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                [$orderId, $item['book_id'], $book['title'] ?? $item['title'], $book['author'] ?? 'Penulis', $book['cover_image'] ?? '', $item['price'], $item['qty'], $item['price'] * $item['qty']]
            );
        }

        $paymentStatus = in_array($so['status'], ['Menunggu Pembayaran', 'Dibatalkan']) ? 'pending' : 'confirmed';
        Database::execute(
            "INSERT INTO payments (order_id, payment_method, payment_channel, account_number, amount, payment_status, confirmed_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$orderId, $so['method'], $so['channel'], $so['account'], $so['total'], $paymentStatus, $paymentStatus === 'confirmed' ? date('Y-m-d H:i:s') : null]
        );
    }
}
echo "✓ Sample orders & payments seeded.\n";

// 8. Seed Verified Reviews
$reviewExists = Database::fetch("SELECT id FROM reviews LIMIT 1");
if (!$reviewExists && $budiId) {
    $reviews = [
        [
            'book_id' => 1,
            'user_id' => $budiId,
            'rating' => 5,
            'comment' => "Buku yang mengubah cara pandang saya tentang kecemasan. Filosofi Stoikisme dijelaskan dengan bahasa Indonesia yang sangat renyah dan mudah dipahami. Pengiriman MENEMACA juga sangat cepat dan packing aman berbalut bubble wrap tebal!",
            'is_verified' => 1
        ],
        [
            'book_id' => 1,
            'user_id' => $sitiId ?: $budiId,
            'rating' => 5,
            'comment' => "Sangat recommended bagi siapa saja yang sering overthinking. Wajib dibaca berulang kali sebagai pengingat sehari-hari.",
            'is_verified' => 1
        ],
        [
            'book_id' => 2,
            'user_id' => $budiId,
            'rating' => 5,
            'comment' => "Karya sastra yang mengiris hati sekaligus menghidupkan empati mendalam tentang sejarah kelam bangsa kita. Tulisan Mbak Leila selalu magis.",
            'is_verified' => 1
        ],
        [
            'book_id' => 3,
            'user_id' => $sitiId ?: $budiId,
            'rating' => 5,
            'comment' => "Konsep 1% better every day beneran aplikatif. Buku wajib bagi siapa saja yang ingin memperbaiki rutinitas dan kebiasaan.",
            'is_verified' => 1
        ]
    ];

    foreach ($reviews as $rev) {
        Database::execute(
            "INSERT INTO reviews (book_id, user_id, rating, comment, is_verified_purchase, status)
             VALUES (?, ?, ?, ?, ?, 'approved')",
            [$rev['book_id'], $rev['user_id'], $rev['rating'], $rev['comment'], $rev['is_verified']]
        );
    }
}
echo "✓ Verified book reviews seeded.\n";

// 9. Store Settings
$settings = [
    'site_title' => 'MENEMACA',
    'site_tagline' => 'Temukan Makna di Setiap Halaman',
    'store_email' => 'halo@menemaca.com',
    'store_phone' => '+62 812-3456-7890',
    'store_address' => 'Jl. Literasi Bangsa No. 45, Jakarta Selatan 12190',
    'instagram_url' => 'https://instagram.com/menemaca',
    'bank_bca' => '8040-1234-5678 (a.n. PT Menemaca Literasi)',
    'bank_mandiri' => '1370-0987-6543 (a.n. PT Menemaca Literasi)',
    'bank_bri' => '0206-0100-2345 (a.n. PT Menemaca Literasi)',
    'bank_bni' => '0123-4567-890 (a.n. PT Menemaca Literasi)',
    'store_qris_image' => '/images/qris-menemaca.png',
    'qris_merchant_name' => 'PT Menemaca Literasi Nusantara',
    'qris_enabled' => '1',
    'cod_enabled' => '1'
];

foreach ($settings as $key => $val) {
    $exists = Database::fetch("SELECT id FROM settings WHERE setting_key = ?", [$key]);
    if (!$exists) {
        Database::execute(
            "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)",
            [$key, $val]
        );
    }
}
echo "✓ Store settings seeded.\n";

// 10. Sample Activity Logs
Database::execute(
    "INSERT INTO activity_logs (user_id, action, description, ip_address)
     VALUES (?, 'SYSTEM_INIT', 'Sistem toko buku MENEMACA berhasil diinisialisasi dan siap digunakan.', '127.0.0.1')",
    [$ownerRole]
);

// 11. Buku tambahan: +50 buku per genre
require __DIR__ . '/seed_books_extra.php';

echo "=== Seeding Complete Successfully! ===\n";
