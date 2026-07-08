<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto py-10">
    <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-2xl border border-brand-500/20 overflow-hidden">
        <div class="bg-gradient-to-r from-brand-900 to-brand-800 p-8 text-center border-b border-brand-500/30">
            <h1 class="font-display text-3xl font-bold text-brand-100 uppercase tracking-[0.2em] mb-2">Prakiraan Cuaca</h1>
            <p class="text-brand-500 font-medium tracking-widest text-sm uppercase">Cek Cuaca Sebelum Wisata Kuliner</p>
        </div>

        <div class="p-8 md:p-12">
            <form action="/external/weather" method="get" class="mb-12">
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="flex-1 relative group">
                        <i class="ph ph-map-pin absolute left-4 top-1/2 -translate-y-1/2 text-brand-500 text-xl group-focus-within:scale-110 transition-transform"></i>
                        <input type="text" name="city" value="<?= esc($city) ?>" placeholder="Masukkan nama kota..." 
                               class="w-full pl-12 pr-4 py-4 bg-brand-50 border border-brand-500/20 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-transparent transition-all outline-none font-medium">
                    </div>
                    <button type="submit" class="bg-brand-500 text-brand-900 font-bold px-10 py-4 rounded-xl hover:bg-brand-100 transition-all shadow-[0_10px_20px_rgba(197,160,89,0.2)] flex items-center justify-center gap-3 active:scale-95">
                        <i class="ph-bold ph-magnifying-glass"></i>
                        CARI CUACA
                    </button>
                </div>
            </form>

            <?php if (isset($weather['success']) && $weather['success']): ?>
                <?php $data = $weather['data']; ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                    <div class="text-center md:text-left bg-brand-50/50 p-8 rounded-2xl border border-brand-500/10">
                        <div class="flex items-center justify-center md:justify-start gap-4 mb-4">
                            <h2 class="text-5xl font-display font-bold text-brand-900"><?= esc($data['name']) ?></h2>
                            <span class="bg-brand-900 text-brand-500 px-3 py-1 rounded text-xs font-bold uppercase tracking-tighter"><?= $data['sys']['country'] ?></span>
                        </div>
                        <div class="flex items-center justify-center md:justify-start gap-6">
                            <div class="bg-brand-500 p-2 rounded-full shadow-lg">
                                <img src="https://openweathermap.org/img/wn/<?= $data['weather'][0]['icon'] ?>@2x.png" alt="Weather Icon" class="w-16 h-16">
                            </div>
                            <div>
                                <div class="text-6xl font-light text-brand-900 leading-none mb-1"><?= round($data['main']['temp']) ?>°C</div>
                                <div class="text-brand-500 font-bold uppercase tracking-widest text-sm"><?= esc($data['weather'][0]['description']) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-brand-900 p-6 rounded-2xl text-center border border-brand-500/20 shadow-xl">
                            <i class="ph-fill ph-drop text-3xl text-brand-500 mb-2"></i>
                            <div class="text-brand-100 text-2xl font-bold"><?= $data['main']['humidity'] ?>%</div>
                            <div class="text-brand-500 text-[10px] uppercase font-bold tracking-widest">Kelembaban</div>
                        </div>
                        <div class="bg-brand-900 p-6 rounded-2xl text-center border border-brand-500/20 shadow-xl">
                            <i class="ph-fill ph-wind text-3xl text-brand-500 mb-2"></i>
                            <div class="text-brand-100 text-2xl font-bold"><?= $data['wind']['speed'] ?> m/s</div>
                            <div class="text-brand-500 text-[10px] uppercase font-bold tracking-widest">Angin</div>
                        </div>
                        <div class="bg-brand-900 p-6 rounded-2xl text-center border border-brand-500/20 shadow-xl">
                            <i class="ph-fill ph-thermometer text-3xl text-brand-500 mb-2"></i>
                            <div class="text-brand-100 text-2xl font-bold"><?= round($data['main']['feels_like']) ?>°C</div>
                            <div class="text-brand-500 text-[10px] uppercase font-bold tracking-widest">Terasa Seperti</div>
                        </div>
                        <div class="bg-brand-900 p-6 rounded-2xl text-center border border-brand-500/20 shadow-xl">
                            <i class="ph-fill ph-gauge text-3xl text-brand-500 mb-2"></i>
                            <div class="text-brand-100 text-2xl font-bold"><?= $data['main']['pressure'] ?></div>
                            <div class="text-brand-500 text-[10px] uppercase font-bold tracking-widest">Tekanan</div>
                        </div>
                    </div>
                </div>
            <?php elseif (isset($weather['error'])): ?>
                <div class="bg-amber-50 border-2 border-amber-200 p-8 rounded-2xl text-center">
                    <div class="w-16 h-16 bg-amber-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ph-bold ph-warning text-amber-600 text-3xl"></i>
                    </div>
                    <h3 class="text-amber-800 font-bold text-xl mb-2">API Key Belum Dikonfigurasi</h3>
                    <p class="text-amber-700 font-medium mb-6">Silakan masukkan OpenWeatherMap API Key Anda di file <code class="bg-amber-100 px-2 py-1 rounded">.env</code> untuk mengaktifkan fitur ini.</p>
                    <a href="https://home.openweathermap.org/api_keys" target="_blank" class="inline-flex items-center gap-2 text-amber-900 font-bold border-b-2 border-amber-900 pb-1 hover:text-amber-600 hover:border-amber-600 transition-all">
                        Dapatkan API Key Gratis <i class="ph ph-arrow-square-out"></i>
                    </a>
                </div>
            <?php else: ?>
                <div class="bg-red-50 border-2 border-red-200 p-8 rounded-2xl text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ph-bold ph-x-circle text-red-600 text-3xl"></i>
                    </div>
                    <h3 class="text-red-800 font-bold text-xl mb-2">Gagal Mengambil Data</h3>
                    <p class="text-red-700 font-medium"><?= $weather['message'] ?? 'Kota tidak ditemukan atau terjadi gangguan pada server API.' ?></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-brand-50 p-6 text-center border-t border-brand-500/10">
            <p class="text-brand-500 text-xs font-bold uppercase tracking-[0.2em]">Data didukung oleh OpenWeatherMap API</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
