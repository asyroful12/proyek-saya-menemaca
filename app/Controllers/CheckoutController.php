<?php
namespace App\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Promotion;
use App\Models\Setting;
use App\Config\Database;
use App\Throttle;
use Exception;

class CheckoutController {
    private static function getCouriers(): array {
        return [
            ['name' => 'JNE Regular', 'service' => 'Reguler (2-3 hari)', 'cost' => 15000],
            ['name' => 'SiCepat BEST', 'service' => 'Besok Sampai (1 hari)', 'cost' => 22000],
            ['name' => 'J&T Express', 'service' => 'Standar (2-3 hari)', 'cost' => 16000],
            ['name' => 'POS Indonesia Kilat Khusus', 'service' => 'Kilat (2-4 hari)', 'cost' => 14000]
        ];
    }

    public function index(): void {
        if (!is_logged_in()) {
            set_flash('info', 'Silakan masuk terlebih dahulu untuk melanjutkan proses checkout.');
            redirect('/login');
        }

        $userId = $_SESSION['user']['id'];
        $cartId = Cart::getOrCreateCartId($userId);
        $summary = Cart::getSummary($cartId);

        if (empty($summary['items'])) {
            set_flash('info', 'Keranjang belanja Anda masih kosong. Silakan pilih buku terlebih dahulu.');
            redirect('/katalog');
        }

        // Cek apakah seluruh item di keranjang hanya berupa E-book
        $isEbookOnly = true;
        foreach ($summary['items'] as $item) {
            if (strtolower($item['format'] ?? '') !== 'e-book') {
                $isEbookOnly = false;
                break;
            }
        }

        // Saved shipping addresses for this user
        $savedAddresses = Database::fetchAll(
            "SELECT * FROM shipping_addresses WHERE user_id = ? ORDER BY is_primary DESC, id DESC",
            [$userId]
        );
        $primaryAddress = !empty($savedAddresses) ? $savedAddresses[0] : null;

        $couriers = self::getCouriers();
        $settings = Setting::getAll();
        $qrisEnabled = ($settings['qris_enabled'] ?? '1') === '1';
        $codEnabled  = ($settings['cod_enabled'] ?? '1') === '1' && !$isEbookOnly;

        // Struktur Metode Pembayaran: Scan QRIS (Utama), Transfer Bank, dan COD
        $paymentMethods = [];

        if ($qrisEnabled) {
            $paymentMethods['qris'] = [
                'title' => 'Scan QRIS (Instan & Terpadu)',
                'badge' => 'Direkomendasikan',
                'description' => 'Scan kode QRIS toko kami melalui aplikasi pembayaran atau mobile banking pilihan Anda.',
                'options' => [
                    [
                        'code' => 'QRIS',
                        'name' => 'Scan QRIS (Mendukung GoPay, OVO, DANA, ShopeePay, LinkAja, & Semua M-Banking)',
                        'account' => 'Verifikasi cepat dengan unggah bukti transaksi'
                    ]
                ]
            ];
        }

        $paymentMethods['bank_transfer'] = [
            'title' => 'Transfer Bank Manual',
            'badge' => null,
            'description' => 'Transfer ke rekening bank resmi MENEMACA lalu unggah bukti transfer untuk diverifikasi Admin.',
            'options' => [
                ['code' => 'BCA', 'name' => 'Bank Central Asia (BCA)', 'account' => $settings['bank_bca'] ?? '8040-1234-5678', 'holder' => 'PT Menemaca Literasi Nusantara'],
                ['code' => 'Mandiri', 'name' => 'Bank Mandiri', 'account' => $settings['bank_mandiri'] ?? '1370-0987-6543', 'holder' => 'PT Menemaca Literasi Nusantara'],
                ['code' => 'BRI', 'name' => 'Bank Rakyat Indonesia (BRI)', 'account' => $settings['bank_bri'] ?? '0206-0100-2345', 'holder' => 'PT Menemaca Literasi Nusantara'],
                ['code' => 'BNI', 'name' => 'Bank Negara Indonesia (BNI)', 'account' => $settings['bank_bni'] ?? '0123-4567-890', 'holder' => 'PT Menemaca Literasi Nusantara']
            ]
        ];

        if ($codEnabled) {
            $paymentMethods['cod'] = [
                'title' => 'Cash on Delivery (COD)',
                'badge' => null,
                'description' => 'Bayar tunai di tempat saat buku diantarkan oleh kurir ke alamat Anda.',
                'options' => [
                    ['code' => 'COD', 'name' => 'Bayar Tunai di Tempat (COD)', 'account' => 'Kurir Mitra MENEMACA']
                ]
            ];
        }

        require_once __DIR__ . '/../Views/checkout/index.php';
    }

    public function process(): void {
        if (!is_logged_in()) {
            redirect('/login');
        }

        if (!verify_csrf()) {
            set_flash('error', 'Sesi formulir kedaluwarsa. Silakan ulangi checkout.');
            redirect('/checkout');
        }

        $userId = (int) $_SESSION['user']['id'];

        // Rate limiting sederhana pada endpoint checkout (maks 10 kali per 5 menit)
        if (Throttle::blockedFor('checkout', 'u:' . $userId, 10, 300) > 0) {
            set_flash('error', 'Terlalu banyak permintaan checkout. Silakan tunggu beberapa menit.');
            redirect('/checkout');
        }
        Throttle::hit('checkout', 'u:' . $userId);

        $cartId = Cart::getOrCreateCartId($userId);
        $summary = Cart::getSummary($cartId);

        if (empty($summary['items'])) {
            set_flash('error', 'Keranjang belanja Anda kosong.');
            redirect('/keranjang');
        }

        // Cek apakah keranjang hanya berisi E-book
        $isEbookOnly = true;
        foreach ($summary['items'] as $item) {
            if (strtolower($item['format'] ?? '') !== 'e-book') {
                $isEbookOnly = false;
                break;
            }
        }

        $notes = trim($_POST['notes'] ?? '');

        if ($isEbookOnly) {
            $recipientName      = trim($_POST['recipient_name'] ?? ($_SESSION['user']['name'] ?? 'Pembeli E-Book'));
            $recipientPhone     = trim($_POST['recipient_phone'] ?? ($_SESSION['user']['phone'] ?? '-'));
            $shippingAddress    = 'Pengiriman Digital (E-Book)';
            $shippingCity       = 'Digital';
            $shippingDistrict   = 'Unduhan Langsung';
            $shippingPostalCode = '00000';
            $shippingCourier    = 'Digital / E-Book';
            $shippingCost       = 0.0;
        } else {
            $recipientName      = trim($_POST['recipient_name'] ?? '');
            $recipientPhone     = trim($_POST['recipient_phone'] ?? '');
            $shippingAddress    = trim($_POST['shipping_address'] ?? '');
            $shippingCity       = trim($_POST['shipping_city'] ?? '');
            $shippingDistrict   = trim($_POST['shipping_district'] ?? '');
            $shippingPostalCode = trim($_POST['shipping_postal_code'] ?? '');
            $requestedCourier   = trim($_POST['shipping_courier'] ?? 'JNE Regular');

            if (empty($recipientName) || empty($recipientPhone) || empty($shippingAddress) || empty($shippingCity) || empty($shippingDistrict) || empty($shippingPostalCode)) {
                set_flash('error', 'Harap lengkapi semua kolom alamat pengiriman.');
                redirect('/checkout');
            }

            // Validasi kurir & ongkir dari sisi server (jangan percaya input hidden ongkir dari klien)
            $shippingCourier = 'JNE Regular';
            $shippingCost    = 15000.0;
            foreach (self::getCouriers() as $c) {
                if ($c['name'] === $requestedCourier) {
                    $shippingCourier = $c['name'];
                    $shippingCost    = (float) $c['cost'];
                    break;
                }
            }
        }

        // Validasi metode & channel pembayaran di server
        $paymentCategory = trim($_POST['payment_category'] ?? 'qris');
        $paymentChannel  = trim($_POST['payment_channel'] ?? 'QRIS');
        $settings        = Setting::getAll();

        if ($paymentChannel === 'QRIS' || $paymentCategory === 'qris') {
            if (($settings['qris_enabled'] ?? '1') !== '1') {
                set_flash('error', 'Metode QRIS sedang tidak tersedia.');
                redirect('/checkout');
            }
            $paymentMethod  = 'QRIS';
            $paymentChannel = 'QRIS';
            $accountNumber  = $settings['qris_merchant_name'] ?? 'PT Menemaca Literasi Nusantara';
        } elseif ($paymentChannel === 'COD' || $paymentCategory === 'cod') {
            if ($isEbookOnly || ($settings['cod_enabled'] ?? '1') !== '1') {
                set_flash('error', 'Metode COD tidak tersedia untuk pesanan ini.');
                redirect('/checkout');
            }
            $paymentMethod  = 'COD';
            $paymentChannel = 'COD';
            $accountNumber  = 'COD-KURIR';
        } else {
            $allowedBanks = ['BCA', 'Mandiri', 'BRI', 'BNI'];
            if (!in_array($paymentChannel, $allowedBanks, true)) {
                $paymentChannel = 'BCA';
            }
            $paymentMethod = 'Bank Transfer';
            $accountNumber = match ($paymentChannel) {
                'Mandiri' => $settings['bank_mandiri'] ?? '1370-0987-6543',
                'BRI'     => $settings['bank_bri'] ?? '0206-0100-2345',
                'BNI'     => $settings['bank_bni'] ?? '0123-4567-890',
                default   => $settings['bank_bca'] ?? '8040-1234-5678',
            };
        }

        // Hitung diskon di server berdasarkan database
        $promoCode      = trim($_POST['promo_code'] ?? '');
        $discountAmount = 0.0;
        if (!empty($promoCode)) {
            $promo = Promotion::findByCode($promoCode);
            if ($promo && $summary['subtotal'] >= (float) $promo['min_spend']) {
                $discountAmount = (float) Promotion::calculateDiscount($promo, $summary['subtotal'], $shippingCost);
            }
        }

        $totalAmount = max(0, $summary['subtotal'] + $shippingCost - $discountAmount);

        // Siapkan item pesanan menggunakan harga dari database
        $orderItems = [];
        foreach ($summary['items'] as $item) {
            $orderItems[] = [
                'book_id'  => $item['id'],
                'price'    => $item['price'],
                'quantity' => $item['quantity']
            ];
        }

        try {
            $orderNumber = Order::createOrder(
                [
                    'user_id'              => $userId,
                    'subtotal'             => $summary['subtotal'],
                    'shipping_cost'        => $shippingCost,
                    'discount_amount'      => $discountAmount,
                    'total_amount'         => $totalAmount,
                    'shipping_courier'     => $shippingCourier,
                    'recipient_name'       => $recipientName,
                    'recipient_phone'      => $recipientPhone,
                    'shipping_address'     => $shippingAddress,
                    'shipping_city'        => $shippingCity,
                    'shipping_district'    => $shippingDistrict,
                    'shipping_postal_code' => $shippingPostalCode,
                    'notes'                => $notes
                ],
                $orderItems,
                [
                    'payment_method'  => $paymentMethod,
                    'payment_channel' => $paymentChannel,
                    'account_number'  => $accountNumber
                ]
            );

            // Simpan alamat ke buku alamat jika diminta dan bukan e-book only
            if (!$isEbookOnly && !empty($_POST['save_address'])) {
                Database::execute(
                    "INSERT INTO shipping_addresses (user_id, label, recipient_name, phone_number, street_address, city, district, postal_code)
                     VALUES (?, 'Alamat Pengiriman', ?, ?, ?, ?, ?, ?)",
                    [$userId, $recipientName, $recipientPhone, $shippingAddress, $shippingCity, $shippingDistrict, $shippingPostalCode]
                );
            }

            // Kosongkan keranjang setelah pesanan dibuat
            Cart::clear($cartId);

            $flashMsg = $paymentMethod === 'QRIS'
                ? "Pesanan #{$orderNumber} berhasil dibuat! Silakan scan Kode QRIS dan unggah bukti pembayaran Anda."
                : "Pesanan #{$orderNumber} berhasil dibuat! Silakan selesaikan pembayaran Anda.";
            set_flash('success', $flashMsg);
            redirect('/pesanan/' . $orderNumber);
        } catch (Exception $e) {
            set_flash('error', 'Gagal memproses pesanan: ' . $e->getMessage());
            redirect('/checkout');
        }
    }

    public function applyCoupon(): void {
        $code     = trim($_POST['code'] ?? '');
        $subtotal = (float) ($_POST['subtotal'] ?? 0);
        $shipping = (float) ($_POST['shipping'] ?? 0);

        if (empty($code)) {
            json_response(['success' => false, 'message' => 'Silakan masukkan kode promo.'], 400);
        }

        $promo = Promotion::findByCode($code);
        if (!$promo) {
            json_response(['success' => false, 'message' => 'Kode promo tidak ditemukan atau sudah kedaluwarsa.'], 404);
        }

        if ($subtotal < $promo['min_spend']) {
            json_response([
                'success' => false,
                'message' => "Minimal belanja untuk kode ini adalah " . rupiah($promo['min_spend'])
            ], 400);
        }

        $discount = Promotion::calculateDiscount($promo, $subtotal, $shipping);

        json_response([
            'success'            => true,
            'message'            => "Kode promo '{$promo['code']}' berhasil digunakan!",
            'discount'           => $discount,
            'discount_formatted' => rupiah($discount),
            'promo_title'        => $promo['title']
        ]);
    }
}
