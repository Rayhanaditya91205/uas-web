<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto py-10">
    <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-2xl border border-brand-500/20 overflow-hidden">
        <div class="bg-gradient-to-r from-brand-900 to-brand-800 p-10 text-center border-b border-brand-500/30">
            <div class="w-20 h-20 bg-brand-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg rotate-3 group-hover:rotate-0 transition-transform">
                <i class="ph-fill ph-sketch-logo text-4xl text-brand-900"></i>
            </div>
            <h1 class="font-display text-4xl font-bold text-brand-100 uppercase tracking-[0.3em] mb-3">Upgrade to Premium</h1>
            <p class="text-brand-500 font-medium tracking-widest text-sm uppercase italic">Dapatkan Akses Eksklusif & Fitur Terbatas</p>
        </div>

        <div class="p-8 md:p-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-2xl font-display font-bold text-brand-900 mb-6 border-b border-brand-500/20 pb-4"><?= $item['name'] ?></h3>
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-center gap-3 text-brand-800 font-medium">
                            <i class="ph-bold ph-check-circle text-brand-500 text-xl"></i>
                            Rekomendasi Kuliner Tersembunyi
                        </li>
                        <li class="flex items-center gap-3 text-brand-800 font-medium">
                            <i class="ph-bold ph-check-circle text-brand-500 text-xl"></i>
                            Voucher Diskon Restoran Mitra
                        </li>
                        <li class="flex items-center gap-3 text-brand-800 font-medium">
                            <i class="ph-bold ph-check-circle text-brand-500 text-xl"></i>
                            Tanpa Iklan & Prioritas Support
                        </li>
                        <li class="flex items-center gap-3 text-brand-800 font-medium">
                            <i class="ph-bold ph-check-circle text-brand-500 text-xl"></i>
                            Badge Profil "Noble Reviewer"
                        </li>
                    </ul>
                    <p class="text-brand-500 text-sm italic mb-4"><?= $item['description'] ?></p>
                </div>

                <div class="bg-brand-50 p-8 rounded-3xl border border-brand-500/20 shadow-inner text-center">
                    <div class="text-brand-500 text-xs font-bold uppercase tracking-widest mb-2">Total Investasi</div>
                    <div class="text-5xl font-display font-bold text-brand-900 mb-8">Rp<?= number_format($item['price'], 0, ',', '.') ?></div>
                    
                    <button id="pay-button" class="w-full bg-brand-900 text-brand-500 font-bold px-8 py-5 rounded-2xl hover:bg-brand-500 hover:text-brand-900 transition-all shadow-[0_15px_30px_rgba(0,0,0,0.1)] flex items-center justify-center gap-4 group active:scale-95">
                        <span class="uppercase tracking-widest">Bayar Sekarang</span>
                        <i class="ph-bold ph-arrow-right group-hover:translate-x-2 transition-transform"></i>
                    </button>
                    
                    <div class="mt-6 flex items-center justify-center gap-4">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/70/Midtrans.png/1200px-Midtrans.png" class="h-4 opacity-50 grayscale hover:grayscale-0 transition-all" alt="Midtrans">
                        <div class="h-4 w-[1px] bg-brand-500/20"></div>
                        <span class="text-[10px] text-brand-500 font-bold uppercase tracking-tighter">Secure Payment</span>
                    </div>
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

        fetch('/payment/process', {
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
                    onSuccess: function(result) {
                        window.location.href = '/payment/success';
                    },
                    onPending: function(result) {
                        window.location.href = '/payments';
                    },
                    onError: function(result) {
                        alert("Pembayaran Gagal!");
                        location.reload();
                    },
                    onClose: function() {
                        payButton.disabled = false;
                        payButton.innerHTML = '<span class="uppercase tracking-widest">Bayar Sekarang</span><i class="ph-bold ph-arrow-right"></i>';
                    }
                });
            } else {
                alert(data.message);
                payButton.disabled = false;
                payButton.innerHTML = '<span class="uppercase tracking-widest">Bayar Sekarang</span><i class="ph-bold ph-arrow-right"></i>';
            }
        });
    };
</script>
<?= $this->endSection() ?>
