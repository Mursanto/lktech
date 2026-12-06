<style>
[x-cloak] { display: none !important; }

@keyframes pulseBadge {
  0% { transform: scale(1) translate(25%, -25%); }
  50% { transform: scale(1.15) translate(25%, -25%); }
  100% { transform: scale(1) translate(25%, -25%); }
}

@keyframes blueGoldRadiate {
  0%   { color: #1e3a8a; text-shadow: 0 0 3px rgba(30,58,138,0.3); }
  50%  { color: #0d9488; text-shadow: 0 0 7px rgba(13,148,136,0.65); }
  100% { color: #1e3a8a; text-shadow: 0 0 3px rgba(30,58,138,0.3); }
}
.tagline-radiate-bluegold {
  animation: blueGoldRadiate 4s infinite ease-in-out;
}

/* Mega-Menu Semua Kategori (Ala Toco) */
.lk-cat-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.42rem 0.9rem;
  background-color: #ffffff;
  border: 1px solid #cbd5e1;
  border-radius: 0.75rem;
  font-size: 0.84rem;
  font-weight: 700;
  color: #334155;
  box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
  transition: all 0.2s ease;
  cursor: pointer;
  white-space: nowrap;
}
.lk-cat-btn:hover,
.lk-cat-btn.is-open {
  border-color: #2563eb;
  color: #1d4ed8;
  background-color: #f8fafc;
}
.lk-mega-panel {
  position: absolute;
  left: 1.5rem;
  right: 1.5rem;
  top: 100%;
  margin-top: 0.35rem;
  background-color: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 1rem;
  box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.22);
  overflow: hidden;
  z-index: 60;
}
.lk-mega-layout {
  display: flex;
  min-height: 310px;
  max-height: 75vh;
}
.lk-mega-sidebar {
  width: 15.5rem;
  background-color: #f8fafc;
  border-right: 1px solid #e2e8f0;
  padding: 0.75rem;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
  flex-shrink: 0;
}
.lk-mega-cat-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.5rem;
  width: 100%;
  padding: 0.65rem 0.85rem;
  border-radius: 0.75rem;
  font-size: 0.84rem;
  font-weight: 600;
  text-align: left;
  color: #475569;
  border: 1px solid transparent;
  background-color: transparent;
  transition: all 0.15s ease;
  cursor: pointer;
}
.lk-mega-cat-item:hover {
  background-color: rgba(255, 255, 255, 0.8);
  color: #0f172a;
}
.lk-mega-cat-item.is-active {
  background-color: #ffffff;
  color: #2563eb;
  border-color: #e2e8f0;
  box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
}
.lk-mega-content {
  flex: 1;
  padding: 1.4rem 1.75rem;
  overflow-y: auto;
  background-color: #ffffff;
}
.lk-mega-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-bottom: 0.75rem;
  margin-bottom: 1.25rem;
  border-bottom: 1px solid #f1f5f9;
}
.lk-mega-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
  gap: 1.25rem;
}
.lk-mega-icon {
  width: 2.35rem;
  height: 2.35rem;
  border-radius: 0.75rem;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.15rem;
  margin-bottom: 0.65rem;
  box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
}
.lk-mega-col-title {
  font-size: 0.72rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #1e293b;
  margin-bottom: 0.6rem;
  display: flex;
  align-items: center;
  gap: 0.3rem;
}
.lk-mega-link {
  display: block;
  font-size: 0.84rem;
  color: #64748b;
  padding: 0.22rem 0;
  transition: color 0.15s ease, transform 0.15s ease;
  text-decoration: none;
}
.lk-mega-link:hover {
  color: #2563eb;
  transform: translateX(2px);
}
</style>
<header class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm" x-data="{ mobileMenuOpen: false, mobileSearchOpen: false, megaOpen: false, activeCat: 'laptop-pc' }">
    @php
        // Badge untuk riwayat pesanan telah dihapus karena menggunakan sistem tracker manual
    @endphp
    <div class="max-w-[1400px] mx-auto px-1.5 sm:px-6 lg:px-8 relative">
        <div class="flex items-center justify-between h-14 gap-2 sm:gap-4">
            
            <!-- Logo -->
            <div class="flex-shrink-0 flex items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/LKtech-sm.webp') }}" alt="LKTech Logo" width="80" height="95" class="h-7 sm:h-8 w-auto">
                    <div class="hidden sm:flex flex-col">
                        <span class="font-montserrat font-black text-xl tracking-tight text-blue-900 leading-none">LKTech Indonesia</span>
                    </div>
                </a>
            </div>
            
            <!-- Mobile Search Bar (Always Visible) -->
            <div class="flex-1 md:hidden px-2">
                <form action="{{ route('katalog.index') }}" method="GET" class="relative w-full flex items-center">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." class="w-full pl-3 pr-8 py-1.5 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-[13px] shadow-inner transition-shadow" aria-label="Cari produk">
                    <button type="submit" aria-label="Cari Produk" class="absolute right-0 top-0 h-full px-2.5 flex items-center justify-center text-gray-400 hover:text-brand-600">
                        <i class='bx bx-search text-base'></i>
                    </button>
                </form>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center gap-4 text-sm font-bold text-gray-700">
                @if(!request()->routeIs('home'))
                <a href="{{ route('home') }}" class="hover:text-brand-600 transition-colors {{ request()->routeIs('home') ? 'text-brand-600' : '' }}">Beranda</a>
                <a href="{{ route('katalog.index', ['category_id' => 1]) }}" class="hover:text-brand-600 transition-colors {{ request()->routeIs('katalog.*') ? 'text-brand-600' : '' }}">Katalog</a>
                @endif
                <button type="button"
                        @click.stop="megaOpen = !megaOpen"
                        :class="megaOpen ? 'is-open' : ''"
                        class="lk-cat-btn"
                        aria-expanded="false"
                        :aria-expanded="megaOpen.toString()">
                    <span>Semua Kategori</span>
                    <i class='bx bx-chevron-down text-base transition-transform duration-200' :style="megaOpen ? 'transform: rotate(180deg);' : ''"></i>
                </button>
            </div>

            <!-- Search Bar (Desktop) -->
            <div class="flex-1 max-w-4xl px-8 hidden lg:block">
                <form action="{{ route('home') }}" method="GET" class="relative flex items-center w-full group">
                    <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                        <i class='bx bx-search text-xl text-gray-400 group-focus-within:text-brand-500 transition-colors'></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari laptop, PC, atau jasa..." 
                           class="w-full pl-14 pr-24 py-2.5 bg-gray-50 border border-gray-200 rounded-full focus:outline-none focus:bg-white focus:ring-4 focus:ring-brand-500/20 focus:border-brand-500 text-[14px] transition-all duration-300 shadow-sm hover:shadow-md group-focus-within:shadow-md placeholder-gray-400 font-medium"
                           aria-label="Cari laptop, PC, atau jasa">
                    <button type="submit" aria-label="Cari" class="absolute right-1.5 top-1.5 bottom-1.5 px-6 flex items-center justify-center bg-brand-600 hover:bg-brand-700 text-white font-bold text-[13px] tracking-wide rounded-full transition-all duration-300 shadow-sm shadow-brand-500/30">
                        Cari
                    </button>
                </form>
            </div>

            <!-- Auth Navigation (Desktop) -->
            <div class="hidden md:flex flex-shrink-0 items-center gap-2">
                <!-- Riwayat Pesanan Link -->
                <a href="{{ route('orders.index') }}" aria-label="Riwayat Pesanan" class="relative text-gray-600 hover:text-brand-600 p-2 transition-colors" title="Riwayat Pesanan">
                    <i class='bx bx-receipt text-2xl'></i>
                </a>

                <!-- FAQ Link -->
                <a href="{{ route('faq') }}" aria-label="FAQ & Bantuan" class="relative text-gray-600 hover:text-brand-600 p-2 transition-colors {{ request()->routeIs('faq') ? 'text-brand-600' : '' }}" title="FAQ">
                    <i class='bx bx-help-circle text-2xl'></i>
                </a>

                <a href="{{ route('checkout.index') }}" aria-label="Keranjang Belanja" class="relative text-gray-600 hover:text-brand-600 p-2 mr-1 transition-colors" x-data="{ cartCount: {{ count(session('cart', [])) }} }" @cart-updated.window="cartCount = $event.detail" @cart-increment.window="cartCount++">
                    <i class='bx bx-cart text-2xl'></i>
                    <span x-show="cartCount > 0" x-text="cartCount" x-cloak class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-orange-500 rounded-full shadow-sm"></span>
                </a>

                @auth
                    <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-600">Dashboard</a>
                    <div class="h-6 w-px bg-gray-200"></div>
                    <a href="{{ url('/dashboard') }}" class="flex items-center gap-2 px-3 py-1.5 bg-brand-50 text-brand-700 rounded-lg font-bold text-sm hover:bg-brand-100 transition shadow-sm border border-brand-200">
                        <i class='bx bx-user-circle text-lg'></i> Profil
                    </a>
                @else
                    @if(request()->routeIs('home'))
                    <button @click="loginModalOpen = true" aria-label="Masuk ke Sistem" class="flex items-center gap-2 px-4 py-1.5 bg-white text-brand-600 border border-brand-600 rounded-lg font-bold text-sm hover:bg-brand-50 transition shadow-sm">
                        Masuk
                    </button>
                    @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 px-4 py-1.5 bg-white text-brand-600 border border-brand-600 rounded-lg font-bold text-sm hover:bg-brand-50 transition shadow-sm">
                        Masuk
                    </a>
                    @endif
                @endauth
            </div>

            <!-- Cart & Hamburger (Mobile) -->
            <div class="flex items-center md:hidden gap-1">
                <!-- Riwayat Pesanan Link (Mobile) -->
                <a href="{{ route('orders.index') }}" aria-label="Riwayat Pesanan" class="relative text-gray-600 hover:text-brand-600 p-1.5 transition-colors" title="Riwayat Pesanan">
                    <i class='bx bx-receipt text-2xl'></i>
                </a>



                <a href="{{ route('checkout.index') }}" aria-label="Keranjang Belanja" class="relative text-gray-600 hover:text-brand-600 p-1.5 transition-colors" x-data="{ cartCount: {{ count(session('cart', [])) }} }" @cart-updated.window="cartCount = $event.detail" @cart-increment.window="cartCount++">
                    <i class='bx bx-cart text-2xl'></i>
                    <span x-show="cartCount > 0" x-text="cartCount" x-cloak class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white transform translate-x-1/4 -translate-y-1/4 bg-orange-500 rounded-full shadow-sm"></span>
                </a>
                
                <button @click="mobileMenuOpen = !mobileMenuOpen" aria-label="Buka Menu Navigasi" class="text-gray-600 hover:text-brand-600 focus:outline-none p-1.5 rounded-lg">
                    <i class='bx bx-menu text-3xl' x-show="!mobileMenuOpen"></i>
                    <i class='bx bx-x text-3xl' x-show="mobileMenuOpen" x-cloak></i>
                </button>
            </div>

        </div>

        <!-- MEGA-MENU DROPDOWN: SEMUA KATEGORI (Desktop) -->
        <div x-show="megaOpen"
             x-transition.opacity.duration.150ms
             @click.outside="megaOpen = false"
             @keydown.escape.window="megaOpen = false"
             class="lk-mega-panel hidden md:block"
             x-cloak>
            <div class="lk-mega-layout">
                <!-- Left Sidebar -->
                <div class="lk-mega-sidebar">
                    <button type="button" @mouseenter="activeCat = 'laptop-pc'" @click="activeCat = 'laptop-pc'"
                            :class="activeCat === 'laptop-pc' ? 'is-active' : ''" class="lk-mega-cat-item">
                        <span class="flex items-center gap-2.5">
                            <i class='bx bx-laptop text-base' :style="activeCat === 'laptop-pc' ? 'color:#2563eb;' : 'color:#94a3b8;'"></i>
                            <span>Laptop &amp; PC</span>
                        </span>
                    </button>

                    <button type="button" @mouseenter="activeCat = 'layanan-utama'" @click="activeCat = 'layanan-utama'"
                            :class="activeCat === 'layanan-utama' ? 'is-active' : ''" class="lk-mega-cat-item">
                        <span class="flex items-center gap-2.5">
                            <i class='bx bx-wrench text-base' :style="activeCat === 'layanan-utama' ? 'color:#2563eb;' : 'color:#94a3b8;'"></i>
                            <span>Layanan Utama</span>
                        </span>
                    </button>

                    <button type="button" @mouseenter="activeCat = 'laundry-sepatu'" @click="activeCat = 'laundry-sepatu'"
                            :class="activeCat === 'laundry-sepatu' ? 'is-active' : ''" class="lk-mega-cat-item">
                        <span class="flex items-center gap-2.5">
                            <i class='bx bx-droplet text-base' :style="activeCat === 'laundry-sepatu' ? 'color:#2563eb;' : 'color:#94a3b8;'"></i>
                            <span>Laundry Sepatu</span>
                        </span>
                        <span style="background-color: #ef4444; color: #ffffff; font-size: 9px; font-weight: 800; padding: 2px 7px; border-radius: 9999px; letter-spacing: 0.04em;">BARU</span>
                    </button>

                    <button type="button" @mouseenter="activeCat = 'layanan-mitra'" @click="activeCat = 'layanan-mitra'"
                            :class="activeCat === 'layanan-mitra' ? 'is-active' : ''" class="lk-mega-cat-item">
                        <span class="flex items-center gap-2.5">
                            <i class='bx bx-store-alt text-base' :style="activeCat === 'layanan-mitra' ? 'color:#2563eb;' : 'color:#94a3b8;'"></i>
                            <span>Layanan Mitra</span>
                        </span>
                    </button>

                    <button type="button" @mouseenter="activeCat = 'informasi'" @click="activeCat = 'informasi'"
                            :class="activeCat === 'informasi' ? 'is-active' : ''" class="lk-mega-cat-item">
                        <span class="flex items-center gap-2.5">
                            <i class='bx bx-info-circle text-base' :style="activeCat === 'informasi' ? 'color:#2563eb;' : 'color:#94a3b8;'"></i>
                            <span>Informasi</span>
                        </span>
                    </button>
                </div>

                <!-- Right Panel Content -->
                <div class="lk-mega-content">

                    {{-- 1. Laptop & PC --}}
                    <div x-show="activeCat === 'laptop-pc'">
                        <div class="lk-mega-header">
                            <a href="{{ route('katalog.index', ['category_id' => 1]) }}" class="font-montserrat font-extrabold text-lg text-gray-800 hover:text-brand-600 flex items-center gap-1.5">
                                <span>Laptop &amp; PC</span>
                                <i class='bx bx-chevron-right text-xl text-gray-400'></i>
                            </a>
                        </div>
                        <div class="lk-mega-grid">
                            <div>
                                <div class="lk-mega-icon" style="background-color: #dbeafe; color: #2563eb;"><i class='bx bx-briefcase'></i></div>
                                <h4 class="lk-mega-col-title">Laptop Bisnis <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('katalog.index', ['category_id' => 1, 'search' => 'ThinkPad']) }}" class="lk-mega-link">Lenovo ThinkPad</a>
                                <a href="{{ route('katalog.index', ['category_id' => 1, 'search' => 'EliteBook']) }}" class="lk-mega-link">HP EliteBook</a>
                                <a href="{{ route('katalog.index', ['category_id' => 1, 'search' => 'Latitude']) }}" class="lk-mega-link">Dell Latitude</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #e0e7ff; color: #4f46e5;"><i class='bx bx-laptop'></i></div>
                                <h4 class="lk-mega-col-title">Laptop Harian <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('katalog.index', ['category_id' => 1, 'search' => 'ASUS']) }}" class="lk-mega-link">ASUS Series</a>
                                <a href="{{ route('katalog.index', ['category_id' => 1, 'search' => 'Acer']) }}" class="lk-mega-link">Acer Series</a>
                                <a href="{{ route('katalog.index', ['category_id' => 1, 'search' => 'IdeaPad']) }}" class="lk-mega-link">Lenovo IdeaPad</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #f3e8ff; color: #9333ea;"><i class='bx bx-chip'></i></div>
                                <h4 class="lk-mega-col-title">PC &amp; Komponen <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('rakit-pc') }}" class="lk-mega-link">Rakit PC Custom</a>
                                <a href="{{ route('katalog.index', ['search' => 'Software']) }}" class="lk-mega-link">Lisensi &amp; Software</a>
                                <a href="{{ route('katalog.index') }}" class="lk-mega-link">Aksesoris &amp; Sparepart</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #ffe4e6; color: #e11d48;"><i class='bx bxs-hot'></i></div>
                                <h4 class="lk-mega-col-title">Promo &amp; Bundling <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('home') }}#katalog" class="lk-mega-link">Hot Promo Minggu Ini</a>
                                <a href="{{ route('katalog.index', ['category_id' => 1]) }}" class="lk-mega-link">Lihat Semua Katalog</a>
                                <a href="{{ route('faq') }}" class="lk-mega-link">Garansi Software Lifetime</a>
                            </div>
                        </div>
                    </div>

                    {{-- 2. Layanan Utama --}}
                    <div x-show="activeCat === 'layanan-utama'" style="display: none;">
                        <div class="lk-mega-header">
                            <span class="font-montserrat font-extrabold text-lg text-gray-800 flex items-center gap-1.5">
                                <span>Layanan Utama</span>
                                <i class='bx bx-chevron-right text-xl text-gray-400'></i>
                            </span>
                        </div>
                        <div class="lk-mega-grid">
                            <div>
                                <div class="lk-mega-icon" style="background-color: #e0e7ff; color: #4f46e5;"><i class='bx bx-wrench'></i></div>
                                <h4 class="lk-mega-col-title">Service &amp; Perbaikan <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('service-pc') }}" class="lk-mega-link">Service PC &amp; Laptop</a>
                                <a href="{{ route('service-pc') }}" class="lk-mega-link">Ganti LCD &amp; Baterai</a>
                                <a href="{{ route('service-pc') }}" class="lk-mega-link">Cleaning &amp; Thermal Paste</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #f3e8ff; color: #9333ea;"><i class='bx bx-desktop'></i></div>
                                <h4 class="lk-mega-col-title">Rakit &amp; Upgrade <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('rakit-pc') }}" class="lk-mega-link">Rakit PC Custom</a>
                                <a href="{{ route('service-pc') }}" class="lk-mega-link">Upgrade SSD &amp; RAM</a>
                                <a href="https://wa.me/628567354046" target="_blank" class="lk-mega-link">Konsultasi Spek Gratis</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #ccfbf1; color: #0d9488;"><i class='bx bx-calendar-check'></i></div>
                                <h4 class="lk-mega-col-title">Sewa Perangkat <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('sewa-laptop') }}" class="lk-mega-link">Sewa Laptop Harian / Bulanan</a>
                                <a href="{{ route('sewa-laptop') }}" class="lk-mega-link">Sewa PC Event &amp; Kantor</a>
                                <a href="{{ route('sewa-laptop') }}" class="lk-mega-link">Lacak Status Sewa</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #e0f2fe; color: #0284c7;"><i class='bx bx-globe'></i></div>
                                <h4 class="lk-mega-col-title">Jasa Digital <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('jasa-website') }}" class="lk-mega-link">Jasa Pembuatan Website</a>
                                <a href="{{ route('jasa-website') }}" class="lk-mega-link">Company Profile &amp; UMKM</a>
                                <a href="{{ route('jasa-website') }}" class="lk-mega-link">Sistem Web &amp; Toko Online</a>
                            </div>
                        </div>
                    </div>

                    {{-- 3. Laundry Sepatu (LKClean) --}}
                    <div x-show="activeCat === 'laundry-sepatu'" style="display: none;">
                        <div class="lk-mega-header">
                            <a href="{{ route('laundry-sepatu') }}" class="font-montserrat font-extrabold text-lg text-gray-800 hover:text-brand-600 flex items-center gap-1.5">
                                <span>Laundry Sepatu (LKClean)</span>
                                <i class='bx bx-chevron-right text-xl text-gray-400'></i>
                            </a>
                        </div>
                        <div class="lk-mega-grid">
                            <div>
                                <div class="lk-mega-icon" style="background-color: #e0f2fe; color: #0284c7;"><i class='bx bx-droplet'></i></div>
                                <h4 class="lk-mega-col-title">Paket Cuci Sepatu <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('laundry-sepatu') }}#layanan" class="lk-mega-link">Easy Clean (Rp 25.000)</a>
                                <a href="{{ route('laundry-sepatu') }}#layanan" class="lk-mega-link">Basic Clean (Rp 30.000)</a>
                                <a href="{{ route('laundry-sepatu') }}#layanan" class="lk-mega-link">Deep Clean (Rp 45.000)</a>
                                <a href="{{ route('laundry-sepatu') }}#layanan" class="lk-mega-link">Premium Clean (Rp 55.000)</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #fef3c7; color: #d97706;"><i class='bx bxs-zap'></i></div>
                                <h4 class="lk-mega-col-title">Perawatan Khusus <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('laundry-sepatu') }}#layanan" class="lk-mega-link">Express 1 Hari (+Rp 15.000)</a>
                                <a href="{{ route('laundry-sepatu') }}#layanan" class="lk-mega-link">Lem Sepatu / Reglue</a>
                                <a href="{{ route('laundry-sepatu') }}#layanan" class="lk-mega-link">Leather &amp; Suede Treatment</a>
                                <a href="{{ route('laundry-sepatu') }}" class="lk-mega-link">Gratis Pickup &lt; 2 km Bogor</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #d1fae5; color: #059669;"><i class='bx bx-images'></i></div>
                                <h4 class="lk-mega-col-title">Galeri &amp; Info <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('laundry-sepatu') }}#hasil" class="lk-mega-link">Galeri Before &amp; After</a>
                                <a href="{{ route('laundry-sepatu') }}#faq" class="lk-mega-link">FAQ &amp; Estimasi Harga</a>
                            </div>
                        </div>
                    </div>

                    {{-- 4. Layanan Mitra --}}
                    <div x-show="activeCat === 'layanan-mitra'" style="display: none;">
                        <div class="lk-mega-header">
                            <span class="font-montserrat font-extrabold text-lg text-gray-800 flex items-center gap-1.5">
                                <span>Layanan Mitra</span>
                                <i class='bx bx-chevron-right text-xl text-gray-400'></i>
                            </span>
                        </div>
                        <div class="lk-mega-grid">
                            <div>
                                <div class="lk-mega-icon" style="background-color: #e0f2fe; color: #0284c7;"><i class='bx bx-wifi'></i></div>
                                <h4 class="lk-mega-col-title">Konektivitas <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('wifi-voucher') }}" class="lk-mega-link">WiFi Voucher Starlink</a>
                                <a href="{{ route('wifi-voucher') }}" class="lk-mega-link">Skema Kemitraan Hotspot</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #fef3c7; color: #b45309;"><i class='bx bx-chair'></i></div>
                                <h4 class="lk-mega-col-title">Furniture <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('jasa-furniture') }}" class="lk-mega-link">Jasa Furniture (S3)</a>
                                <a href="{{ route('jasa-furniture') }}" class="lk-mega-link">Meja Kerja &amp; Custom Interior</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #ffe4e6; color: #e11d48;"><i class='bx bx-restaurant'></i></div>
                                <h4 class="lk-mega-col-title">Kuliner <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('martabak-jawara') }}" class="lk-mega-link">Martabak Jawara</a>
                                <a href="{{ route('martabak-jawara') }}" class="lk-mega-link">Menu Spesial &amp; Order</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #e0f2fe; color: #0891b2;"><i class='bx bx-droplet'></i></div>
                                <h4 class="lk-mega-col-title">Laundry <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('laundry-sepatu') }}" class="lk-mega-link">Laundry Sepatu (LKClean)</a>
                                <a href="{{ route('laundry-sepatu') }}#layanan" class="lk-mega-link">Promo Cuci Sepatu</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #dcfce7; color: #16a34a;"><i class='bx bx-recycle'></i></div>
                                <h4 class="lk-mega-col-title">Daur Ulang <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('limbah-elektronik') }}" class="lk-mega-link">Limbah Elektronik (Bintang)</a>
                                <a href="{{ route('limbah-elektronik') }}" class="lk-mega-link">Jual E-Waste &amp; Barang Bekas</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #ccfbf1; color: #0f766e;"><i class='bx bx-shield-quarter'></i></div>
                                <h4 class="lk-mega-col-title">IT Security <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('hijas-indonesia') }}" class="lk-mega-link">Hijas Indonesia (HIJAS)</a>
                                <a href="{{ route('hijas-indonesia') }}#solusi" class="lk-mega-link">Security, Pentest &amp; Server</a>
                            </div>
                        </div>
                    </div>

                    {{-- 5. Informasi --}}
                    <div x-show="activeCat === 'informasi'" style="display: none;">
                        <div class="lk-mega-header">
                            <span class="font-montserrat font-extrabold text-lg text-gray-800 flex items-center gap-1.5">
                                <span>Informasi</span>
                                <i class='bx bx-chevron-right text-xl text-gray-400'></i>
                            </span>
                        </div>
                        <div class="lk-mega-grid">
                            <div>
                                <div class="lk-mega-icon" style="background-color: #f1f5f9; color: #475569;"><i class='bx bx-buildings'></i></div>
                                <h4 class="lk-mega-col-title">Tentang LKTech <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('tentang-kami') }}" class="lk-mega-link">Tentang Kami</a>
                                <a href="{{ route('faq') }}" class="lk-mega-link">FAQ &amp; Bantuan</a>
                                <a href="{{ route('blog.index') }}" class="lk-mega-link">Blog &amp; Panduan</a>
                                <a href="https://www.tokopedia.com/lktech-tn-sereal" target="_blank" class="lk-mega-link">Toko Tokopedia</a>
                            </div>
                            <div>
                                <div class="lk-mega-icon" style="background-color: #fef3c7; color: #d97706;"><i class='bx bx-receipt'></i></div>
                                <h4 class="lk-mega-col-title">Pesanan &amp; Kemitraan <i class='bx bx-chevron-up text-gray-400'></i></h4>
                                <a href="{{ route('orders.index') }}" class="lk-mega-link">Riwayat &amp; Lacak Pesanan</a>
                                <button type="button"
                                        @click="megaOpen = false"
                                        onclick="if (document.getElementById('lk-contact-modal')) { window.dispatchEvent(new CustomEvent('open-contact-modal')); } else { window.location.href = '{{ route('home', ['bermitra' => 1]) }}'; }"
                                        class="lk-mega-link text-left cursor-pointer">
                                    Ajukan Kemitraan (Bermitra)
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Dropdown -->
    <nav x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white shadow-xl absolute w-full left-0 border-t border-gray-100 z-40" 
         x-cloak>
        <div class="flex flex-col px-3 pb-3 pt-0.5">
            <a href="{{ route('home') }}" class="block w-full px-4 py-1.5 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-100 {{ request()->routeIs('home') ? 'text-brand-600 font-semibold border-l-4 border-brand-600 bg-brand-50/80' : 'text-gray-800 font-medium border-l-4 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                Beranda
            </a>


            <a href="{{ route('service-pc') }}" class="block w-full px-4 py-1.5 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-100 {{ request()->routeIs('service-pc') ? 'text-brand-600 font-semibold border-l-4 border-brand-600 bg-brand-50/80' : 'text-gray-800 font-medium border-l-4 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                Service PC &amp; Laptop
            </a>

            <a href="{{ route('rakit-pc') }}" class="block w-full px-4 py-1.5 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-100 {{ request()->routeIs('rakit-pc') ? 'text-brand-600 font-semibold border-l-4 border-brand-600 bg-brand-50/80' : 'text-gray-800 font-medium border-l-4 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                Rakit PC Custom
            </a>

            <a href="{{ route('sewa-laptop') }}" class="block w-full px-4 py-1.5 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-100 {{ request()->routeIs('sewa-laptop') ? 'text-brand-600 font-semibold border-l-4 border-brand-600 bg-brand-50/80' : 'text-gray-800 font-medium border-l-4 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                Sewa PC &amp; Laptop
            </a>

            <a href="{{ route('jasa-website') }}" class="block w-full px-4 py-1.5 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-100 {{ request()->routeIs('jasa-website') ? 'text-brand-600 font-semibold border-l-4 border-brand-600 bg-brand-50/80' : 'text-gray-800 font-medium border-l-4 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                Jasa Pembuatan Website
            </a>

            <!-- Layanan Mitra — accordion -->
            @php
                $isMitraActive = request()->routeIs('wifi-voucher') || request()->routeIs('jasa-furniture') || request()->routeIs('martabak-jawara') || request()->routeIs('laundry-sepatu') || request()->routeIs('limbah-elektronik') || request()->routeIs('hijas-indonesia');
            @endphp
            <div x-data="{ mitraMobileOpen: {{ $isMitraActive ? 'true' : 'false' }} }" class="border-b border-gray-100">
                <button @click="mitraMobileOpen = !mitraMobileOpen"
                        class="w-full flex items-center justify-between px-4 py-1.5 text-[12px] transition-all duration-200 ease-in-out rounded-md {{ $isMitraActive ? 'text-brand-600 font-semibold border-l-4 border-brand-600 bg-brand-50/80' : 'text-gray-800 font-medium border-l-4 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                    <span>Layanan Mitra</span>
                    <i class='bx text-base transition-transform duration-200'
                       :class="mitraMobileOpen ? 'bx-chevron-up' : 'bx-chevron-down'"></i>
                </button>
                <div x-show="mitraMobileOpen"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-1"
                     class="pl-5 pb-1 pt-0.5"
                     x-cloak>
                    <a href="{{ route('wifi-voucher') }}" class="block w-full px-4 py-1 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-50 {{ request()->routeIs('wifi-voucher') ? 'text-brand-600 font-semibold border-l-2 border-brand-600' : 'text-gray-600 font-medium border-l-2 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                        WiFi Voucher Starlink
                    </a>
                    <a href="{{ route('jasa-furniture') }}" class="block w-full px-4 py-1 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-50 {{ request()->routeIs('jasa-furniture') ? 'text-brand-600 font-semibold border-l-2 border-brand-600' : 'text-gray-600 font-medium border-l-2 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                        Jasa Furniture
                    </a>
                    <a href="{{ route('martabak-jawara') }}" class="block w-full px-4 py-1 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-50 {{ request()->routeIs('martabak-jawara') ? 'text-brand-600 font-semibold border-l-2 border-brand-600' : 'text-gray-600 font-medium border-l-2 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                        Martabak Jawara
                    </a>
                    <a href="{{ route('laundry-sepatu') }}" class="block w-full px-4 py-1 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-50 {{ request()->routeIs('laundry-sepatu') ? 'text-brand-600 font-semibold border-l-2 border-brand-600' : 'text-gray-600 font-medium border-l-2 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                        Laundry Sepatu (LKClean)
                    </a>
                    <a href="{{ route('limbah-elektronik') }}" class="block w-full px-4 py-1 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-50 {{ request()->routeIs('limbah-elektronik') ? 'text-brand-600 font-semibold border-l-2 border-brand-600' : 'text-gray-600 font-medium border-l-2 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                        Limbah Elektronik (Bintang)
                    </a>
                    <a href="{{ route('hijas-indonesia') }}" class="block w-full px-4 py-1 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-50 {{ request()->routeIs('hijas-indonesia') ? 'text-brand-600 font-semibold border-l-2 border-brand-600' : 'text-gray-600 font-medium border-l-2 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                        Hijas Indonesia (IT Security)
                    </a>
                </div>
            </div>

            <!-- Informasi — accordion -->
            @php
                $isInfoActive = request()->routeIs('tentang-kami') || request()->routeIs('faq') || request()->routeIs('blog.index');
            @endphp
            <div x-data="{ infoMobileOpen: {{ $isInfoActive ? 'true' : 'false' }} }" class="border-b border-gray-100">
                <button @click="infoMobileOpen = !infoMobileOpen"
                        class="w-full flex items-center justify-between px-4 py-1.5 text-[12px] transition-all duration-200 ease-in-out rounded-md {{ $isInfoActive ? 'text-brand-600 font-semibold border-l-4 border-brand-600 bg-brand-50/80' : 'text-gray-800 font-medium border-l-4 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                    <span>Informasi</span>
                    <i class='bx text-base transition-transform duration-200'
                       :class="infoMobileOpen ? 'bx-chevron-up' : 'bx-chevron-down'"></i>
                </button>
                <div x-show="infoMobileOpen"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-1"
                     class="pl-5 pb-1 pt-0.5"
                     x-cloak>
                    <a href="{{ route('tentang-kami') }}" class="block w-full px-4 py-1 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-50 {{ request()->routeIs('tentang-kami') ? 'text-brand-600 font-semibold border-l-2 border-brand-600' : 'text-gray-600 font-medium border-l-2 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                        Tentang Kami
                    </a>
                    <a href="{{ route('faq') }}" class="block w-full px-4 py-1 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-50 {{ request()->routeIs('faq') ? 'text-brand-600 font-semibold border-l-2 border-brand-600' : 'text-gray-600 font-medium border-l-2 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                        FAQ &amp; Bantuan
                    </a>
                    <a href="{{ route('blog.index') }}" class="block w-full px-4 py-1 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-50 {{ request()->routeIs('blog.index') ? 'text-brand-600 font-semibold border-l-2 border-brand-600' : 'text-gray-600 font-medium border-l-2 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60' }}">
                        Blog &amp; Panduan
                    </a>
                    <a href="https://www.tokopedia.com/lktech-tn-sereal" target="_blank" class="block w-full px-4 py-1 text-[12px] transition-all duration-200 ease-in-out rounded-md border-b border-gray-50 text-gray-600 font-medium border-l-2 border-transparent hover:text-brand-600 hover:bg-brand-50 active:bg-brand-100/60">
                        Toko Tokopedia
                    </a>
                </div>
            </div>

            <div class="pt-2">
                <button type="button"
                        onclick="if (document.getElementById('lk-contact-modal')) { window.dispatchEvent(new CustomEvent('open-contact-modal')); } else { window.location.href = '{{ route('home', ['bermitra' => 1]) }}'; }"
                        @click="mobileMenuOpen = false"
                        class="w-full flex items-center justify-center gap-2 py-2 px-4 rounded-xl font-extrabold text-xs shadow-sm cursor-pointer"
                        style="background-color: #fbbf24; color: #0f172a; border: 1px solid #f59e0b;">
                    <span>🤝 Bermitra dengan LKTech</span>
                </button>
            </div>

        </div>
    </nav>
</header>


