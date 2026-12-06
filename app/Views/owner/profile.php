<?php
$pageTitle = 'Profil Pemilik (Owner)';
ob_start();
?>

<div class="max-w-2xl space-y-8">
    <div>
        <h2 class="text-xl font-serif font-bold text-[#234638]">Profil Pemilik Toko</h2>
        <p class="text-xs text-gray-500">Kelola informasi kredensial dan kata sandi akses tertinggi Anda.</p>
    </div>

    <form action="/owner/profile" method="POST" class="bg-white rounded-3xl border border-[#EAE8E2] p-6 sm:p-8 shadow-xs space-y-4 text-xs">
        <?= csrf_field() ?>

        <div>
            <label class="block font-bold text-gray-700 mb-1">Nama Lengkap *</label>
            <input type="text" name="name" required value="<?= e($user['name']) ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl font-bold">
        </div>

        <div>
            <label class="block font-bold text-gray-700 mb-1">Email Utama</label>
            <input type="email" disabled value="<?= e($user['email']) ?>" class="w-full p-2.5 bg-gray-100 border border-[#EAE8E2] rounded-xl text-gray-500 cursor-not-allowed">
        </div>

        <div>
            <label class="block font-bold text-gray-700 mb-1">Nomor Telepon</label>
            <input type="tel" name="phone" value="<?= e($user['phone'] ?? '') ?>" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
        </div>

        <div class="pt-4 border-t border-gray-100">
            <h3 class="font-bold text-sm text-[#234638] mb-1">Perbarui Kata Sandi</h3>
            <p class="text-[11px] text-gray-500 mb-3">Kosongkan kolom di bawah jika tidak ingin mengganti kata sandi.</p>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Kata Sandi Baru</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
            </div>
        </div>

        <div class="pt-4 flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-[#234638] text-white font-bold rounded-xl shadow hover:bg-[#193328] transition">
                Simpan Profil
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/owner.php';
?>
