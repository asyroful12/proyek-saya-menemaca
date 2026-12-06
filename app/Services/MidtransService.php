<?php
namespace App\Services;

use App\Config\Database;
use Exception;

/**
 * MidtransService
 * Integrasi Midtrans Snap & Status API (Mode Sandbox & Production)
 * Menggunakan cURL native PHP (Zero external dependency)
 */
class MidtransService {
    public static function isProduction(): bool {
        $env = Database::env('MIDTRANS_IS_PRODUCTION', 'false');
        return filter_var($env, FILTER_VALIDATE_BOOLEAN);
    }

    public static function getServerKey(): string {
        return (string) Database::env('MIDTRANS_SERVER_KEY', '');
    }

    public static function getClientKey(): string {
        return (string) Database::env('MIDTRANS_CLIENT_KEY', '');
    }

    public static function getMerchantId(): string {
        return (string) Database::env('MIDTRANS_MERCHANT_ID', '');
    }

    public static function getSnapJsUrl(): string {
        return self::isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    private static function getSnapBaseUrl(): string {
        return self::isProduction()
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';
    }

    private static function getApiBaseUrl(): string {
        return self::isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Cek apakah API Key masih berupa placeholder atau belum diatur
     */
    public static function isConfigured(): bool {
        $key = self::getServerKey();
        return !empty($key) && !str_contains($key, 'xxxxxxxx');
    }

    /**
     * Membuat Snap Token untuk pesanan
     *
     * @param array $orderData Informasi pesanan (order_number, total_amount, subtotal, shipping_cost, discount_amount)
     * @param array $items Daftar item barang
     * @param array $customer Informasi pembeli (name, email, phone, shipping_address)
     * @return array [success => bool, token => string, redirect_url => string, message => string]
     */
    public static function createSnapToken(array $orderData, array $items, array $customer): array {
        $serverKey = self::getServerKey();
        $grossAmount = (int) round($orderData['total_amount']);

        // Rangkai item details untuk Midtrans (total item harus sama persis dengan gross_amount)
        $itemDetails = [];
        $runningSum = 0;

        foreach ($items as $idx => $it) {
            $price = (int) round($it['price'] ?? $it['book_price']);
            $qty = (int) ($it['quantity'] ?? 1);
            $sub = $price * $qty;
            $runningSum += $sub;

            $itemDetails[] = [
                'id'       => (string) ($it['book_id'] ?? ($idx + 1)),
                'price'    => $price,
                'quantity' => $qty,
                'name'     => mb_strimwidth($it['title'] ?? $it['book_title'] ?? 'Buku', 0, 45, '...')
            ];
        }

        // Tambahkan baris ongkos kirim jika ada
        $shippingCost = (int) round($orderData['shipping_cost'] ?? 0);
        if ($shippingCost > 0) {
            $itemDetails[] = [
                'id'       => 'SHIPPING',
                'price'    => $shippingCost,
                'quantity' => 1,
                'name'     => 'Ongkos Kirim (' . mb_strimwidth($orderData['shipping_courier'] ?? 'Kurir', 0, 30) . ')'
            ];
            $runningSum += $shippingCost;
        }

        // Tambahkan baris diskon jika ada (harga negatif di Midtrans)
        $discountAmount = (int) round($orderData['discount_amount'] ?? 0);
        if ($discountAmount > 0) {
            $itemDetails[] = [
                'id'       => 'DISCOUNT',
                'price'    => -$discountAmount,
                'quantity' => 1,
                'name'     => 'Potongan Diskon Promo'
            ];
            $runningSum -= $discountAmount;
        }

        // Validasi sinkronisasi gross amount dengan running sum item
        // Jika ada selisih pembulatan, sesuaikan item koreksi agar Midtrans tidak menolak
        if ($runningSum !== $grossAmount) {
            $diff = $grossAmount - $runningSum;
            $itemDetails[] = [
                'id'       => 'ADJUSTMENT',
                'price'    => $diff,
                'quantity' => 1,
                'name'     => 'Penyesuaian Total'
            ];
        }

        // Siapkan nama pembeli
        $nameParts = explode(' ', trim($customer['name'] ?? 'Pelanggan'), 2);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1] ?? '';

        $payload = [
            'transaction_details' => [
                'order_id'     => $orderData['order_number'],
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'email'      => $customer['email'] ?? 'customer@menemaca.com',
                'phone'      => $customer['phone'] ?? '08123456789',
            ],
            'callbacks' => [
                'finish' => url('/pembayaran/status?order_id=' . urlencode($orderData['order_number'])),
            ],
            'expiry' => [
                'start_time' => date('Y-m-d H:i:s O'),
                'unit'       => 'day',
                'duration'   => 1 // 24 jam
            ]
        ];

        // Tambahkan rincian alamat kirim jika ada alamat fisik
        if (!empty($customer['shipping_address'])) {
            $payload['customer_details']['shipping_address'] = [
                'first_name'   => $firstName,
                'last_name'    => $lastName,
                'email'        => $customer['email'] ?? '',
                'phone'        => $customer['phone'] ?? '',
                'address'      => $customer['shipping_address'],
                'city'         => $customer['shipping_city'] ?? '',
                'postal_code'  => $customer['shipping_postal_code'] ?? '',
                'country_code' => 'IDN'
            ];
        }

        // Jika API Key belum dikonfigurasi (masih default placeholder), gunakan mock sandbox token
        // agar fitur dapat langsung dicoba dan didemokan tanpa crash
        if (!self::isConfigured()) {
            $mockToken = 'SNAP-SANDBOX-' . strtoupper(substr(md5($orderData['order_number']), 0, 16));
            return [
                'success'      => true,
                'token'        => $mockToken,
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/' . $mockToken,
                'is_mock'      => true,
                'message'      => 'Mode Simulasi Sandbox (Kunci Midtrans belum dikonfigurasi di file .env)'
            ];
        }

        // Kirim request cURL ke Midtrans Snap API
        $url = self::getSnapBaseUrl() . '/transactions';
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Basic ' . base64_encode($serverKey . ':')
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => true
        ]);

        $response = curl_exec($ch);
        $err = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($err) {
            return [
                'success' => false,
                'message' => 'Gagal menghubungi server Midtrans: ' . $err
            ];
        }

        $resData = json_decode($response, true);
        if ($httpCode >= 200 && $httpCode < 300 && !empty($resData['token'])) {
            return [
                'success'      => true,
                'token'        => $resData['token'],
                'redirect_url' => $resData['redirect_url'] ?? '',
                'is_mock'      => false,
                'message'      => 'Snap token berhasil dibuat.'
            ];
        }

        $errMsg = 'Midtrans Error (' . $httpCode . '): ' . ($resData['error_messages'][0] ?? $response);
        return [
            'success' => false,
            'message' => $errMsg
        ];
    }

    /**
     * Verifikasi keaslian signature_key dari webhook Midtrans
     * Rumus resmi Midtrans: SHA512(order_id + status_code + gross_amount + ServerKey)
     */
    public static function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool {
        $serverKey = self::getServerKey();
        
        // Midtrans kadang mengirim gross_amount dengan format desimal "125000.00" atau angka bulat "125000"
        // Kita bandingkan hash dengan gross_amount asli dari payload
        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        
        return hash_equals($expected, $signatureKey);
    }

    /**
     * Cek status transaksi langsung ke server Midtrans (Server-to-Server GET Status)
     */
    public static function checkStatus(string $orderId): array {
        $serverKey = self::getServerKey();
        if (!self::isConfigured()) {
            return [
                'success' => false,
                'message' => 'Midtrans server key belum dikonfigurasi.'
            ];
        }

        $url = self::getApiBaseUrl() . '/' . urlencode($orderId) . '/status';
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Basic ' . base64_encode($serverKey . ':')
            ],
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => true
        ]);

        $response = curl_exec($ch);
        $err = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($err) {
            return ['success' => false, 'message' => 'Gagal cek status: ' . $err];
        }

        $resData = json_decode($response, true);
        return [
            'success'   => ($httpCode === 200),
            'http_code' => $httpCode,
            'data'      => $resData
        ];
    }

    /**
     * Membatalkan transaksi di Midtrans
     */
    public static function cancelTransaction(string $orderId): array {
        $serverKey = self::getServerKey();
        if (!self::isConfigured()) {
            return ['success' => false, 'message' => 'Midtrans server key belum dikonfigurasi.'];
        }

        $url = self::getApiBaseUrl() . '/' . urlencode($orderId) . '/cancel';
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Accept: application/json',
                'Authorization: Basic ' . base64_encode($serverKey . ':')
            ],
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_SSL_VERIFYPEER => true
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $resData = json_decode($response, true);
        return [
            'success'   => in_array($httpCode, [200, 201]),
            'http_code' => $httpCode,
            'data'      => $resData
        ];
    }
}
