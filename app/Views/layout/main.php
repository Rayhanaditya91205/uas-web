<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Kuliner Nusantara | Tempat Makan Terbaik' ?></title>
    <!-- Luxury Theme CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#fdfbf7', // Ivory
                            100: '#f3e8d2', // Champagne
                            500: '#c5a059', // Gold
                            600: '#a68342', // Rich Gold
                            900: '#1a2e1a', // Deep Emerald
                        },
                        aristocrat: {
                            dark: '#0f1c0f', // Near Black Green
                            gold: '#d4af37',
                            cream: '#f9f6f0'
                        }
                    },
                    fontFamily: {
                        sans: ['Cormorant Garamond', 'serif'],
                        display: ['Cinzel', 'serif'],
                    }
                }
            }
        }
    </script>
    <!-- Premium Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700;900&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <!-- Alpine.js for interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-brand-50 text-brand-900 font-sans antialiased selection:bg-brand-500 selection:text-white" x-data="{ mobileMenuOpen: false, scrolled: false }" @scroll.window="scrolled = (window.pageYOffset > 20)">
    
    <!-- Navigation -->
    <nav :class="scrolled ? 'bg-brand-900/95 backdrop-blur-md shadow-2xl py-3 border-b border-brand-500/20' : 'bg-brand-900 py-5'" class="fixed w-full top-0 z-50 transition-all duration-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-brand-500 to-brand-600 flex items-center justify-center text-brand-900 shadow-[0_0_20px_rgba(197,160,89,0.3)] group-hover:rotate-12 transition-all duration-500">
                        <i class="ph-fill ph-crown text-2xl"></i>
                    </div>
                    <span class="font-display font-bold text-2xl tracking-[0.1em] text-brand-100 uppercase">Grand<span class="text-brand-500 ml-1">Kuliner</span></span>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-10">
                    <a href="/" class="text-xs uppercase tracking-[0.2em] font-bold text-brand-100/70 hover:text-brand-500 transition-colors">Royal Home</a>
                    <a href="/checkout" class="text-xs uppercase tracking-[0.2em] font-bold text-brand-500 hover:text-brand-100 transition-colors flex items-center gap-1">
                        <i class="ph-fill ph-crown text-sm"></i> Upgrade
                    </a>
                    <a href="/external/weather" class="text-xs uppercase tracking-[0.2em] font-bold text-brand-100/70 hover:text-brand-500 transition-colors">Weather</a>
                    <a href="/?category=1" class="text-xs uppercase tracking-[0.2em] font-bold text-brand-100/70 hover:text-brand-500 transition-colors">Cuisine</a>
                    <a href="/?category=3" class="text-xs uppercase tracking-[0.2em] font-bold text-brand-100/70 hover:text-brand-500 transition-colors">Beverages</a>
                    
                    <?php if (session()->get('isLoggedIn')): ?>
                        <div class="h-4 w-[1px] bg-brand-500/30"></div>
                        <div class="relative" x-data="{ userMenu: false }">
                            <button @click="userMenu = !userMenu" @click.away="userMenu = false" class="flex items-center gap-3 py-2 text-xs uppercase tracking-[0.15em] font-bold text-brand-500 hover:text-brand-100 transition-all">
                                <span class="border-b border-brand-500 pb-0.5"><?= session()->get('username') ?></span>
                                <i class="ph ph-caret-down text-[10px]"></i>
                            </button>
                            <div x-show="userMenu" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="absolute right-0 mt-4 w-56 bg-brand-900 border border-brand-500/30 shadow-[0_10px_40px_rgba(0,0,0,0.5)] rounded-sm py-3 z-[60]">
                                <?php if (session()->get('role') === 'admin'): ?>
                                    <a href="/admin/users" class="block px-6 py-3 text-[10px] uppercase tracking-widest text-brand-100 hover:bg-brand-500 hover:text-brand-900 transition-colors font-bold border-b border-brand-500/10">
                                        <i class="ph ph-shield-check mr-2"></i> Majesty Portal
                                    </a>
                                    <a href="/admin/locations" class="block px-6 py-3 text-[10px] uppercase tracking-widest text-brand-100 hover:bg-brand-500 hover:text-brand-900 transition-colors font-bold border-b border-brand-500/10">
                                        <i class="ph ph-layout mr-2"></i> Manage Assets
                                    </a>
                                <?php endif; ?>
                                <a href="/favorites" class="block px-6 py-3 text-[10px] uppercase tracking-widest text-brand-100 hover:bg-brand-500 hover:text-brand-900 transition-colors font-bold border-b border-brand-500/10">The Favorites</a>
                                <a href="/bookings" class="block px-6 py-3 text-[10px] uppercase tracking-widest text-brand-100 hover:bg-brand-500 hover:text-brand-900 transition-colors font-bold border-b border-brand-500/10">My Bookings</a>
                                <a href="/payments" class="block px-6 py-3 text-[10px] uppercase tracking-widest text-brand-100 hover:bg-brand-500 hover:text-brand-900 transition-colors font-bold">Transactions</a>
                                <hr class="my-2 border-brand-500/10">
                                <a href="/logout" class="block px-6 py-3 text-[10px] uppercase tracking-widest text-red-400 hover:bg-red-500 hover:text-white transition-colors font-bold">Depart System</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="/login" class="text-xs uppercase tracking-[0.2em] font-bold text-brand-100/70 hover:text-brand-500 transition-colors">Enter</a>
                        <a href="/register" class="text-xs uppercase tracking-[0.2em] font-bold bg-brand-500 text-brand-900 px-8 py-3 rounded-sm hover:bg-brand-100 transition-all shadow-[0_5px_15px_rgba(197,160,89,0.2)]">Join Circle</a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-gray-600 hover:text-brand-500 p-2">
                    <i class="ph ph-list text-3xl" x-show="!mobileMenuOpen"></i>
                    <i class="ph ph-x text-3xl" x-show="mobileMenuOpen" x-cloak></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Panel -->
        <div x-show="mobileMenuOpen" x-transition x-cloak class="md:hidden absolute top-full left-0 w-full bg-white shadow-xl border-t border-gray-100">
            <div class="px-4 pt-2 pb-6 space-y-1">
                <a href="/" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:bg-brand-50 hover:text-brand-600">Beranda</a>
                <a href="/external/weather" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:bg-brand-50 hover:text-brand-600">Cuaca</a>
                <a href="/?category=1" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:bg-brand-50 hover:text-brand-600">Makanan</a>
                <a href="/?category=3" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:bg-brand-50 hover:text-brand-600">Minuman</a>
                
                <?php if (session()->get('isLoggedIn')): ?>
                    <?php if (session()->get('role') === 'admin'): ?>
                        <a href="/admin/users" class="block px-3 py-3 rounded-lg text-base font-semibold text-indigo-600 bg-indigo-50 mb-1">
                            <i class="ph ph-shield-check mr-1"></i> Kelola User
                        </a>
                    <?php endif; ?>
                    <a href="/favorites" class="block px-3 py-3 rounded-lg text-base font-medium text-gray-700 hover:bg-brand-50 hover:text-brand-600">Favorit</a>
                    <a href="/submit" class="block px-3 py-3 rounded-lg text-base font-medium text-brand-600 bg-brand-50">Tambah Lokasi</a>
                    <div class="border-t border-gray-100 mt-2 pt-2">
                        <div class="px-3 py-3 flex items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=<?= urlencode(session()->get('username')) ?>&background=f43f5e&color=fff" class="w-10 h-10 rounded-full" alt="User">
                            <span class="font-medium text-gray-900"><?= session()->get('username') ?></span>
                        </div>
                        <a href="/logout" class="block px-3 py-3 rounded-lg text-base font-medium text-red-600 hover:bg-red-50">Keluar</a>
                    </div>
                <?php else: ?>
                    <div class="border-t border-gray-100 mt-2 pt-4 flex gap-3 px-3">
                        <a href="/login" class="flex-1 text-center py-2.5 border border-gray-300 rounded-lg text-gray-700 font-medium">Masuk</a>
                        <a href="/register" class="flex-1 text-center py-2.5 bg-brand-500 text-white rounded-lg font-medium">Daftar</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen pt-24 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div x-data="{ show: true }" x-show="show" x-transition.opacity class="bg-green-50 border-l-4 border-green-500 p-4 mb-8 rounded-r-lg flex justify-between items-start">
                    <div class="flex gap-3">
                        <i class="ph ph-check-circle text-green-500 text-xl mt-0.5"></i>
                        <p class="text-green-800 text-sm font-medium"><?= session()->getFlashdata('success') ?></p>
                    </div>
                    <button @click="show = false" class="text-green-500 hover:text-green-700"><i class="ph ph-x"></i></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div x-data="{ show: true }" x-show="show" x-transition.opacity class="bg-red-50 border-l-4 border-red-500 p-4 mb-8 rounded-r-lg flex justify-between items-start">
                    <div class="flex gap-3">
                        <i class="ph ph-warning-circle text-red-500 text-xl mt-0.5"></i>
                        <p class="text-red-800 text-sm font-medium"><?= session()->getFlashdata('error') ?></p>
                    </div>
                    <button @click="show = false" class="text-red-500 hover:text-red-700"><i class="ph ph-x"></i></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 pt-16 pb-8 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
                <div>
                    <a href="/" class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-full bg-brand-500 flex items-center justify-center text-white">
                            <i class="ph ph-bowl-food text-lg"></i>
                        </div>
                        <span class="font-display font-bold text-xl text-white">Rasa<span class="text-brand-500">Lokal</span></span>
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6">Membantu Anda menemukan surga tersembunyi kuliner Nusantara. Review jujur, rekomendasi terbaik.</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-brand-500 hover:text-white transition-colors"><i class="ph ph-instagram-logo text-xl"></i></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-brand-500 hover:text-white transition-colors"><i class="ph ph-twitter-logo text-xl"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Eksplorasi</h4>
                    <ul class="space-y-3">
                        <li><a href="/?category=1" class="text-gray-400 hover:text-white text-sm transition-colors">Makanan Berat</a></li>
                        <li><a href="/?category=3" class="text-gray-400 hover:text-white text-sm transition-colors">Minuman Segar</a></li>
                        <li><a href="/?category=4" class="text-gray-400 hover:text-white text-sm transition-colors">Kopi & Nongkrong</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Kontribusi</h4>
                    <ul class="space-y-3">
                        <li><a href="/submit" class="text-gray-400 hover:text-white text-sm transition-colors">Tambah Lokasi Baru</a></li>
                        <li><a href="/register" class="text-gray-400 hover:text-white text-sm transition-colors">Buat Akun Reviewer</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white text-sm transition-colors">Panduan Review</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center md:text-left md:flex justify-between items-center">
                <p class="text-gray-500 text-sm">&copy; <?= date('Y') ?> RasaLokal by Kuliner Nusantara. Hak Cipta Dilindungi.</p>
                <div class="flex gap-4 mt-4 md:mt-0 justify-center">
                    <a href="#" class="text-gray-500 hover:text-white text-sm">Privasi</a>
                    <a href="#" class="text-gray-500 hover:text-white text-sm">Syarat</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>