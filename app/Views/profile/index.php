<?php
$pageTitle = 'Profil Saya';
ob_start();
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-serif font-extrabold text-[#234638]">Profil Akun Saya</h1>
        <p class="text-xs sm:text-sm text-gray-500">Kelola data pribadi dan informasi keamanan akun Anda</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Sidebar Navigation -->
        <div class="bg-white p-6 rounded-3xl border border-[#EAE8E2] space-y-4 shadow-xs h-fit">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                <img src="<?= e($user['avatar'] ?? '/images/default-avatar.png') ?>" alt="Avatar" class="w-12 h-12 rounded-full object-cover">
                <div>
                    <h3 class="font-bold text-sm text-gray-900"><?= e($user['name']) ?></h3>
                    <p class="text-[11px] text-gray-500"><?= e($user['email']) ?></p>
                </div>
            </div>
            <nav class="space-y-1 text-xs font-semibold">
                <a href="/profil" class="block px-3 py-2 bg-[#234638] text-white rounded-xl">Profil Saya</a>
                <a href="/alamat" class="block px-3 py-2 text-gray-700 hover:bg-[#F8F5EF] rounded-xl">Buku Alamat</a>
                <a href="/pesanan" class="block px-3 py-2 text-gray-700 hover:bg-[#F8F5EF] rounded-xl">Pesanan Saya</a>
                <a href="/wishlist" class="block px-3 py-2 text-gray-700 hover:bg-[#F8F5EF] rounded-xl">Wishlist Saya</a>
            </nav>
        </div>

        <!-- Form Edit Profile -->
        <div class="md:col-span-2 bg-white p-6 sm:p-8 rounded-3xl border border-[#EAE8E2] shadow-xs space-y-6">
            <h2 class="font-serif font-bold text-lg text-[#234638] pb-3 border-b border-gray-100">
                Perbarui Informasi Diri
            </h2>

            <form action="/profil" method="POST" class="space-y-4 text-xs">
                <?= csrf_field() ?>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" required value="<?= e($user['name']) ?>" class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638]">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Alamat Email (Tidak dapat diubah)</label>
                    <input type="email" disabled value="<?= e($user['email']) ?>" class="w-full px-3.5 py-2.5 bg-gray-100 border border-[#EAE8E2] rounded-xl text-gray-500 cursor-not-allowed">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Nomor Telepon / WhatsApp</label>
                    <input type="tel" name="phone" value="<?= e($user['phone'] ?? '') ?>" class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl focus:outline-none focus:border-[#234638]">
                </div>

                <div class="pt-4 border-t border-gray-100">
                    <h3 class="font-bold text-sm text-[#234638] mb-1">Ubah Kata Sandi (Opsional)</h3>
                    <p class="text-[11px] text-gray-500 mb-3">Kosongkan jika Anda tidak ingin mengubah kata sandi.</p>

                    <div class="space-y-3">
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Kata Sandi Saat Ini</label>
                            <input type="password" name="current_password" placeholder="••••••••" class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                        </div>
                        <div>
                            <label class="block font-bold text-gray-700 mb-1">Kata Sandi Baru</label>
                            <input type="password" name="new_password" placeholder="••••••••" class="w-full px-3.5 py-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
                        </div>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="px-6 py-2.5 bg-[#234638] hover:bg-[#193328] text-white font-bold text-xs rounded-xl shadow transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/main.php';
?>
