<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-6xl mx-auto py-10">
    <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6">
        <div>
            <h1 class="font-display text-4xl font-bold text-brand-900 uppercase tracking-widest mb-2">Riwayat Transaksi</h1>
            <p class="text-brand-500 font-medium">Pantau status pembayaran premium Anda di sini.</p>
        </div>
        <a href="/checkout" class="bg-brand-500 text-brand-900 font-bold px-8 py-3 rounded-xl hover:bg-brand-900 hover:text-brand-500 transition-all shadow-lg flex items-center gap-2">
            <i class="ph-bold ph-plus"></i>
            UPGRADE LAGI
        </a>
    </div>

    <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-2xl border border-brand-500/20 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-brand-900 text-brand-500 uppercase text-[10px] tracking-[0.2em] font-bold">
                        <th class="px-8 py-5">Order ID</th>
                        <th class="px-8 py-5">Tanggal</th>
                        <th class="px-8 py-5">Nominal</th>
                        <th class="px-8 py-5">Metode</th>
                        <th class="px-8 py-5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-500/10">
                    <?php if (empty($payments)): ?>
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <i class="ph ph-receipt text-6xl text-brand-500/20 mb-4 block"></i>
                                <p class="text-brand-500 font-medium italic">Belum ada riwayat transaksi.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($payments as $p): ?>
                            <tr class="hover:bg-brand-50 transition-colors">
                                <td class="px-8 py-6">
                                    <span class="font-bold text-brand-900 font-mono"><?= $p['order_id'] ?></span>
                                </td>
                                <td class="px-8 py-6 text-sm text-brand-800">
                                    <?= date('d M Y, H:i', strtotime($p['created_at'])) ?>
                                </td>
                                <td class="px-8 py-6 font-bold text-brand-900">
                                    Rp<?= number_format($p['amount'], 0, ',', '.') ?>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="text-xs uppercase font-bold text-brand-500 tracking-wider">
                                        <?= strtoupper(str_replace('_', ' ', $p['payment_type'] ?? 'Snap Gateway')) ?>
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <?php if ($p['status'] == 'success'): ?>
                                        <span class="px-4 py-1.5 bg-green-100 text-green-700 rounded-full text-[10px] font-black uppercase tracking-widest border border-green-200">
                                            Success
                                        </span>
                                    <?php elseif ($p['status'] == 'pending'): ?>
                                        <span class="px-4 py-1.5 bg-amber-100 text-amber-700 rounded-full text-[10px] font-black uppercase tracking-widest border border-amber-200">
                                            Pending
                                        </span>
                                    <?php else: ?>
                                        <span class="px-4 py-1.5 bg-red-100 text-red-700 rounded-full text-[10px] font-black uppercase tracking-widest border border-red-200">
                                            <?= ucfirst($p['status']) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
