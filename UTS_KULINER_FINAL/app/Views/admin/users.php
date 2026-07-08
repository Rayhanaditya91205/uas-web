<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-display font-bold text-gray-900">Kelola Pengguna</h1>
        <p class="text-gray-500 mt-1">Pantau aktivitas dan data login pengguna terdaftar.</p>
    </div>
    <div class="flex items-center gap-3">
        <a href="/admin/login-logs" class="bg-white text-gray-700 px-4 py-2 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors flex items-center gap-2">
            <i class="ph ph-clock-counter-clockwise"></i> Riwayat Login
        </a>
        <div class="bg-brand-50 text-brand-600 px-4 py-2 rounded-lg border border-brand-100 flex items-center gap-2">
            <i class="ph ph-users text-xl"></i>
            <span class="font-semibold"><?= count($users) ?> Total Pengguna</span>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100">
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Pengguna</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Terdaftar Pada</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Login Terakhir</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($users as $user): ?>
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['username']) ?>&background=<?= $user['role'] === 'admin' ? '4f46e5' : 'f43f5e' ?>&color=fff" class="w-10 h-10 rounded-full border border-gray-100 shadow-sm" alt="">
                            <div>
                                <div class="font-semibold text-gray-900"><?= esc($user['username']) ?></div>
                                <div class="text-xs text-gray-500">ID: #<?= $user['id'] ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $user['role'] === 'admin' ? 'bg-indigo-100 text-indigo-700' : 'bg-rose-100 text-rose-700' ?>">
                            <?= ucfirst($user['role']) ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-600"><?= date('d M Y', strtotime($user['created_at'])) ?></div>
                        <div class="text-xs text-gray-400"><?= date('H:i', strtotime($user['created_at'])) ?> WIB</div>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($user['last_login']): ?>
                            <div class="text-sm text-gray-600 font-medium"><?= date('d M Y', strtotime($user['last_login'])) ?></div>
                            <div class="text-xs text-gray-400"><?= date('H:i', strtotime($user['last_login'])) ?> WIB</div>
                        <?php else: ?>
                            <span class="text-xs text-gray-400 italic">Belum pernah login</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <?php if ($user['role'] !== 'admin'): ?>
                                <a href="/admin/users/promote/<?= $user['id'] ?>" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="Jadikan Admin">
                                    <i class="ph ph-shield-plus text-xl"></i>
                                </a>
                            <?php endif; ?>
                            
                            <?php if ($user['id'] != session()->get('id')): ?>
                                <a href="/admin/users/delete/<?= $user['id'] ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus User">
                                    <i class="ph ph-trash text-xl"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <?php if (empty($users)): ?>
    <div class="py-20 text-center">
        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
            <i class="ph ph-users text-4xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900">Belum ada pengguna</h3>
        <p class="text-gray-500">Data pengguna akan muncul di sini.</p>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
