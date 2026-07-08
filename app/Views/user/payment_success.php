<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto py-20 text-center">
    <div class="w-32 h-32 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-10 shadow-xl">
        <i class="ph-fill ph-check-circle text-6xl text-green-600"></i>
    </div>
    
    <h1 class="font-display text-5xl font-bold text-brand-900 uppercase tracking-widest mb-4">Payment Success!</h1>
    <p class="text-xl text-brand-800 mb-12">Terima kasih atas dukungannya. Akun Anda kini memiliki akses ke semua fitur eksklusif Kuliner Nusantara.</p>
    
    <div class="flex flex-col md:flex-row gap-4 justify-center">
        <a href="/" class="bg-brand-900 text-brand-500 font-bold px-10 py-4 rounded-xl hover:bg-brand-500 hover:text-brand-900 transition-all shadow-lg uppercase tracking-widest">
            Kembali Beranda
        </a>
        <a href="/payments" class="bg-brand-50 text-brand-900 font-bold px-10 py-4 rounded-xl border border-brand-500/20 hover:bg-white transition-all uppercase tracking-widest">
            Lihat Transaksi
        </a>
    </div>
</div>
<?= $this->endSection() ?>
