<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto">
    <div class="text-center mb-12">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-brand-100 text-brand-500 mb-4">
            <i class="ph-fill ph-map-pin-line text-3xl"></i>
        </div>
        <h1 class="font-display text-4xl font-bold text-gray-900 mb-4">Tambah Spot Baru</h1>
        <p class="text-gray-500 text-lg max-w-2xl mx-auto">Tahu tempat makan tersembunyi yang rasanya juara? Bagikan ke komunitas RasaLokal agar tidak ada lagi yang salah pilih tempat makan.</p>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 p-8 lg:p-12">
        <form action="/submit" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-10">
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Establishment Name</label>
                    <input type="text" name="name" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-serif text-lg text-brand-900 placeholder-brand-900/20" required placeholder="The Royal Tavern">
                </div>
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Opening Hours</label>
                    <input type="text" name="opening_hours" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-serif text-lg text-brand-900 placeholder-brand-900/20" placeholder="e.g. 08:00 - 22:00">
                </div>
            </div>

            <div class="mb-10 space-y-3">
                <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Category</label>
                <div class="relative">
                    <select name="category_id" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-serif text-lg text-brand-900 appearance-none" required>
                        <option value="">Select Class...</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <i class="ph ph-caret-down absolute right-0 top-1/2 -translate-y-1/2 text-brand-500 pointer-events-none"></i>
                </div>
            </div>

            <div class="mb-10 space-y-3">
                <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Physical Address</label>
                <div class="flex flex-col sm:flex-row gap-4">
                    <textarea name="address" id="address" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-serif text-lg text-brand-900 placeholder-brand-900/20 resize-none" rows="2" required placeholder="The Estate at Avenue Grand..."></textarea>
                    <button type="button" id="btn-geocode" class="sm:w-48 bg-brand-900 hover:bg-brand-500 text-brand-100 hover:text-brand-900 transition-all px-6 py-4 font-bold text-[10px] uppercase tracking-widest shadow-xl flex items-center justify-center gap-2 whitespace-nowrap">
                        <i class="ph-bold ph-crosshair"></i> Locate Map
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-10 bg-brand-900/5 p-8 rounded-sm border border-brand-100">
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Celestial Latitude</label>
                    <input type="text" name="latitude" id="latitude" class="w-full bg-transparent border-b border-brand-500/20 px-0 py-2 outline-none text-brand-900 font-mono text-sm" readonly required placeholder="-6.200000">
                </div>
                <div class="space-y-3">
                    <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Celestial Longitude</label>
                    <input type="text" name="longitude" id="longitude" class="w-full bg-transparent border-b border-brand-500/20 px-0 py-2 outline-none text-brand-900 font-mono text-sm" readonly required placeholder="106.816666">
                </div>
            </div>

            <div class="mb-10 space-y-3">
                <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Cuisine Monologue</label>
                <textarea name="description" class="w-full bg-brand-50 border-b-2 border-brand-100 focus:border-brand-500 px-0 py-4 outline-none transition-all font-serif text-lg text-brand-900 placeholder-brand-900/20 resize-none" rows="3" placeholder="Describe the soul of this cuisine..."></textarea>
            </div>

            <div class="mb-12 space-y-3">
                <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-[0.2em]">Visual Evidence (Max 3)</label>
                <div class="border-2 border-dashed border-brand-100 rounded-sm p-10 text-center hover:bg-brand-900/5 transition-colors relative group">
                    <input type="file" name="photos[]" multiple accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" id="fileUpload">
                    <div class="text-brand-500 mb-4 group-hover:scale-110 transition-transform"><i class="ph ph-upload-simple text-5xl"></i></div>
                    <p class="text-xs text-brand-900 font-bold uppercase tracking-widest">Commission Portrait</p>
                    <p class="text-[10px] text-gray-500 mt-2 italic font-serif">PNG, JPG, WEBP. Maximum of 3 pieces of art.</p>
                </div>
                <div id="fileCount" class="text-[10px] font-bold uppercase tracking-widest text-brand-500 mt-3 hidden"></div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end items-center gap-8 pt-10 border-t border-brand-500/10">
                <a href="/" class="text-[10px] font-bold uppercase tracking-widest text-brand-900 hover:text-brand-500 transition-all">Withdraw Offering</a>
                <button type="submit" class="w-full sm:w-auto px-12 py-5 bg-brand-900 text-brand-100 hover:bg-brand-500 hover:text-brand-900 shadow-2xl transition-all duration-300 font-bold text-xs uppercase tracking-[0.2em]">
                    Present to the Crown <i class="ph-bold ph-paper-plane-tilt ml-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('fileUpload').addEventListener('change', function(e) {
    const count = e.target.files.length;
    const label = document.getElementById('fileCount');
    if (count > 0) {
        label.textContent = `${count} file terpilih`;
        label.classList.remove('hidden');
        if(count > 3) {
            alert('Maksimal 3 foto ya!');
            this.value = '';
            label.classList.add('hidden');
        }
    } else {
        label.classList.add('hidden');
    }
});

document.getElementById('btn-geocode').addEventListener('click', function() {
    const address = document.getElementById('address').value;
    if (!address) {
        alert('Silakan isi alamat terlebih dahulu di kolom alamat.');
        return;
    }

    const btn = this;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="ph-bold ph-spinner animate-spin"></i> Mencari...';
    btn.disabled = true;

    fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(address)}&format=json&limit=1`)
        .then(response => response.json())
        .then(data => {
            if (data && data.length > 0) {
                document.getElementById('latitude').value = data[0].lat;
                document.getElementById('longitude').value = data[0].lon;
                
                // Add success visual feedback
                const inputs = [document.getElementById('latitude'), document.getElementById('longitude')];
                inputs.forEach(input => {
                    input.classList.add('ring-2', 'ring-green-400', 'bg-green-50');
                    setTimeout(() => input.classList.remove('ring-2', 'ring-green-400', 'bg-green-50'), 1500);
                });
            } else {
                alert('Peta tidak menemukan alamat tersebut. Coba gunakan nama kota atau jalan yang lebih umum.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal terhubung ke layanan peta.');
        })
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
});
</script>
<?= $this->endSection() ?>