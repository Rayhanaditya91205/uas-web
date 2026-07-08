<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-display font-bold text-gray-900">Riwayat Login</h1>
        <p class="text-gray-500 mt-1">Daftar lengkap aktivitas masuk pengguna ke sistem.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="/admin/users" class="bg-white text-gray-700 px-4 py-2 rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors flex items-center gap-2">
            <i class="ph ph-users"></i> Daftar User
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50/50 border-b border-gray-100">
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Pengguna</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Waktu Login</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">IP Address</th>
                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">Perangkat / User Agent</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($logs as $log): ?>
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-brand-100 flex items-center justify-center text-brand-600 font-bold text-xs">
                                <?= strtoupper(substr($log['username'], 0, 1)) ?>
                            </div>
                            <div>
                                <div class="font-semibold text-gray-900"><?= esc($log['username']) ?></div>
                                <div class="text-[10px] uppercase font-bold text-gray-400"><?= $log['role'] ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-700 font-medium"><?= date('d M Y', strtotime($log['login_at'])) ?></div>
                        <div class="text-xs text-gray-400"><?= date('H:i:s', strtotime($log['login_at'])) ?> WIB</div>
                    </td>
                    <td class="px-6 py-4">
                        <code class="text-xs bg-gray-100 px-2 py-1 rounded text-gray-600"><?= $log['ip_address'] ?></code>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-xs text-gray-500 truncate max-w-xs" title="<?= esc($log['user_agent']) ?>">
                            <?= esc($log['user_agent']) ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <?php if (empty($logs)): ?>
    <div class="py-20 text-center">
        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-300">
            <i class="ph ph-clock-counter-clockwise text-4xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900">Belum ada riwayat login</h3>
        <p class="text-gray-500">Aktivitas login akan muncul di sini.</p>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
