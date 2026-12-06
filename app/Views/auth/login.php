<?php
/** Variabel dari controller: $oldEmail */
$pageTitle = 'Masuk';
ob_start();
?>
<div class="mb-7">
    <h1 class="font-serif font-extrabold text-3xl text-[#234638]">Selamat datang kembali</h1>
    <p class="text-sm text-gray-500 mt-1.5">Silakan masuk ke akun Anda yang telah terdaftar menggunakan email dan kata sandi.</p>
</div>

<form action="/login" method="POST" id="login-form" class="space-y-5" autocomplete="on">
    <?= csrf_field() ?>
    <!-- Honeypot anti-bot: dibiarkan kosong oleh manusia -->
    <div style="position:absolute;left:-9999px;top:-9999px" aria-hidden="true">
        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    </div>

    <div>
        <label for="email" class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Email</label>
        <input id="email" type="email" name="email" required maxlength="150" autocomplete="username" inputmode="email"
               value="<?= e($oldEmail) ?>" placeholder="nama@email.com"
               class="w-full px-4 py-3.5 bg-white border border-[#EAE8E2] rounded-xl text-sm focus:outline-none focus:border-[#234638] focus:ring-4 focus:ring-[#234638]/10 transition">
    </div>

    <div>
        <div class="flex items-center justify-between mb-1.5">
            <label for="password" class="text-xs font-bold text-gray-700">Kata Sandi</label>
            <a href="mailto:halo@menemaca.com?subject=Bantuan%20Reset%20Kata%20Sandi" class="text-[11px] text-[#234638] font-semibold hover:underline">Lupa kata sandi?</a>
        </div>
        <div class="relative">
            <input id="password" type="password" name="password" required maxlength="200" autocomplete="current-password"
                   placeholder="Masukkan kata sandi"
                   class="w-full px-4 pr-12 py-3.5 bg-white border border-[#EAE8E2] rounded-xl text-sm focus:outline-none focus:border-[#234638] focus:ring-4 focus:ring-[#234638]/10 transition">
            <button type="button" data-toggle-password="password" class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 text-gray-400 hover:text-[#234638] transition" aria-label="Tampilkan atau sembunyikan kata sandi">
                <svg class="w-5 h-5" data-eye-open fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z"/></svg>
                <svg class="w-5 h-5 hidden" data-eye-closed fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.6 6.1A9.7 9.7 0 0112 6c6 0 9.5 6 9.5 6a17 17 0 01-3.2 3.9M6.6 6.6C3.9 8.4 2.5 12 2.5 12s3.5 7 9.5 7c1.6 0 3-.4 4.3-1M9.9 9.9a3 3 0 004.2 4.2"/></svg>
            </button>
        </div>
        <p id="caps-warning" class="hidden mt-1.5 text-[11px] font-semibold text-amber-700">⚠️ Caps Lock sedang aktif.</p>
    </div>

    <button type="submit" id="submit-btn"
            class="w-full py-3.5 bg-gradient-to-b from-[#2d5a49] to-[#193328] hover:from-[#234638] hover:to-[#112219] text-white font-bold text-sm rounded-xl shadow-lg shadow-[#234638]/25 transition disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center gap-2">
        <svg class="hidden w-4 h-4 auth-spin" data-spinner fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-opacity=".3" stroke-width="3"/><path d="M21 12a9 9 0 00-9-9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
        <span data-label>Masuk ke Akun</span>
    </button>

    <p class="text-center text-[11px] text-gray-400">
        Koneksi dan kata sandi Anda dilindungi enkripsi
    </p>
</form>

<div id="register-cta" class="mt-6 pt-6 border-t border-[#EAE8E2] text-center text-sm text-gray-500">
    Belum punya akun?
    <a href="/register" class="font-bold text-[#234638] hover:underline">Daftar sekarang</a>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/auth.php';
