<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Hero Section -->
<div class="relative py-24 mb-20 overflow-hidden bg-brand-900 rounded-[3rem] shadow-[0_40px_80px_rgba(0,0,0,0.3)]">
    <div class="absolute inset-0 opacity-20" style="background-image: url('https://www.transparenttextures.com/patterns/royal-lineage.png');"></div>
    <div class="relative max-w-5xl mx-auto px-8 text-center">
        <span class="inline-block text-brand-500 font-bold uppercase tracking-[0.4em] text-xs mb-6">Exquisite Gastronomy</span>
        <h1 class="font-display text-5xl lg:text-7xl font-black text-brand-100 mb-8 leading-tight tracking-tight uppercase">Discover The <span class="text-brand-500 italic font-serif lowercase tracking-normal">Royal</span> Palate</h1>
        <p class="text-brand-100/60 font-serif text-xl max-w-2xl mx-auto leading-relaxed italic mb-12">Navigating the most prestigious culinary establishments of the realm, where every flavor tells a story of heritage and luxury.</p>
        
        <form action="/" method="get" class="max-w-2xl mx-auto relative group">
            <input type="text" name="search" value="<?= $search ?? '' ?>" class="w-full bg-white/10 backdrop-blur-md border border-brand-500/30 rounded-full py-6 px-10 text-brand-100 placeholder-brand-100/30 focus:bg-white/20 focus:border-brand-500 outline-none transition-all shadow-2xl" placeholder="Search for magnificent cuisines...">
            <button type="submit" class="absolute right-3 top-3 bottom-3 bg-brand-500 text-brand-900 px-8 rounded-full font-black text-xs uppercase tracking-widest hover:bg-brand-100 transition-all">
                Reveal
            </button>
        </form>
    </div>
</div>

<?php if (isset($is_home) && $is_home): ?>
    <!-- Featured Cuisines -->
    <section class="mb-24">
        <div class="flex items-end justify-between mb-12 px-2">
            <div>
                <h2 class="font-display text-3xl font-bold text-brand-900 uppercase tracking-widest">Imperial <span class="text-brand-500">Cuisines</span></h2>
                <div class="h-1 w-24 bg-brand-500 mt-2"></div>
            </div>
            <a href="/?category=1" class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand-500 hover:text-brand-900 transition-colors border-b border-brand-500">View Collection</a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <?php foreach ($makanan as $loc): ?>
                <div class="group bg-white rounded-sm overflow-hidden shadow-[0_15px_40px_rgba(0,0,0,0.05)] border border-brand-100 hover:shadow-2xl transition-all duration-500">
                    <div class="relative h-80 overflow-hidden">
                        <?php 
                            $photoSrc = 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80';
                            if ($loc['photo']) {
                                $photoSrc = filter_var($loc['photo'], FILTER_VALIDATE_URL) ? $loc['photo'] : base_url('uploads/locations/' . $loc['photo']);
                            }
                        ?>
                        <img src="<?= $photoSrc ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="<?= esc($loc['name']) ?>">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-900/80 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 right-6">
                            <span class="text-[10px] font-bold text-brand-500 uppercase tracking-widest bg-brand-900/50 backdrop-blur-sm px-3 py-1 rounded-full"><?= esc($loc['category_name']) ?></span>
                            <h3 class="font-display text-xl font-bold text-white mt-2 uppercase tracking-wider"><?= esc($loc['name']) ?></h3>
                        </div>
                    </div>
                    <div class="p-8">
                        <p class="text-gray-500 font-serif italic text-sm line-clamp-2 mb-6"><?= esc($loc['description']) ?></p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1 text-aristocrat-gold">
                                <i class="ph-fill ph-star"></i>
                                <span class="font-bold text-sm"><?= number_format($loc['rating_avg'], 1) ?></span>
                            </div>
                            <a href="/location/<?= $loc['id'] ?>" class="text-[10px] font-bold uppercase tracking-widest text-brand-900 hover:text-brand-500 transition-all">Explore <i class="ph ph-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Royal Beverages -->
    <section class="mb-24">
        <div class="flex items-end justify-between mb-12 px-2">
            <div>
                <h2 class="font-display text-3xl font-bold text-brand-900 uppercase tracking-widest">Royal <span class="text-brand-500">Beverages</span></h2>
                <div class="h-1 w-24 bg-brand-500 mt-2"></div>
            </div>
            <a href="/?category=3" class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand-500 hover:text-brand-900 transition-colors border-b border-brand-500">View Collection</a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <?php foreach ($minuman as $loc): ?>
                <div class="group bg-white rounded-sm overflow-hidden shadow-[0_15px_40px_rgba(0,0,0,0.05)] border border-brand-100 hover:shadow-2xl transition-all duration-500">
                    <div class="relative h-80 overflow-hidden">
                        <?php 
                            $photoSrc = 'https://images.unsplash.com/photo-1544145945-f904253d0c7b?auto=format&fit=crop&w=800&q=80';
                            if ($loc['photo']) {
                                $photoSrc = filter_var($loc['photo'], FILTER_VALIDATE_URL) ? $loc['photo'] : base_url('uploads/locations/' . $loc['photo']);
                            }
                        ?>
                        <img src="<?= $photoSrc ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="<?= esc($loc['name']) ?>">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-900/80 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 right-6">
                            <span class="text-[10px] font-bold text-brand-500 uppercase tracking-widest bg-brand-900/50 backdrop-blur-sm px-3 py-1 rounded-full"><?= esc($loc['category_name']) ?></span>
                            <h3 class="font-display text-xl font-bold text-white mt-2 uppercase tracking-wider"><?= esc($loc['name']) ?></h3>
                        </div>
                    </div>
                    <div class="p-8">
                        <p class="text-gray-500 font-serif italic text-sm line-clamp-2 mb-6"><?= esc($loc['description']) ?></p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1 text-aristocrat-gold">
                                <i class="ph-fill ph-star"></i>
                                <span class="font-bold text-sm"><?= number_format($loc['rating_avg'], 1) ?></span>
                            </div>
                            <a href="/location/<?= $loc['id'] ?>" class="text-[10px] font-bold uppercase tracking-widest text-brand-900 hover:text-brand-500 transition-all">Explore <i class="ph ph-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php else: ?>
    <!-- Search Results / Category View -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-20">
        <?php foreach ($locations as $loc): ?>
            <div class="group bg-white rounded-sm overflow-hidden shadow-[0_15px_40px_rgba(0,0,0,0.05)] border border-brand-100 hover:shadow-2xl transition-all duration-500">
                <div class="relative h-80 overflow-hidden">
                    <?php 
                        $photoSrc = 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=800&q=80';
                        if ($loc['photo']) {
                            $photoSrc = filter_var($loc['photo'], FILTER_VALIDATE_URL) ? $loc['photo'] : base_url('uploads/locations/' . $loc['photo']);
                        }
                    ?>
                    <img src="<?= $photoSrc ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="<?= esc($loc['name']) ?>">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-900/80 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <span class="text-[10px] font-bold text-brand-500 uppercase tracking-widest bg-brand-900/50 backdrop-blur-sm px-3 py-1 rounded-full"><?= esc($loc['category_name']) ?></span>
                        <h3 class="font-display text-xl font-bold text-white mt-2 uppercase tracking-wider"><?= esc($loc['name']) ?></h3>
                    </div>
                </div>
                <div class="p-8">
                    <p class="text-gray-500 font-serif italic text-sm line-clamp-2 mb-6"><?= esc($loc['description']) ?></p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1 text-aristocrat-gold">
                            <i class="ph-fill ph-star"></i>
                            <span class="font-bold text-sm"><?= number_format($loc['rating_avg'], 1) ?></span>
                        </div>
                        <a href="/location/<?= $loc['id'] ?>" class="text-[10px] font-bold uppercase tracking-widest text-brand-900 hover:text-brand-500 transition-all">Explore <i class="ph ph-arrow-right ml-1"></i></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="flex justify-center mb-24">
        <?= $pager->links('locations', 'pagination') ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
