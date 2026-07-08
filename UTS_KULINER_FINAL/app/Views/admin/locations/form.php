<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-5xl mx-auto">
    <div class="mb-12 border-b border-brand-500/20 pb-8">
        <h1 class="text-4xl font-display font-bold text-brand-900 tracking-tight uppercase"><?= isset($location) ? 'Refine' : 'Register' ?> <span class="text-brand-500">Cuisine Asset</span></h1>
        <p class="text-gray-500 font-serif italic mt-2">Detailing the finest gastronomic establishments of the realm.</p>
    </div>

    <div class="bg-white shadow-[0_30px_60px_rgba(0,0,0,0.05)] border border-brand-100 p-8 lg:p-12 rounded-sm">
        <form action="/admin/locations/save" method="post" enctype="multipart/form-data" class="space-y-10">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $location['id'] ?? '' ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Establishment Name</label>
                    <input type="text" name="name" value="<?= $location['name'] ?? '' ?>" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-serif text-lg text-brand-900 placeholder-brand-900/20" required placeholder="The Royal Tavern">
                </div>
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Cuisine Category</label>
                    <div class="relative">
                        <select name="category_id" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-serif text-lg text-brand-900 appearance-none" required>
                            <option value="">Select Class...</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= isset($location) && $location['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= esc($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="ph ph-caret-down absolute right-0 top-1/2 -translate-y-1/2 text-brand-500 pointer-events-none"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Opening Hours</label>
                    <input type="text" name="opening_hours" value="<?= $location['opening_hours'] ?? '' ?>" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-serif text-lg text-brand-900 placeholder-brand-900/20" placeholder="Prime: 10:00 - 22:00">
                </div>
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Status of Grace</label>
                    <div class="relative">
                        <select name="status" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-serif text-lg text-brand-900 appearance-none">
                            <option value="approved" <?= isset($location) && $location['status'] == 'approved' ? 'selected' : '' ?>>Imperial Approved</option>
                            <option value="pending" <?= isset($location) && $location['status'] == 'pending' ? 'selected' : '' ?>>Awaiting Audience</option>
                            <option value="rejected" <?= isset($location) && $location['status'] == 'rejected' ? 'selected' : '' ?>>Exiled</option>
                        </select>
                        <i class="ph ph-caret-down absolute right-0 top-1/2 -translate-y-1/2 text-brand-500 pointer-events-none"></i>
                    </div>
                </div>
            </div>

            <div class="space-y-3">
                <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Physical Address</label>
                <textarea name="address" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-serif text-lg text-brand-900 placeholder-brand-900/20" rows="2" required placeholder="The Estate at Avenue Grand..."><?= $location['address'] ?? '' ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Celestial Latitude</label>
                    <input type="text" name="latitude" value="<?= $location['latitude'] ?? '' ?>" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-mono text-sm text-brand-900" placeholder="-6.9826">
                </div>
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Celestial Longitude</label>
                    <input type="text" name="longitude" value="<?= $location['longitude'] ?? '' ?>" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-mono text-sm text-brand-900" placeholder="110.4091">
                </div>
            </div>

            <div class="space-y-3">
                <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Cuisine Monologue</label>
                <textarea name="description" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-serif text-lg text-brand-900 placeholder-brand-900/20" rows="4" placeholder="Describe the soul of this cuisine..."><?= $location['description'] ?? '' ?></textarea>
            </div>

            <div class="space-y-3">
                <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Establishment Portrait</label>
                <div class="flex items-center gap-8 bg-brand-50 p-6 rounded-sm border border-brand-100">
                    <?php if (isset($location) && $location['photo']): ?>
                        <img src="<?= filter_var($location['photo'], FILTER_VALIDATE_URL) ? $location['photo'] : base_url('uploads/locations/' . $location['photo']) ?>" class="w-24 h-24 object-cover rounded-sm border-2 border-brand-500/20 shadow-md">
                    <?php endif; ?>
                    <input type="file" name="photo" class="text-xs text-brand-900 file:mr-6 file:py-3 file:px-8 file:rounded-sm file:border-0 file:text-[10px] file:font-bold file:uppercase file:tracking-widest file:bg-brand-900 file:text-brand-100 hover:file:bg-brand-500 hover:file:text-brand-900 transition-all cursor-pointer">
                </div>
            </div>

            <div class="flex items-center justify-end gap-6 pt-10 border-t border-brand-500/10">
                <a href="/admin/locations" class="text-[10px] font-bold uppercase tracking-widest text-brand-900 hover:text-brand-500 transition-all">Withdraw Request</a>
                <button type="submit" class="bg-brand-900 text-brand-100 px-12 py-5 rounded-sm hover:bg-brand-500 hover:text-brand-900 shadow-2xl transition-all duration-300 font-bold text-xs uppercase tracking-[0.2em]">
                    Seal and Deliver Asset
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
