<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto pt-8">
    <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 p-8 sm:p-12">
        <div class="flex items-center gap-4 mb-8 pb-8 border-b border-gray-100">
            <div class="w-14 h-14 bg-brand-50 text-brand-500 rounded-2xl flex items-center justify-center">
                <i class="ph-fill ph-pencil-simple text-2xl"></i>
            </div>
            <div>
                <h1 class="font-display text-3xl font-bold text-gray-900 mb-1">Edit Ulasan</h1>
                <p class="text-gray-500 text-sm">Kamu punya waktu 24 jam untuk mengubah ulasan ini.</p>
            </div>
        </div>
        
        <form action="/review/update/<?= $review['id'] ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="mb-8">
                <label class="block text-sm font-bold text-gray-700 mb-4 text-center">Rating Rasa & Pelayanan</label>
                <div class="flex justify-center gap-3 text-5xl text-gray-300" id="starRating">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <i class="ph-fill ph-star cursor-pointer transition-colors <?= $i <= $review['rating'] ? 'text-yellow-400' : '' ?>" data-value="<?= $i ?>"></i>
                    <?php endfor; ?>
                </div>
                <input type="hidden" name="rating" id="rating_val" value="<?= $review['rating'] ?>" required>
            </div>

            <div class="mb-10">
                <label class="block text-sm font-bold text-gray-700 mb-3">Komentar & Pengalaman</label>
                <textarea name="comment" rows="5" class="w-full bg-gray-50 border border-gray-200 rounded-2xl p-5 focus:ring-2 focus:ring-brand-500 focus:border-transparent outline-none transition-all resize-none text-gray-700" required placeholder="Tuliskan pengalamanmu di sini..."><?= htmlspecialchars($review['comment']) ?></textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row justify-end items-center gap-4 pt-6 border-t border-gray-100">
                <a href="/location/<?= $review['location_id'] ?>" class="w-full sm:w-auto px-8 py-4 rounded-full font-bold text-gray-500 hover:bg-gray-100 transition-colors text-center">Batal</a>
                <button type="submit" class="w-full sm:w-auto px-10 py-4 rounded-full font-bold text-white bg-brand-500 hover:bg-brand-600 shadow-lg shadow-brand-500/30 transition-all transform hover:-translate-y-1 flex justify-center items-center gap-2">
                    Simpan Perubahan <i class="ph-bold ph-check"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const stars = document.querySelectorAll('#starRating i');
    const ratingInput = document.getElementById('rating_val');
    let currentRating = parseInt(ratingInput.value);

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
<?= $this->endSection() ?>