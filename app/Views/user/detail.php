<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">
        <!-- Main Image Card -->
        <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-lg border border-gray-100">
            <div class="relative h-[450px]">
                <?php 
                    $photoSrc = 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80';
                    if ($location['photo']) {
                        if (filter_var($location['photo'], FILTER_VALIDATE_URL)) {
                            $photoSrc = $location['photo'];
                        } else {
                            $photoSrc = base_url('uploads/locations/' . $location['photo']);
                        }
                    } else {
                        if (stripos($location['category_name'], 'minum') !== false) {
                            $photoSrc = 'https://images.unsplash.com/photo-1544145945-f904253d0c7b?auto=format&fit=crop&w=800&q=80';
                        } elseif (stripos($location['category_name'], 'kafe') !== false || stripos($location['category_name'], 'nongkrong') !== false) {
                            $photoSrc = 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=800&q=80';
                        } elseif (stripos($location['category_name'], 'snack') !== false || stripos($location['category_name'], 'jajan') !== false) {
                            $photoSrc = 'https://images.unsplash.com/photo-1621464540242-cc7a8844b2fa?auto=format&fit=crop&w=800&q=80';
                        }
                    }
                ?>
                <img src="<?= $photoSrc ?>" class="w-full h-full object-cover" alt="<?= htmlspecialchars($location['name']) ?>">
                <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
                
                <div class="absolute bottom-0 left-0 right-0 p-8 lg:p-10 flex justify-between items-end">
                    <div>
                        <span class="inline-block bg-brand-500 text-white text-xs font-bold px-3 py-1.5 rounded-full uppercase tracking-wider mb-4 shadow-sm"><?= htmlspecialchars($location['category_name']) ?></span>
                        <h1 class="font-display text-4xl lg:text-5xl font-bold text-white mb-2 leading-tight"><?= htmlspecialchars($location['name']) ?></h1>
                    </div>
                    <?php if (session()->get('isLoggedIn')): ?>
                        <a href="/location/<?= $location['id'] ?>/favorite" class="w-14 h-14 bg-white/10 backdrop-blur-md rounded-full flex items-center justify-center border border-white/20 text-brand-500 hover:bg-white hover:scale-110 transition-all duration-300 shadow-xl">
                            <i class="ph<?= $isFavorite ? '-fill' : '' ?> ph-heart text-2xl"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="p-8 lg:p-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                    <div>
                        <div class="flex items-center gap-3 mb-6">
                            <div class="flex text-yellow-400 text-2xl">
                                <?php 
                                    $rating = round($location['rating_avg'] * 2) / 2;
                                    for($i=1; $i<=5; $i++) {
                                        if($i <= $rating) echo '<i class="ph-fill ph-star"></i>';
                                        else if ($i - 0.5 <= $rating) echo '<i class="ph-fill ph-star-half"></i>';
                                        else echo '<i class="ph ph-star"></i>';
                                    }
                                ?>
                            </div>
                            <span class="text-3xl font-bold text-gray-900"><?= number_format($location['rating_avg'], 1) ?></span>
                            <span class="text-gray-500 font-medium">(<?= count($reviews) ?> Ulasan)</span>
                        </div>
                        <p class="text-gray-600 text-lg leading-relaxed"><?= nl2br(htmlspecialchars($location['description'])) ?></p>
                    </div>
                    
                    <div>
                        <div class="bg-gray-50 rounded-3xl p-6 border border-gray-100">
                            <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                                <i class="ph-fill ph-map-pin text-brand-500 text-xl"></i> Lokasi Presisi
                            </h3>
                            <p class="text-sm text-gray-600 mb-6 font-serif italic"><?= htmlspecialchars($location['address']) ?></p>
                            
                            <?php if ($location['opening_hours']): ?>
                                <div class="flex items-center gap-3 mb-8 p-4 bg-brand-900/5 border border-brand-500/20 rounded-sm">
                                    <div class="w-10 h-10 bg-brand-900 flex items-center justify-center text-brand-500 rounded-full shadow-lg">
                                        <i class="ph-fill ph-clock-afternoon text-xl"></i>
                                    </div>
                                    <div>
                                        <div class="text-[10px] uppercase tracking-widest font-bold text-brand-500">Service Hours</div>
                                        <div class="text-sm font-bold text-brand-900 uppercase tracking-tighter"><?= htmlspecialchars($location['opening_hours']) ?></div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div id="map" class="h-56 rounded-sm shadow-inner mb-6 z-0 grayscale-[0.5] contrast-[1.1] border border-brand-100"></div>
                            
                            <div class="space-y-4">
                                <div class="bg-brand-900 text-brand-100 px-4 py-3 rounded-sm text-[10px] font-bold tracking-[0.2em] flex items-center gap-3 border border-brand-500/30 shadow-lg">
                                    <i class="ph-fill ph-seal-check text-brand-500 text-lg"></i>
                                    OFFICIALLY VERIFIED ESTABLISHMENT
                                </div>
                                
                                <button onclick="alert('Thank you. Our royal stewards will re-verify this asset\'s information.')" class="w-full text-center py-2 text-[9px] font-bold uppercase tracking-widest text-brand-900/40 hover:text-brand-500 transition-colors italic">
                                    Report Inaccurate Information
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-100 pt-10">
                    <div class="flex justify-between items-center mb-8">
                        <h2 class="font-display text-3xl font-bold text-gray-900">Ulasan Pengguna</h2>
                    </div>

                    <?php if (empty($reviews)): ?>
                        <div class="text-center py-16 bg-gray-50 rounded-3xl border border-gray-100 border-dashed">
                            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm text-gray-300">
                                <i class="ph ph-chats text-4xl"></i>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Ulasan</h3>
                            <p class="text-gray-500">Jadilah yang pertama memberikan review untuk tempat ini!</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-6">
                            <?php foreach ($reviews as $rev): ?>
                                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-brand-400 to-orange-400 text-white font-bold text-lg flex items-center justify-center shadow-md">
                                                <?= strtoupper(substr($rev['username'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-900"><?= htmlspecialchars($rev['username']) ?></h4>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs text-gray-500"><?= date('d M Y', strtotime($rev['created_at'])) ?></span>
                                                    <?php 
                                                        $createdAt = new \DateTime($rev['created_at']);
                                                        $now = new \DateTime();
                                                        $diff = $now->diff($createdAt);
                                                        $hours = $diff->h + ($diff->days * 24);
                                                        if (session()->get('id') == $rev['user_id'] && $hours < 24):
                                                    ?>
                                                        <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                                        <a href="/review/edit/<?= $rev['id'] ?>" class="text-xs font-semibold text-brand-500 hover:text-brand-600">Edit Ulasan</a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex text-yellow-400 text-sm">
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <i class="ph<?= $i <= $rev['rating'] ? '-fill' : '' ?> ph-star"></i>
                                            <?php endfor; ?>
                                        </div>
                                        <?php if (session()->get('role') === 'admin'): ?>
                                            <a href="/admin/reviews/delete/<?= $rev['id'] ?>" onclick="return confirm('Moderator Majesty, shall this comment be removed?')" class="ml-4 text-red-500 hover:text-red-700 transition-colors" title="Delete Review">
                                                <i class="ph ph-trash text-xl"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-gray-700 leading-relaxed"><?= nl2br(htmlspecialchars($rev['comment'])) ?></p>
                                    <?php if ($rev['photo']): ?>
                                        <img src="/uploads/reviews/<?= htmlspecialchars($rev['photo']) ?>" class="mt-4 rounded-xl max-h-48 object-cover cursor-pointer hover:opacity-90 transition-opacity" onclick="window.open(this.src)" alt="Foto ulasan">
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Review Form -->
    <div class="lg:col-span-1">
        <div class="sticky top-28 bg-white rounded-[2.5rem] p-8 shadow-lg border border-gray-100">
            <div class="w-12 h-12 bg-brand-50 rounded-2xl flex items-center justify-center text-brand-500 text-2xl mb-6">
                <i class="ph-fill ph-star"></i>
            </div>
            <h3 class="font-display text-2xl font-bold text-gray-900 mb-6">Beri Penilaian</h3>
            
            <?php if (session()->get('isLoggedIn')): ?>
                <!-- Booking Section -->
                <div class="mb-10 p-6 bg-brand-900 rounded-3xl border border-brand-500/30 shadow-2xl overflow-hidden relative group">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-brand-500/10 rounded-full blur-2xl group-hover:bg-brand-500/20 transition-all"></div>
                    <h4 class="text-brand-100 font-display text-xl font-bold mb-4 flex items-center gap-2 uppercase tracking-widest">
                        <i class="ph-fill ph-calendar-check text-brand-500"></i> Reservasi Royal
                    </h4>
                    <p class="text-brand-500 text-[10px] uppercase font-bold tracking-[0.2em] mb-6">Pesan Tempat Sekarang & Dapatkan Prioritas</p>
                    
                    <form action="/location/<?= $location['id'] ?>/book" method="post" class="space-y-4">
                        <?= csrf_field() ?>
                        <div>
                            <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-widest mb-1.5 ml-1">Tanggal & Waktu</label>
                            <input type="datetime-local" name="booking_date" required class="w-full bg-brand-50/5 border border-brand-500/20 rounded-xl px-4 py-3 text-sm text-brand-100 outline-none focus:border-brand-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-brand-500 uppercase tracking-widest mb-1.5 ml-1">Jumlah Tamu</label>
                            <input type="number" name="total_guests" min="1" max="20" value="1" required class="w-full bg-brand-50/5 border border-brand-500/20 rounded-xl px-4 py-3 text-sm text-brand-100 outline-none focus:border-brand-500 transition-colors">
                        </div>
                        <button type="submit" class="w-full bg-brand-500 text-brand-900 font-bold py-4 rounded-xl shadow-lg hover:bg-brand-100 transition-all uppercase tracking-widest text-xs">
                            Pesan Sekarang
                        </button>
                    </form>
                </div>

                <div class="h-[1px] bg-gray-100 mb-8"></div>

                <form action="/location/<?= $location['id'] ?>/review" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3 text-center">Berapa bintang untuk rasa di sini?</label>
                        <div class="flex justify-center gap-2 text-4xl text-gray-300 rating-input" id="starRating">
                            <i class="ph-fill ph-star cursor-pointer transition-colors" data-value="1"></i>
                            <i class="ph-fill ph-star cursor-pointer transition-colors" data-value="2"></i>
                            <i class="ph-fill ph-star cursor-pointer transition-colors" data-value="3"></i>
                            <i class="ph-fill ph-star cursor-pointer transition-colors" data-value="4"></i>
                            <i class="ph-fill ph-star cursor-pointer transition-colors" data-value="5"></i>
                        </div>
                        <input type="hidden" name="rating" id="rating_val" required>
                    </div>
                    
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ceritakan Pengalamanmu</label>
                        <textarea name="comment" rows="4" class="w-full bg-gray-50 border border-gray-200 rounded-2xl p-4 text-sm focus:ring-2 focus:ring-brand-500 focus:border-transparent outline-none transition-all resize-none" required placeholder="Apakah bumbunya pas? Harganya worth it?"></textarea>
                    </div>
                    
                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Punya Foto? (Opsional)</label>
                        <div class="relative">
                            <input type="file" name="photo" class="block w-full text-sm text-gray-500 file:mr-4 file:py-3 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-600 hover:file:bg-brand-100 bg-gray-50 border border-gray-200 rounded-2xl cursor-pointer">
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-brand-500 text-white font-bold py-4 rounded-full shadow-lg shadow-brand-500/30 hover:bg-brand-600 transition-colors">
                        Kirim Review Jujur
                    </button>
                </form>
            <?php else: ?>
                <div class="text-center py-8">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 text-gray-400 mb-4">
                        <i class="ph ph-lock-key text-3xl"></i>
                    </div>
                    <p class="text-gray-500 text-sm mb-6">Silakan masuk atau daftar terlebih dahulu untuk memberikan ulasan di sini.</p>
                    <a href="/login" class="block w-full bg-gray-900 text-white font-bold py-3.5 rounded-full hover:bg-gray-800 transition-colors">
                        Masuk / Daftar
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Map Implementation
    const lat = <?= $location['latitude'] ?: '-6.9826' ?>;
    const lng = <?= $location['longitude'] ?: '110.4091' ?>;
    
    var map = L.map('map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    var customIcon = L.divIcon({
        className: 'custom-div-icon',
        html: "<div style='background-color:#f43f5e; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 6px rgba(0,0,0,0.3);'></div>",
        iconSize: [24, 24],
        iconAnchor: [12, 12]
    });

    L.marker([lat, lng], {icon: customIcon}).addTo(map)
        .bindPopup('<b class="font-sans font-bold"><?= addslashes($location['name']) ?></b>');

    // Star Rating Implementation
    const stars = document.querySelectorAll('#starRating i');
    const ratingInput = document.getElementById('rating_val');
    let currentRating = 0;

    function updateStars(val) {
        stars.forEach(s => {
            if(s.getAttribute('data-value') <= val) {
                s.classList.add('text-yellow-400');
                s.classList.remove('text-gray-300');
            } else {
                s.classList.remove('text-yellow-400');
                s.classList.add('text-gray-300');
            }
        });
    }

    stars.forEach(star => {
        star.addEventListener('click', function() {
            currentRating = this.getAttribute('data-value');
            ratingInput.value = currentRating;
            updateStars(currentRating);
        });

        star.addEventListener('mouseover', function() {
            updateStars(this.getAttribute('data-value'));
        });

        star.addEventListener('mouseout', function() {
            updateStars(currentRating);
        });
    });
</script>

<style>
    .leaflet-container { z-index: 10 !important; }
</style>
<?= $this->endSection() ?>