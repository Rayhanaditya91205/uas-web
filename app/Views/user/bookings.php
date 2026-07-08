<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-6xl mx-auto py-10">
    <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-6">
        <div>
            <h1 class="font-display text-4xl font-bold text-brand-900 uppercase tracking-widest mb-2">Reservasi Saya</h1>
            <p class="text-brand-500 font-medium">Kelola pesanan tempat dan kunjungan kuliner Anda.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (empty($bookings)): ?>
            <div class="col-span-full text-center py-20 bg-white/50 rounded-[3rem] border-2 border-dashed border-brand-500/20">
                <i class="ph ph-calendar-blank text-7xl text-brand-500/20 mb-4 block"></i>
                <p class="text-brand-500 font-medium italic">Anda belum memiliki riwayat reservasi.</p>
                <a href="/" class="mt-6 inline-block bg-brand-900 text-brand-500 font-bold px-8 py-3 rounded-xl hover:bg-brand-500 hover:text-brand-900 transition-all uppercase tracking-widest text-xs">Jelajahi Kuliner</a>
            </div>
        <?php else: ?>
            <?php foreach ($bookings as $b): ?>
                <div class="bg-white rounded-[2rem] shadow-xl border border-brand-500/10 overflow-hidden group hover:scale-[1.02] transition-all duration-500">
                    <div class="relative h-48">
                        <img src="<?= $b['photo'] ? (filter_var($b['photo'], FILTER_VALIDATE_URL) ? $b['photo'] : base_url('uploads/locations/' . $b['photo'])) : 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=400' ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="<?= $b['location_name'] ?>">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-6">
                            <h3 class="text-white font-display text-xl font-bold uppercase tracking-widest"><?= $b['location_name'] ?></h3>
                        </div>
                        <div class="absolute top-4 right-6">
                            <?php if ($b['status'] == 'success'): ?>
                                <span class="bg-green-500 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Confirmed</span>
                            <?php elseif ($b['status'] == 'pending'): ?>
                                <span class="bg-amber-500 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Awaiting Payment</span>
                            <?php else: ?>
                                <span class="bg-red-500 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest"><?= $b['status'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="p-8">
                        <div class="space-y-4 mb-8">
                            <div class="flex items-center gap-3">
                                <i class="ph ph-calendar text-brand-500 text-xl"></i>
                                <span class="text-sm font-bold text-brand-900"><?= date('D, d M Y - H:i', strtotime($b['booking_date'])) ?></span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="ph ph-users text-brand-500 text-xl"></i>
                                <span class="text-sm font-bold text-brand-900"><?= $b['total_guests'] ?> Orang</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class="ph ph-receipt text-brand-500 text-xl"></i>
                                <span class="text-sm font-bold text-brand-900">Total: Rp<?= number_format($b['total_price'], 0, ',', '.') ?></span>
                            </div>
                        </div>

                        <?php if ($b['status'] == 'pending'): ?>
                            <a href="/checkout-booking/<?= $b['order_id'] ?>" class="block w-full text-center bg-brand-900 text-brand-500 font-bold py-4 rounded-xl hover:bg-brand-500 hover:text-brand-900 transition-all uppercase tracking-widest text-xs">
                                Selesaikan Pembayaran
                            </a>
                        <?php else: ?>
                            <div class="text-center py-3 border border-brand-500/10 rounded-xl bg-brand-50/50">
                                <span class="text-[10px] font-bold text-brand-500 uppercase tracking-widest">Order ID: <?= $b['order_id'] ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
