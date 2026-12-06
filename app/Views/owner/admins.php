<?php
$pageTitle = 'Manajemen Admin Toko';
ob_start();
?>

<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-serif font-bold text-[#234638]">Kelola Akun Administrator</h2>
            <p class="text-xs text-gray-500">Pemilik dapat menambah akun admin baru, mengedit data, dan menonaktifkan admin.</p>
        </div>
        <button onclick="document.getElementById('add-admin-modal').classList.remove('hidden')" class="px-5 py-2.5 bg-[#234638] text-white font-bold text-xs rounded-xl shadow hover:bg-[#193328] transition flex items-center gap-2">
            <span>+ Tambah Admin Baru</span>
        </button>
    </div>

    <!-- Admins Table -->
    <div class="bg-white rounded-3xl border border-[#EAE8E2] p-6 shadow-xs overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead>
                <tr class="text-gray-400 font-bold uppercase text-[10px] border-b border-gray-100 pb-2">
                    <th class="py-3 px-3">Nama Admin</th>
                    <th class="py-3 px-3">Email</th>
                    <th class="py-3 px-3">Telepon</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 px-3">Terdaftar Sejak</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($admins as $adm): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3.5 px-3">
                            <div class="flex items-center gap-3">
                                <img src="<?= e($adm['avatar'] ?? '/images/default-avatar.png') ?>" alt="Avatar" class="w-8 h-8 rounded-full object-cover">
                                <span class="font-bold text-gray-900"><?= e($adm['name']) ?></span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 text-gray-600"><?= e($adm['email']) ?></td>
                        <td class="py-3.5 px-3 text-gray-600"><?= e($adm['phone'] ?? '-') ?></td>
                        <td class="py-3.5 px-3">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold <?= $adm['status'] === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' ?>">
                                <?= strtoupper($adm['status']) ?>
                            </span>
                        </td>
                        <td class="py-3.5 px-3 text-gray-400"><?= date('d M Y', strtotime($adm['created_at'])) ?></td>
                        <td class="py-3.5 px-3 text-right space-x-2">
                            <button onclick="editAdmin(<?= htmlspecialchars(json_encode($adm)) ?>)" class="text-[#234638] font-bold hover:underline">
                                Edit
                            </button>
                            <a href="/owner/admins/status/<?= $adm['id'] ?>" onclick="return confirm('Ubah status aktif/nonaktif untuk admin ini?')" class="<?= $adm['status'] === 'active' ? 'text-rose-600' : 'text-emerald-600' ?> font-bold hover:underline">
                                <?= $adm['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Admin -->
<div id="add-admin-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-[#EAE8E2] space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-gray-100">
            <h3 class="font-serif font-bold text-lg text-[#234638]">Tambah Akun Admin Baru</h3>
            <button onclick="document.getElementById('add-admin-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 font-bold">✕</button>
        </div>

        <form action="/owner/admins/tambah" method="POST" class="space-y-3 text-xs">
            <?= csrf_field() ?>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" required placeholder="Contoh: Dewi Lestari" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Alamat Email *</label>
                <input type="email" name="email" required placeholder="admin@menemaca.com" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Nomor Telepon</label>
                <input type="tel" name="phone" placeholder="081233445566" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Kata Sandi Awal *</label>
                <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
            </div>
            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="document.getElementById('add-admin-modal').classList.add('hidden')" class="px-4 py-2 border rounded-xl font-bold text-gray-600">Batal</button>
                <button type="submit" class="px-5 py-2 bg-[#234638] text-white font-bold rounded-xl shadow hover:bg-[#193328]">Simpan Admin</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Admin -->
<div id="edit-admin-modal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-[#EAE8E2] space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-gray-100">
            <h3 class="font-serif font-bold text-lg text-[#234638]">Ubah Informasi Admin</h3>
            <button onclick="document.getElementById('edit-admin-modal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 font-bold">✕</button>
        </div>

        <form id="edit-admin-form" action="" method="POST" class="space-y-3 text-xs">
            <?= csrf_field() ?>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Nama Lengkap *</label>
                <input id="edit_admin_name" type="text" name="name" required class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Email (Tetap)</label>
                <input id="edit_admin_email" type="email" disabled class="w-full p-2.5 bg-gray-100 border border-[#EAE8E2] rounded-xl text-gray-500">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Nomor Telepon</label>
                <input id="edit_admin_phone" type="tel" name="phone" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
            </div>
            <div>
                <label class="block font-bold text-gray-700 mb-1">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" placeholder="••••••••" class="w-full p-2.5 bg-[#F8F5EF] border border-[#EAE8E2] rounded-xl">
            </div>
            <div class="flex justify-end gap-3 pt-3">
                <button type="button" onclick="document.getElementById('edit-admin-modal').classList.add('hidden')" class="px-4 py-2 border rounded-xl font-bold text-gray-600">Batal</button>
                <button type="submit" class="px-5 py-2 bg-[#234638] text-white font-bold rounded-xl shadow hover:bg-[#193328]">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>

<script>
function editAdmin(admin) {
    document.getElementById('edit-admin-form').action = (window.APP_BASE || '') + '/owner/admins/edit/' + admin.id;
    document.getElementById('edit_admin_name').value = admin.name;
    document.getElementById('edit_admin_email').value = admin.email;
    document.getElementById('edit_admin_phone').value = admin.phone || '';
    document.getElementById('edit-admin-modal').classList.remove('hidden');
}
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layouts/owner.php';
?>
