<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="mb-10">
    <h1 class="font-display text-4xl font-bold text-gray-900 mb-3">Koleksi <span class="text-brand-500">Favorit</span></h1>
    <p class="text-gray-500 text-lg">Tempat makan andalan yang selalu ingin kamu kunjungi lagi.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php if (empty($locations)): ?>
        <div class="col-span-full py-24 text-center bg-white rounded-[2.5rem] border border-gray-100 shadow-sm">
            <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-brand-50 mb-6">
                <i class="ph-fill ph-heart text-4xl text-brand-300"></i>
            </div>
            <h3 class="font-display font-bold text-2xl text-gray-900 mb-2">Belum ada favorit</h3>
            <p class="text-gray-500 max-w-sm mx-auto mb-8">Eksplorasi ribuan tempat makan di RasaLokal dan simpan tempat favoritmu di sini.</p>
            <a href="/" class="inline-flex items-center gap-2 bg-brand-500 text-white px-8 py-3.5 rounded-full font-bold shadow-lg shadow-brand-500/30 hover:bg-brand-600 transition-colors">
                <i class="ph ph-magnifying-glass"></i> Mulai Eksplorasi
            </a>
        </div>
    <?php else: ?>
        <?php foreach ($locations as $loc): ?>
            <div class="group bg-white rounded-[2rem] p-3 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full relative">
                
                <!-- Unfavorite Button -->
                <a href="/location/<?= $loc['id'] ?>/favorite" class="absolute top-6 right-6 z-10 w-10 h-10 bg-white rounded-full flex items-center justify-center shadow-lg text-brand-500 hover:text-white hover:bg-brand-500 transition-colors" title="Hapus dari favorit">
                    <i class="ph-fill ph-heart text-xl"></i>
                </a>

                <div class="relative h-56 rounded-[1.5rem] overflow-hidden mb-5">
                    <?php 
                        $photoSrc = 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=600&q=80';
                        if ($loc['photo']) {
                            $photoSrc = filter_var($loc['photo'], FILTER_VALIDATE_URL) ? $loc['photo'] : base_url('uploads/locations/' . $loc['photo']);
                        } else if (stripos($loc['category_name'], 'minum') !== false) {
                            $photoSrc = 'https://images.unsplash.com/photo-1544145945-f904253d0c7b?auto=format&fit=crop&w=600&q=80';
                        }
                    ?>
                    <img src="<?= $photoSrc ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out" alt="<?= htmlspecialchars($loc['name']) ?>">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                
                <div class="px-2 flex-grow flex flex-col">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider"><?= htmlspecialchars($loc['category_name']) ?></span>
                    </div>
                    <h3 class="font-display font-bold text-xl text-gray-900 mb-2 line-clamp-1 group-hover:text-brand-500 transition-colors"><?= htmlspecialchars($loc['name']) ?></h3>
                    <p class="text-sm text-gray-500 mb-4 line-clamp-2 flex items-start gap-1">
                        <i class="ph-fill ph-map-pin text-brand-500 mt-0.5"></i>
                        <?= htmlspecialchars($loc['address']) ?>
                    </p>
                    
                    <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-1 bg-yellow-50 px-2 py-1 rounded-md">
                            <i class="ph-fill ph-star text-yellow-400"></i>
                            <span class="text-sm font-bold text-yellow-700"><?= number_format($loc['rating_avg'], 1) ?></span>
                        </div>
                        <a href="/location/<?= $loc['id'] ?>" class="text-sm font-semibold text-brand-500 hover:text-brand-600 flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                            Lihat Detail <i class="ph-bold ph-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>