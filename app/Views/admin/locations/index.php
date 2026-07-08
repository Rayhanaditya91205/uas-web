<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-brand-500/20 pb-8">
    <div>
        <h1 class="text-4xl font-display font-bold text-brand-900 tracking-tight uppercase">Cuisine <span class="text-brand-500">Inventory</span></h1>
        <p class="text-gray-500 font-serif italic mt-2">Managing the finest culinary assets of the realm.</p>
    </div>
    <a href="/admin/locations/add" class="bg-brand-900 text-brand-100 px-8 py-4 rounded-sm hover:bg-brand-500 hover:text-brand-900 transition-all duration-300 font-bold text-xs uppercase tracking-widest shadow-xl flex items-center gap-2">
        <i class="ph-bold ph-plus"></i> Add New Cuisine
    </a>
</div>

<div class="bg-white shadow-[0_20px_50px_rgba(0,0,0,0.05)] border border-brand-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-brand-900 text-brand-100">
                    <th class="px-8 py-5 text-[10px] font-bold uppercase tracking-[0.2em]">The Cuisine</th>
                    <th class="px-8 py-5 text-[10px] font-bold uppercase tracking-[0.2em]">Category</th>
                    <th class="px-8 py-5 text-[10px] font-bold uppercase tracking-[0.2em]">Operational</th>
                    <th class="px-8 py-5 text-[10px] font-bold uppercase tracking-[0.2em]">Rating</th>
                    <th class="px-8 py-5 text-[10px] font-bold uppercase tracking-[0.2em] text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-brand-100">
                <?php foreach ($locations as $loc): ?>
                <tr class="hover:bg-brand-50 transition-colors">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <?php 
                                $photoSrc = 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=100&q=80';
                                if ($loc['photo']) {
                                    $photoSrc = filter_var($loc['photo'], FILTER_VALIDATE_URL) ? $loc['photo'] : base_url('uploads/locations/' . $loc['photo']);
                                }
                            ?>
                            <img src="<?= $photoSrc ?>" class="w-16 h-16 object-cover rounded-sm border border-brand-500/20" alt="">
                            <div>
                                <div class="font-bold text-brand-900 uppercase tracking-wider text-sm"><?= esc($loc['name']) ?></div>
                                <div class="text-xs text-gray-500 font-serif italic truncate max-w-xs"><?= esc($loc['address']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-brand-600 bg-brand-100 px-3 py-1 rounded-full border border-brand-500/20">
                            <?= esc($loc['category_name']) ?>
                        </span>
                    </td>
                    <td class="px-8 py-6">
                        <div class="text-xs text-brand-900 font-bold"><?= esc($loc['opening_hours'] ?: 'Not Specified') ?></div>
                    </td>
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-1 text-aristocrat-gold">
                            <i class="ph-fill ph-star"></i>
                            <span class="font-bold text-sm"><?= number_format($loc['rating_avg'], 1) ?></span>
                        </div>
                    </td>
                    <td class="px-8 py-6 text-right">
                        <div class="flex justify-end gap-3">
                            <a href="/admin/locations/edit/<?= $loc['id'] ?>" class="w-10 h-10 flex items-center justify-center bg-brand-100 text-brand-600 hover:bg-brand-500 hover:text-brand-900 transition-all rounded-sm shadow-sm" title="Edit">
                                <i class="ph-bold ph-pencil-line"></i>
                            </a>
                            <a href="/admin/locations/delete/<?= $loc['id'] ?>" onclick="return confirm('Are you certain you wish to remove this asset from the royal collection?')" class="w-10 h-10 flex items-center justify-center bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all rounded-sm shadow-sm" title="Delete">
                                <i class="ph-bold ph-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
