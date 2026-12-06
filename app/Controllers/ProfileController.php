<?php
namespace App\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use App\Config\Database;

class ProfileController {
    public function index(): void {
        if (!is_logged_in()) {
            redirect('/login');
        }

        $userId = $_SESSION['user']['id'];
        $user = User::findById($userId);
        require_once __DIR__ . '/../Views/profile/index.php';
    }

    public function update(): void {
        if (!is_logged_in()) {
            redirect('/login');
        }

        if (!verify_csrf()) {
            set_flash('error', 'Token keamanan tidak valid.');
            redirect('/profil');
        }

        $userId = $_SESSION['user']['id'];
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';

        if (empty($name)) {
            set_flash('error', 'Nama lengkap wajib diisi.');
            redirect('/profil');
        }

        $data = ['name' => $name, 'phone' => $phone];

        // Change password if provided
        if (!empty($newPassword)) {
            $user = User::findById($userId);
            if (!password_verify($currentPassword, $user['password'])) {
                set_flash('error', 'Kata sandi saat ini yang Anda masukkan salah.');
                redirect('/profil');
            }

            if (strlen($newPassword) < 6) {
                set_flash('error', 'Kata sandi baru minimal 6 karakter.');
                redirect('/profil');
            }

            $data['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        User::update($userId, $data);
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['phone'] = $phone;

        ActivityLog::log($userId, 'UPDATE_PROFILE', "Pengguna memperbarui informasi profil");
        set_flash('success', 'Profil Anda berhasil diperbarui!');
        redirect('/profil');
    }

    public function addresses(): void {
        if (!is_logged_in()) {
            redirect('/login');
        }

        $userId = $_SESSION['user']['id'];
        $addresses = Database::fetchAll(
            "SELECT * FROM shipping_addresses WHERE user_id = ? ORDER BY is_primary DESC, id DESC",
            [$userId]
        );
        require_once __DIR__ . '/../Views/profile/addresses.php';
    }

    public function storeAddress(): void {
        if (!is_logged_in()) {
            redirect('/login');
        }

        if (!verify_csrf()) {
            set_flash('error', 'Token tidak valid.');
            redirect('/alamat');
        }

        $userId = $_SESSION['user']['id'];
        $label = trim($_POST['label'] ?? 'Rumah');
        $recipientName = trim($_POST['recipient_name'] ?? '');
        $phone = trim($_POST['phone_number'] ?? '');
        $street = trim($_POST['street_address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $district = trim($_POST['district'] ?? '');
        $postalCode = trim($_POST['postal_code'] ?? '');
        $isPrimary = !empty($_POST['is_primary']) ? 1 : 0;

        if (empty($recipientName) || empty($phone) || empty($street) || empty($city)) {
            set_flash('error', 'Harap isi semua kolom alamat wajib.');
            redirect('/alamat');
        }

        if ($isPrimary) {
            Database::execute("UPDATE shipping_addresses SET is_primary = 0 WHERE user_id = ?", [$userId]);
        }

        Database::execute(
            "INSERT INTO shipping_addresses (user_id, label, recipient_name, phone_number, street_address, city, district, postal_code, is_primary)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [$userId, $label, $recipientName, $phone, $street, $city, $district, $postalCode, $isPrimary]
        );

        set_flash('success', 'Alamat baru berhasil ditambahkan.');
        redirect('/alamat');
    }

    public function deleteAddress(int $id): void {
        if (!is_logged_in()) {
            redirect('/login');
        }

        $userId = $_SESSION['user']['id'];
        Database::execute("DELETE FROM shipping_addresses WHERE id = ? AND user_id = ?", [$id, $userId]);
        set_flash('info', 'Alamat berhasil dihapus.');
        redirect('/alamat');
    }
}
