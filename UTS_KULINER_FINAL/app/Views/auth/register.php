<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-[2.5rem] shadow-xl border border-gray-100 p-8 sm:p-12 relative overflow-hidden">
            <!-- Decorative Elements -->
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-orange-400 rounded-full blur-3xl opacity-10"></div>
            <div class="absolute -bottom-24 -right-24 w-48 h-48 bg-brand-500 rounded-full blur-3xl opacity-10"></div>

            <div class="relative text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-orange-50 text-orange-500 mb-6 shadow-inner">
                    <i class="ph-fill ph-user-plus text-4xl"></i>
                </div>
                <h2 class="font-display text-3xl font-bold text-gray-900 mb-2">Buat Akun</h2>
                <p class="text-gray-500 text-sm">Mulai petualangan rasamu bersama komunitas RasaLokal.</p>
            </div>

            <form action="/register" method="post" class="relative">
                <?= csrf_field() ?>
                
                <div class="space-y-5 mb-8">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 ml-1">Pilih Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <i class="ph-bold ph-at"></i>
                            </div>
                            <input type="text" name="username" class="w-full bg-gray-50 border border-gray-200 rounded-2xl pl-11 pr-4 py-3.5 focus:ring-2 focus:ring-orange-500 focus:border-transparent outline-none transition-all text-sm font-medium text-gray-900 placeholder-gray-400" required placeholder="username_kamu">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 ml-1">Buat Password</label>
                        <div class="relative" x-data="{ show: false }">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400">
                                <i class="ph-bold ph-lock-key"></i>
                            </div>
                            <input :type="show ? 'text' : 'password'" name="password" class="w-full bg-gray-50 border border-gray-200 rounded-2xl pl-11 pr-12 py-3.5 focus:ring-2 focus:ring-orange-500 focus:border-transparent outline-none transition-all text-sm font-medium text-gray-900 placeholder-gray-400" required placeholder="Minimal 6 karakter">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-orange-500 focus:outline-none">
                                <i class="ph-bold" :class="show ? 'ph-eye-slash' : 'ph-eye'"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-brand-500 text-white font-bold py-4 rounded-full shadow-lg shadow-brand-500/30 hover:bg-brand-600 transition-all transform hover:-translate-y-1 flex justify-center items-center gap-2 mb-6">
                    Daftar Sekarang <i class="ph-bold ph-check-circle"></i>
                </button>

                <p class="text-center text-sm text-gray-500">
                    Sudah punya akun? <a href="/login" class="font-bold text-brand-500 hover:text-brand-600 transition-colors">Masuk di sini</a>
                </p>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>