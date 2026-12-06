<?php
namespace App\Models;

use App\Config\Database;

class Setting {
    public static function get(string $key, ?string $default = null): ?string {
        $setting = Database::fetch("SELECT setting_value FROM settings WHERE setting_key = ?", [$key]);
        return $setting ? $setting['setting_value'] : $default;
    }

    public static function getAll(): array {
        $rows = Database::fetchAll("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        foreach ($rows as $r) {
            $settings[$r['setting_key']] = $r['setting_value'];
        }
        return $settings;
    }

    public static function set(string $key, ?string $value): bool {
        $exists = Database::fetch("SELECT id FROM settings WHERE setting_key = ?", [$key]);
        if ($exists) {
            return Database::execute(
                "UPDATE settings SET setting_value = ?, updated_at = CURRENT_TIMESTAMP WHERE setting_key = ?",
                [$value, $key]
            );
        } else {
            return Database::execute(
                "INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)",
                [$key, $value]
            );
        }
    }

    public static function updateMany(array $settings): bool {
        foreach ($settings as $key => $val) {
            self::set($key, $val);
        }
        return true;
    }

    /**
     * Mengambil path web gambar QRIS toko.
     * Jika Owner belum mengunggah QRIS kustom atau file tidak ditemukan,
     * otomatis mengembalikan placeholder default /images/qris-menemaca.png.
     */
    public static function getQrisImage(): string {
        $custom = self::get('store_qris_image');
        if (!empty($custom)) {
            $relPath = '/' . ltrim($custom, '/');
            $absPath = __DIR__ . '/../../public' . $relPath;
            if (is_file($absPath)) {
                return $relPath;
            }
        }
        return '/images/qris-menemaca.png';
    }
}
