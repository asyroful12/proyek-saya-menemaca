<?php
/** Variabel dari controller: $old (name, email, phone) */
$pageTitle = 'Daftar Akun';
$panelHeading = 'Mulai Perjalanan<br>Membaca <span class="italic text-[#E8CD8A]">Anda.</span>';
$panelText = 'Daftar gratis untuk menyimpan wishlist, mendapatkan voucher diskon, dan melacak setiap pesanan buku Anda.';
$old = $old ?? [];
$in = 'w-full px-4 py-3.5 bg-white border border-[#EAE8E2] rounded-xl text-sm focus:outline-none focus:border-[#234638] focus:ring-4 focus:ring-[#234638]/10 transition';
ob_start();
?>
<div class="mb-6">
    <h1 class="font-serif font-extrabold text-3xl text-[#234638]">Buat akun pelanggan</h1>
    <p class="text-sm text-gray-500 mt-1.5">Hanya butuh satu menit. Kata sandi Anda disimpan terenkripsi.</p>
</div>

<form action="/register" method="POST" id="register-form" class="space-y-4" autocomplete="on">
    <?= csrf_field() ?>
    <div style="position:absolute;left:-9999px;top:-9999px" aria-hidden="true">
        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    </div>

    <div>
        <label for="name" class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap</label>
        <input id="name" type="text" name="name" required minlength="3" maxlength="100" autocomplete="name"
               value="<?= e($old['name'] ?? '') ?>" placeholder="Nama sesuai identitas" class="<?= $in ?>">
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label for="email" class="block text-xs font-bold text-gray-700 mb-1.5">Email</label>
            <input id="email" type="email" name="email" required maxlength="150" autocomplete="email" inputmode="email"
                   value="<?= e($old['email'] ?? '') ?>" placeholder="nama@email.com" class="<?= $in ?>">
        </div>
        <div>
            <label for="phone" class="block text-xs font-bold text-gray-700 mb-1.5">No. Telepon <span class="font-normal text-gray-400">(opsional)</span></label>
            <input id="phone" type="tel" name="phone" maxlength="20" autocomplete="tel" inputmode="tel"
                   value="<?= e($old['phone'] ?? '') ?>" placeholder="0812xxxxxxxx" class="<?= $in ?>">
        </div>
    </div>

    <div>
        <label for="password" class="block text-xs font-bold text-gray-700 mb-1.5">Kata Sandi</label>
        <div class="relative">
            <input id="password" type="password" name="password" required minlength="8" maxlength="72" autocomplete="new-password"
                   placeholder="Minimal 8 karakter" class="<?= $in ?> pr-12" data-strength-source>
            <button type="button" data-toggle-password="password" class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 text-gray-400 hover:text-[#234638] transition" aria-label="Tampilkan atau sembunyikan kata sandi">
                <svg class="w-5 h-5" data-eye-open fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z"/></svg>
                <svg class="w-5 h-5 hidden" data-eye-closed fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.6 6.1A9.7 9.7 0 0112 6c6 0 9.5 6 9.5 6a17 17 0 01-3.2 3.9M6.6 6.6C3.9 8.4 2.5 12 2.5 12s3.5 7 9.5 7c1.6 0 3-.4 4.3-1M9.9 9.9a3 3 0 004.2 4.2"/></svg>
            </button>
        </div>
        <!-- Pengukur kekuatan -->
        <div class="mt-2.5 flex gap-1.5" aria-hidden="true">
            <span data-bar class="h-1.5 flex-1 rounded-full bg-[#EAE8E2] transition-colors"></span>
            <span data-bar class="h-1.5 flex-1 rounded-full bg-[#EAE8E2] transition-colors"></span>
            <span data-bar class="h-1.5 flex-1 rounded-full bg-[#EAE8E2] transition-colors"></span>
            <span data-bar class="h-1.5 flex-1 rounded-full bg-[#EAE8E2] transition-colors"></span>
        </div>
        <p id="strength-label" class="text-[11px] text-gray-500 mt-1.5" aria-live="polite">Gunakan huruf besar/kecil, angka, dan simbol.</p>
        <ul class="mt-2 grid grid-cols-2 gap-x-3 gap-y-1 text-[11px] text-gray-400">
            <li data-rule="len">○ Minimal 8 karakter</li>
            <li data-rule="letter">○ Mengandung huruf</li>
            <li data-rule="digit">○ Mengandung angka</li>
            <li data-rule="mix">○ Huruf besar &amp; kecil / simbol</li>
        </ul>
    </div>

    <div>
        <label for="password_confirmation" class="block text-xs font-bold text-gray-700 mb-1.5">Ulangi Kata Sandi</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required maxlength="72" autocomplete="new-password"
               placeholder="Ketik ulang kata sandi" class="<?= $in ?>">
        <p id="match-label" class="text-[11px] mt-1.5 min-h-[16px]" aria-live="polite"></p>
    </div>

    <button type="submit" id="submit-btn"
            class="w-full py-3.5 bg-gradient-to-b from-[#2d5a49] to-[#193328] hover:from-[#234638] hover:to-[#112219] text-white font-bold text-sm rounded-xl shadow-lg shadow-[#234638]/25 transition disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center gap-2">
        <svg class="hidden w-4 h-4 auth-spin" data-spinner fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
        <span data-label>Daftar Sekarang</span>
    </button>
</form>

<div class="mt-6 pt-6 border-t border-[#EAE8E2] text-center text-sm text-gray-500">
    Sudah punya akun?
    <a href="/login" class="font-bold text-[#234638] hover:underline">Masuk di sini</a>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
