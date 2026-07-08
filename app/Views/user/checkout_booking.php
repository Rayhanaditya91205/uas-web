<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto py-10">
    <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-2xl border border-brand-500/20 overflow-hidden">
        <div class="bg-gradient-to-r from-brand-900 to-brand-800 p-10 text-center border-b border-brand-500/30">
            <h1 class="font-display text-4xl font-bold text-brand-100 uppercase tracking-[0.3em] mb-3 text-center">Checkout Reservasi</h1>
            <p class="text-brand-500 font-medium tracking-widest text-sm uppercase italic text-center">Konfirmasi Kunjungan Anda di <?= $location['name'] ?></p>
        </div>

        <div class="p-8 md:p-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <div class="bg-brand-50 p-6 rounded-2xl border border-brand-500/10">
                        <div class="text-brand-500 text-[10px] font-bold uppercase tracking-widest mb-4">Detail Kunjungan</div>
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span class="text-gray-500 text-sm">Lokasi</span>
                                <span class="text-brand-900 font-bold"><?= $location['name'] ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 text-sm">Tanggal</span>
                                <span class="text-brand-900 font-bold"><?= date('d M Y', strtotime($booking['booking_date'])) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 text-sm">Waktu</span>
                                <span class="text-brand-900 font-bold"><?= date('H:i', strtotime($booking['booking_date'])) ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500 text-sm">Jumlah Tamu</span>
                                <span class="text-brand-900 font-bold"><?= $booking['total_guests'] ?> Orang</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-brand-900 p-8 rounded-3xl border border-brand-500/20 shadow-2xl text-center">
                    <div class="text-brand-500 text-xs font-bold uppercase tracking-widest mb-2">Total Pembayaran</div>
                    <div class="text-5xl font-display font-bold text-brand-100 mb-8">Rp<?= number_format($booking['total_price'], 0, ',', '.') ?></div>
                    
                    <button id="pay-button" class="w-full bg-brand-500 text-brand-900 font-bold px-8 py-5 rounded-2xl hover:bg-brand-100 transition-all shadow-lg flex items-center justify-center gap-4 group active:scale-95">
                        <span class="uppercase tracking-widest">Bayar Sekarang</span>
                        <i class="ph-bold ph-arrow-right group-hover:translate-x-2 transition-transform"></i>
                    </button>
                    
                    <p class="mt-6 text-[10px] text-brand-500 font-medium uppercase tracking-widest italic">*Pembayaran ini adalah deposit/booking fee untuk menjamin ketersediaan tempat.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Midtrans Snap JS -->
<script type="text/javascript"
        src="<?= env('midtrans.isProduction') === 'true' ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' ?>"
        data-client-key="<?= env('midtrans.clientKey') ?>"></script>

<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    payButton.onclick = function() {
        payButton.disabled = true;
        payButton.innerHTML = '<i class="ph ph-circle-notch animate-spin"></i> Processing...';

        // Re-use payment process but with specific order ID
        fetch('/payment/process-booking/<?= $booking['order_id'] ?>', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                '<?= config('Security')->headerName ?>': '<?= csrf_hash() ?>'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.snap.pay(data.snap_token, {
                    onSuccess: function(result) { window.location.href = '/payment/success'; },
                    onPending: function(result) { window.location.href = '/bookings'; },
                    onError: function(result) { alert("Gagal!"); location.reload(); },
                    onClose: function() { 
                        payButton.disabled = false; 
                        payButton.innerHTML = '<span class="uppercase tracking-widest">Bayar Sekarang</span><i class="ph-bold ph-arrow-right"></i>'; 
                    }
                });
            } else {
                alert(data.message);
                payButton.disabled = false;
            }
        });
    };
</script>
<?= $this->endSection() ?>
