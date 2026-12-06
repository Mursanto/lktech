<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jasa Pembuatan Website Profesional UMKM &amp; Perusahaan | LKTech</title>
    <x-seo-meta
        title="Jasa Pembuatan Website Modern, Toko Online &amp; Sistem Custom | LKTech"
        description="Jasa pembuatan website profesional, responsif, SEO-friendly untuk company profile, UMKM, toko online, dan sistem aplikasi custom. Termasuk domain, SSL &amp; support."
        keywords="jasa pembuatan website bogor, jasa website umkm, buat toko online profesional, jasa web company profile, sistem informasi custom, LKTech website"
        serviceName="Jasa Pembuatan Website LKTech Indonesia"
        :canonical="route('jasa-website')"
        :breadcrumbs="[['name' => 'Beranda', 'url' => url('/')], ['name' => 'Jasa Pembuatan Website', 'url' => route('jasa-website')]]"
    />
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    
    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { scroll-behavior: smooth; }
        @keyframes shimmer {
            0%   { background-position: 0% center; }
            100% { background-position: 200% center; }
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50%      { transform: translateY(-6px); }
        }
        .hide-scroll::-webkit-scrollbar { display: none; }
        .hide-scroll { -ms-overflow-style: none; scrollbar-width: none; }

        .jw-hero {
            background:
                radial-gradient(circle at 82% 28%, rgba(20, 184, 166, 0.16) 0%, transparent 45%),
                radial-gradient(circle at 18% 20%, rgba(59, 130, 246, 0.12) 0%, transparent 48%),
                linear-gradient(125deg, #f0f7ff 0%, #effcf9 54%, #e6faf3 100%);
            position: relative;
            overflow: hidden;
            padding: 2.25rem 1rem 4.25rem;
            border-bottom: 1px solid rgba(165, 243, 252, 0.65);
        }
        @media (min-width: 1024px) {
            .jw-hero {
                padding: 2.75rem 1.5rem 5rem;
            }
        }
        .jw-hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: center;
        }
        @media (min-width: 1024px) {
            .jw-hero-grid {
                grid-template-columns: 1.05fr 0.95fr;
                gap: 2.5rem;
            }
        }
        .jw-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.72rem 1.4rem;
            border-radius: 9999px;
            background: linear-gradient(135deg, #0284c7 0%, #14b8a6 100%);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.875rem;
            box-shadow: 0 10px 24px -6px rgba(14, 165, 233, 0.45);
            transition: transform 0.22s ease, box-shadow 0.22s ease, filter 0.22s ease;
        }
        .jw-btn-primary:hover {
            transform: translateY(-2px);
            filter: brightness(1.06);
            box-shadow: 0 14px 28px -6px rgba(14, 165, 233, 0.55);
        }
        .jw-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.72rem 1.35rem;
            border-radius: 9999px;
            background: #ffffff;
            color: #0f172a;
            border: 1.5px solid #bfdbfe;
            font-weight: 700;
            font-size: 0.875rem;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
            transition: transform 0.22s ease, border-color 0.22s ease, background-color 0.22s ease;
        }
        .jw-btn-secondary:hover {
            transform: translateY(-2px);
            border-color: #3b82f6;
            background-color: #f8fafc;
        }

        .jw-cta-card {
            background:
                radial-gradient(circle at 88% 25%, rgba(20, 184, 166, 0.16) 0%, transparent 48%),
                radial-gradient(circle at 12% 75%, rgba(59, 130, 246, 0.12) 0%, transparent 50%),
                linear-gradient(125deg, #f0f7ff 0%, #effcf9 54%, #e6faf3 100%);
            border: 1px solid rgba(165, 243, 252, 0.85);
            box-shadow: 0 12px 28px -14px rgba(14, 116, 144, 0.16);
        }

        /* Interactive Device Mockup Stage */
        .jw-device-stage {
            position: relative;
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            padding: 0.75rem 0.75rem 1.25rem;
        }
        .jw-bg-card {
            position: absolute;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.65);
            border: 1px solid rgba(191, 219, 254, 0.7);
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 25px -10px rgba(15, 23, 42, 0.12);
            pointer-events: none;
        }
        .jw-laptop {
            position: relative;
            z-index: 2;
            margin: 0 auto;
            width: 88%;
            transition: transform 0.35s ease;
        }
        .jw-device-stage:hover .jw-laptop {
            transform: translateY(-3px);
        }
        .jw-laptop-bezel {
            background: #0f172a;
            border-radius: 14px 14px 0 0;
            padding: 8px 8px 10px;
            border: 1.5px solid #334155;
            box-shadow: 0 22px 45px -15px rgba(15, 23, 42, 0.38);
        }
        .jw-laptop-screen {
            background: #ffffff;
            border-radius: 7px;
            overflow: hidden;
            aspect-ratio: 16 / 10;
            position: relative;
        }
        .jw-laptop-base {
            height: 11px;
            width: 108%;
            margin-left: -4%;
            background: linear-gradient(180deg, #e2e8f0 0%, #94a3b8 100%);
            border-radius: 0 0 10px 10px;
            box-shadow: 0 8px 16px -6px rgba(15, 23, 42, 0.25);
            position: relative;
        }
        .jw-laptop-notch {
            width: 46px;
            height: 4px;
            background: #64748b;
            border-radius: 0 0 4px 4px;
            margin: 0 auto;
        }
        .jw-phone {
            position: absolute;
            left: 2%;
            bottom: 4px;
            z-index: 4;
            width: 26%;
            min-width: 96px;
            max-width: 126px;
            background: #0f172a;
            border-radius: 18px;
            padding: 5px;
            border: 1.5px solid #475569;
            box-shadow: 0 18px 36px -10px rgba(15, 23, 42, 0.45);
            animation: floatSlow 5s ease-in-out infinite;
        }
        .jw-phone-screen {
            background: #ffffff;
            border-radius: 13px;
            overflow: hidden;
            aspect-ratio: 9 / 17;
            position: relative;
        }
        .jw-checkout-card {
            position: absolute;
            right: 0;
            bottom: 18px;
            z-index: 5;
            width: 152px;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid #dbeafe;
            border-radius: 12px;
            padding: 9px 10px;
            box-shadow: 0 16px 32px -10px rgba(15, 23, 42, 0.22);
            backdrop-filter: blur(8px);
            animation: floatSlow 4.2s ease-in-out infinite reverse;
        }
        @media (max-width: 479px) {
            .jw-checkout-card {
                width: 130px;
                padding: 7px 8px;
                bottom: 8px;
            }
            .jw-phone {
                min-width: 84px;
            }
        }

        /* Floating Features Grid */
        .jw-features-float {
            position: relative;
            z-index: 20;
            margin-top: -2.6rem;
            padding-bottom: 2.5rem;
        }
        @media (min-width: 1024px) {
            .jw-features-float {
                margin-top: -3.2rem;
            }
        }
        .jw-feature-card {
            border-radius: 16px;
            padding: 1.1rem 1.15rem;
            border-width: 1px;
            border-style: solid;
            box-shadow: 0 12px 28px -12px rgba(15, 23, 42, 0.14);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
        }
        .jw-feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 34px -12px rgba(15, 23, 42, 0.2);
        }

        /* Browser frame header on template cards */
        .jw-browser-bar {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        .jw-dot { width: 7px; height: 7px; border-radius: 9999px; display: inline-block; }

        /* Pricing Section */
        .jw-pricing-section {
            position: relative;
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            border-top: 1px solid #e2e8f0;
            overflow: hidden;
        }
        .jw-pricing-dots {
            position: absolute;
            top: 28px;
            left: 28px;
            width: 110px;
            height: 110px;
            background-image: radial-gradient(#cbd5e1 1.6px, transparent 1.6px);
            background-size: 16px 16px;
            opacity: 0.7;
            pointer-events: none;
        }
        .jw-pricing-grid-bg {
            position: absolute;
            top: 24px;
            right: 24px;
            width: 150px;
            height: 150px;
            background-image:
                linear-gradient(to right, rgba(203, 213, 225, 0.45) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(203, 213, 225, 0.45) 1px, transparent 1px);
            background-size: 26px 26px;
            pointer-events: none;
        }
        .jw-price-card {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 2.35rem 1.75rem 1.75rem;
            display: flex;
            flex-direction: column;
            height: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 14px 34px -14px rgba(15, 23, 42, 0.14);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
        }
        .jw-price-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 22px 44px -14px rgba(15, 23, 42, 0.2);
        }
        .jw-price-card-featured {
            background: radial-gradient(circle at 50% 34%, rgba(34, 211, 238, 0.18) 0%, transparent 48%), linear-gradient(168deg, #061539 0%, #0a2564 54%, #0c3b99 100%);
            border: 1.5px solid rgba(56, 189, 248, 0.42);
            box-shadow: 0 24px 52px -12px rgba(10, 37, 100, 0.48), 0 0 0 1px rgba(255, 255, 255, 0.08) inset;
            z-index: 10;
        }
        @media (min-width: 768px) {
            .jw-price-card-featured {
                transform: scale(1.03);
            }
            .jw-price-card-featured:hover {
                transform: scale(1.03) translateY(-4px);
            }
        }
        .jw-price-badge {
            position: absolute;
            top: 0;
            right: 0;
            padding: 0.42rem 1rem;
            border-bottom-left-radius: 14px;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #ffffff;
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
            box-shadow: 0 4px 10px rgba(29, 78, 216, 0.22);
        }
        .jw-price-card-featured .jw-price-badge {
            background: linear-gradient(135deg, #0891b2 0%, #22d3ee 100%);
            color: #06203a;
            box-shadow: 0 4px 14px rgba(34, 211, 238, 0.4);
        }
        .jw-price-amount-featured {
            text-shadow: 0 0 26px rgba(56, 189, 248, 0.42);
        }
        .jw-price-btn {
            width: 100%;
            display: block;
            text-align: center;
            padding: 0.85rem 1.25rem;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.875rem;
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
            color: #ffffff;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
            transition: transform 0.2s ease, filter 0.2s ease, box-shadow 0.2s ease;
        }
        .jw-price-btn:hover {
            filter: brightness(1.07);
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.55);
        }
        .jw-price-btn-featured {
            background: linear-gradient(135deg, #06b6d4 0%, #22d3ee 100%);
            color: #ffffff;
            box-shadow: 0 10px 26px -6px rgba(34, 211, 238, 0.55);
        }
        .jw-price-btn-featured:hover {
            box-shadow: 0 14px 30px -6px rgba(34, 211, 238, 0.7);
        }
    </style>
        </head>
<body class="bg-gray-50 text-gray-800 antialiased flex flex-col min-h-screen">

    <!-- Header -->

    <x-navbar />

    <!-- Main Content -->
    <main class="flex-grow w-full pb-20 md:pb-0 bg-white">
        <!-- Hero Section -->
        <section class="jw-hero"
             x-data="{
                words: ['Toko Online UMKM', 'Website Company Profile', 'Landing Page Sales', 'Website Profesional'],
                wordIndex: 0,
                displayed: 'Toko Online UMKM',
                isDeleting: false,
                charIndex: 16,
                typingSpeed: 75,
                deletingSpeed: 38,
                pauseMs: 1900,
                activePreview: 0,
                previews: [
                    { label: 'Toko Online', img: '{{ asset('images/template_ecommerce.webp') }}', title: 'Online Store UMKM', badge: 'E-Commerce', price: 'Rp 249.000' },
                    { label: 'Perusahaan', img: '{{ asset('images/template_company.webp') }}', title: 'Corporate Profile', badge: 'Company PT/CV', price: 'Multi Halaman' },
                    { label: 'UMKM', img: '{{ asset('images/template_umkm.webp') }}', title: 'Landing Bisnis Lokal', badge: 'UMKM Starter', price: 'Siap Online' }
                ],
                init() {
                    setTimeout(() => {
                        this.isDeleting = true;
                        this.type();
                    }, this.pauseMs);
                },
                type() {
                    const current = this.words[this.wordIndex];
                    if (!this.isDeleting) {
                        this.displayed = current.substring(0, this.charIndex + 1);
                        this.charIndex++;
                        if (this.charIndex === current.length) {
                            this.isDeleting = true;
                            setTimeout(() => this.type(), this.pauseMs);
                            return;
                        }
                    } else {
                        this.displayed = current.substring(0, this.charIndex - 1);
                        this.charIndex--;
                        if (this.charIndex === 0) {
                            this.isDeleting = false;
                            this.wordIndex = (this.wordIndex + 1) % this.words.length;
                        }
                    }
                    setTimeout(() => this.type(), this.isDeleting ? this.deletingSpeed : this.typingSpeed);
                }
             }">
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="jw-hero-grid">
                    {{-- Left Column: Copy & CTAs --}}
                    <div class="text-center lg:text-left">
                        <div class="inline-flex items-center gap-2 bg-white/85 backdrop-blur-sm border border-blue-200/80 text-blue-700 text-[11px] font-bold px-3.5 py-1.5 rounded-full mb-4 shadow-sm select-none">
                            <span class="animate-pulse text-amber-400 text-sm">✨</span>
                            Solusi Web Profesional &amp; Terpercaya
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-[2.55rem] font-black font-montserrat text-slate-900 tracking-tight leading-[1.15] mb-3">
                            Jasa Pembuatan
                            <br>
                            <span class="inline-flex items-center gap-0.5 min-h-[1.22em]">
                                <span class="bg-gradient-to-r from-blue-600 via-cyan-500 to-teal-500 bg-clip-text text-transparent"
                                      style="background-size: 200% auto; animation: shimmer 3s linear infinite;"
                                      x-text="displayed">Toko Online UMKM</span>
                                <span class="inline-block w-0.5 h-[0.95em] bg-cyan-600 ml-0.5 animate-pulse align-middle rounded-sm"></span>
                            </span>
                        </h1>

                        <p class="text-gray-600 text-xs sm:text-sm md:text-base max-w-xl mx-auto lg:mx-0 leading-relaxed mb-5">
                            Tingkatkan kredibilitas bisnis Anda dengan website profesional yang tampil memukau di semua perangkat. Cepat, mudah, dan siap pakai.
                        </p>

                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3">
                            <a href="https://wa.me/628567354046?text=Halo%20LKtech,%20saya%20ingin%20Konsultasi%20Gratis%20Jasa%20Pembuatan%20Website."
                               target="_blank"
                               class="jw-btn-primary whitespace-nowrap">
                                <span>Konsultasi Gratis</span>
                                <i class='bx bx-right-arrow-alt text-lg -rotate-45'></i>
                            </a>
                            <a href="#template-carousel"
                               class="jw-btn-secondary whitespace-nowrap">
                                Lihat Template
                            </a>
                        </div>
                    </div>

                    {{-- Right Column: Interactive Device Showcase (Laptop + Phone + Checkout Widget) --}}
                    <div>
                        <div class="jw-device-stage">
                            {{-- Ambient background translucent UI shapes --}}
                            <div class="jw-bg-card hidden sm:block" style="top: 6px; left: 0; width: 115px; height: 74px;"></div>
                            <div class="jw-bg-card hidden sm:block" style="top: 10px; right: 4px; width: 132px; height: 84px;"></div>

                            {{-- Laptop Frame --}}
                            <div class="jw-laptop">
                                <div class="jw-laptop-bezel">
                                    <div class="jw-laptop-screen">
                                        <div class="jw-browser-bar justify-between">
                                            <div class="flex items-center gap-1">
                                                <span class="jw-dot bg-rose-400"></span>
                                                <span class="jw-dot bg-amber-400"></span>
                                                <span class="jw-dot bg-emerald-400"></span>
                                            </div>
                                            <span class="text-[9px] font-semibold text-gray-500 bg-white px-2 py-0.5 rounded border border-gray-200 truncate"
                                                  x-text="'lktech.online/' + previews[activePreview].label.toLowerCase().replace(' ', '-')"></span>
                                            <span class="text-[9px] font-bold text-blue-600" x-text="previews[activePreview].badge"></span>
                                        </div>
                                        <img :src="previews[activePreview].img"
                                             :alt="previews[activePreview].title"
                                             class="w-full h-full object-cover object-top transition-all duration-300">
                                    </div>
                                </div>
                                <div class="jw-laptop-base">
                                    <div class="jw-laptop-notch"></div>
                                </div>
                            </div>

                            {{-- Overlapping Mobile Phone Frame --}}
                            <div class="jw-phone">
                                <div class="jw-phone-screen">
                                    <div class="bg-slate-900 text-white text-[7px] font-bold py-0.5 px-2 flex justify-between items-center">
                                        <span>9:41</span>
                                        <span class="w-5 h-1 bg-slate-700 rounded-full"></span>
                                        <span>5G</span>
                                    </div>
                                    <img :src="previews[activePreview].img"
                                         :alt="'Mobile ' + previews[activePreview].title"
                                         class="w-full h-full object-cover object-top">
                                </div>
                            </div>

                            {{-- Floating Checkout / Info Widget --}}
                            <div class="jw-checkout-card">
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-[10px] font-extrabold text-slate-800">Preview Mode</span>
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                </div>
                                <p class="text-[10px] font-bold text-blue-700 truncate" x-text="previews[activePreview].title"></p>
                                <p class="text-[9px] text-gray-500 mb-2" x-text="previews[activePreview].price"></p>
                                <a href="#template-carousel"
                                   class="block w-full text-center text-[10px] font-bold text-white py-1 rounded-md transition-colors"
                                   style="background: linear-gradient(135deg, #0284c7, #14b8a6);">
                                    Cek Detail
                                </a>
                            </div>
                        </div>

                        {{-- Interactive Mode Switcher below mockup --}}
                        <div class="flex items-center justify-center gap-1.5 mt-1">
                            <template x-for="(item, idx) in previews" :key="idx">
                                <button type="button"
                                        @click="activePreview = idx"
                                        class="text-[11px] font-bold px-3 py-1 rounded-full transition-all border cursor-pointer"
                                        :class="activePreview === idx ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white/85 text-gray-600 border-gray-200 hover:border-blue-300'"
                                        x-text="item.label"></button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Mengapa Memilih Kami (4 Overlapping Pastel Feature Cards) -->
        <div class="jw-features-float">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">
                    <!-- Feature 1 -->
                    <div class="jw-feature-card group flex flex-col gap-2.5 cursor-default"
                         style="background: linear-gradient(160deg, #eff6ff 0%, #ffffff 78%); border-color: #bfdbfe;">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 shrink-0 bg-blue-500 group-hover:bg-blue-600 text-white rounded-xl flex items-center justify-center text-xl shadow-md group-hover:scale-105 transition-transform duration-300">
                                <i class='bx bx-devices'></i>
                            </div>
                            <h3 class="text-sm font-extrabold text-gray-900 group-hover:text-blue-700 font-montserrat leading-snug transition-colors">Tampil Profesional di Semua Gawai</h3>
                        </div>
                        <p class="text-xs text-gray-600 leading-relaxed">Sempurna dilihat dari ponsel, tablet, maupun komputer, sehingga pelanggan tidak ragu bertransaksi.</p>
                    </div>
                    <!-- Feature 2 -->
                    <div class="jw-feature-card group flex flex-col gap-2.5 cursor-default"
                         style="background: linear-gradient(160deg, #ecfdf5 0%, #ffffff 78%); border-color: #a7f3d0;">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 shrink-0 bg-emerald-500 group-hover:bg-emerald-600 text-white rounded-xl flex items-center justify-center text-xl shadow-md group-hover:scale-105 transition-transform duration-300">
                                <i class='bx bx-search-alt'></i>
                            </div>
                            <h3 class="text-sm font-extrabold text-gray-900 group-hover:text-emerald-700 font-montserrat leading-snug transition-colors">Mudah Ditemukan Pelanggan Baru</h3>
                        </div>
                        <p class="text-xs text-gray-600 leading-relaxed">Struktur website dioptimasi agar cepat terindeks Google, usaha Anda lebih mudah ditemukan calon pembeli.</p>
                    </div>
                    <!-- Feature 3 -->
                    <div class="jw-feature-card group flex flex-col gap-2.5 cursor-default"
                         style="background: linear-gradient(160deg, #fffbeb 0%, #ffffff 78%); border-color: #fde68a;">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 shrink-0 bg-amber-500 group-hover:bg-amber-600 text-white rounded-xl flex items-center justify-center text-xl shadow-md group-hover:scale-105 transition-transform duration-300">
                                <i class='bx bx-globe'></i>
                            </div>
                            <h3 class="text-sm font-extrabold text-gray-900 group-hover:text-amber-700 font-montserrat leading-snug transition-colors">Langsung Online Tanpa Ribet</h3>
                        </div>
                        <p class="text-xs text-gray-600 leading-relaxed">Kami urus semua urusan teknis seperti domain &amp; hosting. Anda tinggal terima beres dan fokus pada bisnis.</p>
                    </div>
                    <!-- Feature 4 -->
                    <div class="jw-feature-card group flex flex-col gap-2.5 cursor-default"
                         style="background: linear-gradient(160deg, #faf5ff 0%, #ffffff 78%); border-color: #ddd6fe;">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 shrink-0 bg-purple-500 group-hover:bg-purple-600 text-white rounded-xl flex items-center justify-center text-xl shadow-md group-hover:scale-105 transition-transform duration-300">
                                <i class='bx bx-support'></i>
                            </div>
                            <h3 class="text-sm font-extrabold text-gray-900 group-hover:text-purple-700 font-montserrat leading-snug transition-colors">Kami Siap Bantu Kapan Pun</h3>
                        </div>
                        <p class="text-xs text-gray-600 leading-relaxed">Dukungan teknis responsif yang siap mendampingi Anda kapan saja jika ada kendala pasca website rilis.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Template Carousel Section -->
        <div id="template-carousel" class="bg-gradient-to-br from-blue-50 via-cyan-50/60 to-emerald-50 py-10 md:py-12 border-t border-cyan-100/60"
             x-data="{
                isModalOpen: false,
                modalImage: '',
                modalTitle: '',
                activeFilter: 'all',
                scrollNext() { 
                    let slider = this.$refs.slider;
                    slider.scrollBy({left: Math.min(slider.offsetWidth * 0.85, 420), behavior: 'smooth'});
                },
                scrollPrev() { 
                    let slider = this.$refs.slider;
                    slider.scrollBy({left: -Math.min(slider.offsetWidth * 0.85, 420), behavior: 'smooth'});
                }
             }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Section Header -->
                <div class="text-center mb-5 md:mb-7">
                    <span class="inline-block bg-blue-50 text-blue-700 text-[10px] font-black uppercase tracking-widest px-3 py-1 rounded-full border border-blue-200 mb-2">Inspirasi Desain</span>
                    <h2 class="text-lg sm:text-2xl md:text-3xl font-black text-gray-900 font-montserrat mb-1.5 md:mb-2 tracking-tight">Pilihan Contoh Template Website</h2>
                    <p class="text-xs sm:text-sm text-gray-500 max-w-xl mx-auto leading-relaxed px-2">Beberapa contoh tampilan website yang pernah kami kerjakan. Desain bisa disesuaikan dengan kebutuhan dan identitas bisnis Anda.</p>

                    {{-- Interactive Filter Pills --}}
                    <div class="flex flex-wrap items-center justify-center gap-2 mt-4">
                        <button type="button" @click="activeFilter = 'all'"
                                :class="activeFilter === 'all' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300'"
                                class="text-xs font-bold px-3.5 py-1.5 rounded-full border transition-all cursor-pointer">Semua</button>
                        <button type="button" @click="activeFilter = 'umkm'"
                                :class="activeFilter === 'umkm' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300'"
                                class="text-xs font-bold px-3.5 py-1.5 rounded-full border transition-all cursor-pointer">UMKM</button>
                        <button type="button" @click="activeFilter = 'perusahaan'"
                                :class="activeFilter === 'perusahaan' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300'"
                                class="text-xs font-bold px-3.5 py-1.5 rounded-full border transition-all cursor-pointer">Perusahaan</button>
                        <button type="button" @click="activeFilter = 'ecommerce'"
                                :class="activeFilter === 'ecommerce' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300'"
                                class="text-xs font-bold px-3.5 py-1.5 rounded-full border transition-all cursor-pointer">Toko Online</button>
                        <button type="button" @click="activeFilter = 'portofolio'"
                                :class="activeFilter === 'portofolio' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300'"
                                class="text-xs font-bold px-3.5 py-1.5 rounded-full border transition-all cursor-pointer">Portofolio</button>
                        <button type="button" @click="activeFilter = 'landing'"
                                :class="activeFilter === 'landing' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-300'"
                                class="text-xs font-bold px-3.5 py-1.5 rounded-full border transition-all cursor-pointer">Landing Page</button>
                    </div>
                </div>

                <!-- Carousel Wrapper -->
                <div class="relative group">
                    <!-- Prev Button (Always subtly visible for discoverability) -->
                    <button type="button" @click="scrollPrev()" aria-label="Geser template ke kiri"
                        class="flex absolute left-1 sm:left-0 top-1/2 -translate-y-1/2 sm:-translate-x-4 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white/95 border border-gray-200 shadow-lg items-center justify-center text-gray-700 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all cursor-pointer">
                        <i class='bx bx-chevron-left text-2xl'></i>
                    </button>

                    <!-- Carousel Track -->
                    <div x-ref="slider" class="flex overflow-x-auto snap-x snap-mandatory gap-5 pb-6 pt-2 hide-scroll px-2 sm:px-1">

                            <!-- Card 1: UMKM -->
                            <div x-show="activeFilter === 'all' || activeFilter === 'umkm'"
                                 class="flex-none w-[86%] sm:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-0.85rem)] snap-center sm:snap-start bg-white rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-xl transition-all overflow-hidden group/card">
                                <div class="jw-browser-bar justify-between">
                                    <div class="flex items-center gap-1"><span class="jw-dot bg-rose-400"></span><span class="jw-dot bg-amber-400"></span><span class="jw-dot bg-emerald-400"></span></div>
                                    <span class="text-[10px] text-gray-400 font-medium">umkm-starter.lktech.online</span>
                                    <span class="bg-orange-500 text-white text-[9px] font-black px-2 py-0.5 rounded-full uppercase">UMKM</span>
                                </div>
                                <div class="relative overflow-hidden h-48 bg-orange-50">
                                    <img src="{{ asset('images/template_umkm.webp') }}" alt="Template UMKM" loading="lazy"
                                         @click="isModalOpen = true; modalImage = '{{ asset('images/template_umkm.webp') }}'; modalTitle = 'Template Bisnis UMKM'"
                                         class="w-full h-full object-cover object-top group-hover/card:scale-105 transition-transform duration-500 cursor-zoom-in">
                                </div>
                                <div class="p-5">
                                    <h3 class="text-base font-bold text-gray-900 font-montserrat mb-1">Template Bisnis UMKM</h3>
                                    <p class="text-xs text-gray-500 leading-relaxed mb-4">Cocok untuk usaha kuliner, fashion lokal, atau produk rumahan. Desain hangat yang membangun kepercayaan pelanggan.</p>
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex gap-1.5 flex-wrap">
                                            <span class="bg-orange-50 text-orange-600 text-[10px] font-bold px-2 py-0.5 rounded-full border border-orange-100">Starter</span>
                                            <span class="bg-gray-50 text-gray-500 text-[10px] font-bold px-2 py-0.5 rounded-full border border-gray-100">1 Halaman</span>
                                        </div>
                                        <button type="button" @click="isModalOpen = true; modalImage = '{{ asset('images/template_umkm.webp') }}'; modalTitle = 'Template Bisnis UMKM'"
                                                class="flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors cursor-pointer">
                                            Preview <i class='bx bx-expand-alt text-sm'></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 2: Perusahaan -->
                            <div x-show="activeFilter === 'all' || activeFilter === 'perusahaan'"
                                 class="flex-none w-[86%] sm:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-0.85rem)] snap-center sm:snap-start bg-white rounded-3xl border border-blue-200 shadow-sm hover:shadow-xl transition-all overflow-hidden group/card relative">
                                <div class="jw-browser-bar justify-between">
                                    <div class="flex items-center gap-1"><span class="jw-dot bg-rose-400"></span><span class="jw-dot bg-amber-400"></span><span class="jw-dot bg-emerald-400"></span></div>
                                    <span class="text-[10px] text-gray-400 font-medium">corporate.lktech.online</span>
                                    <span class="bg-blue-600 text-white text-[9px] font-black px-2 py-0.5 rounded-full uppercase">Populer</span>
                                </div>
                                <div class="relative overflow-hidden h-48 bg-blue-50">
                                    <img src="{{ asset('images/template_company.webp') }}" alt="Template Perusahaan" loading="lazy"
                                         @click="isModalOpen = true; modalImage = '{{ asset('images/template_company.webp') }}'; modalTitle = 'Template Perusahaan / CV / PT'"
                                         class="w-full h-full object-cover object-top group-hover/card:scale-105 transition-transform duration-500 cursor-zoom-in">
                                    <div class="absolute top-3 left-3">
                                        <span class="bg-blue-700 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">Perusahaan</span>
                                    </div>
                                </div>
                                <div class="p-5">
                                    <h3 class="text-base font-bold text-gray-900 font-montserrat mb-1">Template Perusahaan / CV / PT</h3>
                                    <p class="text-xs text-gray-500 leading-relaxed mb-4">Tampilan formal dan profesional untuk perusahaan, kontraktor, atau jasa konsultan yang ingin terlihat kredibel.</p>
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex gap-1.5 flex-wrap">
                                            <span class="bg-blue-50 text-blue-600 text-[10px] font-bold px-2 py-0.5 rounded-full border border-blue-100">Profesional</span>
                                            <span class="bg-gray-50 text-gray-500 text-[10px] font-bold px-2 py-0.5 rounded-full border border-gray-100">Multi Halaman</span>
                                        </div>
                                        <button type="button" @click="isModalOpen = true; modalImage = '{{ asset('images/template_company.webp') }}'; modalTitle = 'Template Perusahaan / CV / PT'"
                                                class="flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors cursor-pointer">
                                            Preview <i class='bx bx-expand-alt text-sm'></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 3: Toko Online -->
                            <div x-show="activeFilter === 'all' || activeFilter === 'ecommerce'"
                                 class="flex-none w-[86%] sm:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-0.85rem)] snap-center sm:snap-start bg-white rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-xl transition-all overflow-hidden group/card">
                                <div class="jw-browser-bar justify-between">
                                    <div class="flex items-center gap-1"><span class="jw-dot bg-rose-400"></span><span class="jw-dot bg-amber-400"></span><span class="jw-dot bg-emerald-400"></span></div>
                                    <span class="text-[10px] text-gray-400 font-medium">store.lktech.online</span>
                                    <span class="bg-emerald-600 text-white text-[9px] font-black px-2 py-0.5 rounded-full uppercase">Toko Online</span>
                                </div>
                                <div class="relative overflow-hidden h-48 bg-emerald-50">
                                    <img src="{{ asset('images/template_ecommerce.webp') }}" alt="Template Toko Online" loading="lazy"
                                         @click="isModalOpen = true; modalImage = '{{ asset('images/template_ecommerce.webp') }}'; modalTitle = 'Template Toko Online / E-Commerce'"
                                         class="w-full h-full object-cover object-top group-hover/card:scale-105 transition-transform duration-500 cursor-zoom-in">
                                </div>
                                <div class="p-5">
                                    <h3 class="text-base font-bold text-gray-900 font-montserrat mb-1">Template Toko Online / E-Commerce</h3>
                                    <p class="text-xs text-gray-500 leading-relaxed mb-4">Platform jual beli mandiri dengan katalog produk, keranjang belanja, dan sistem pembayaran otomatis.</p>
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex gap-1.5 flex-wrap">
                                            <span class="bg-emerald-50 text-emerald-600 text-[10px] font-bold px-2 py-0.5 rounded-full border border-emerald-100">E-Commerce</span>
                                            <span class="bg-gray-50 text-gray-500 text-[10px] font-bold px-2 py-0.5 rounded-full border border-gray-100">Full Fitur</span>
                                        </div>
                                        <button type="button" @click="isModalOpen = true; modalImage = '{{ asset('images/template_ecommerce.webp') }}'; modalTitle = 'Template Toko Online / E-Commerce'"
                                                class="flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors cursor-pointer">
                                            Preview <i class='bx bx-expand-alt text-sm'></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 4: Portofolio -->
                            <div x-show="activeFilter === 'all' || activeFilter === 'portofolio'"
                                 class="flex-none w-[86%] sm:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-0.85rem)] snap-center sm:snap-start bg-white rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-xl transition-all overflow-hidden group/card">
                                <div class="jw-browser-bar justify-between">
                                    <div class="flex items-center gap-1"><span class="jw-dot bg-rose-400"></span><span class="jw-dot bg-amber-400"></span><span class="jw-dot bg-emerald-400"></span></div>
                                    <span class="text-[10px] text-gray-400 font-medium">studio.lktech.online</span>
                                    <span class="bg-purple-600 text-white text-[9px] font-black px-2 py-0.5 rounded-full uppercase">Portofolio</span>
                                </div>
                                <div class="relative overflow-hidden h-48 bg-purple-50">
                                    <img src="{{ asset('images/template_portfolio.webp') }}" alt="Template Portofolio" loading="lazy"
                                         @click="isModalOpen = true; modalImage = '{{ asset('images/template_portfolio.webp') }}'; modalTitle = 'Template Portofolio / Jasa Kreatif'"
                                         class="w-full h-full object-cover object-top group-hover/card:scale-105 transition-transform duration-500 cursor-zoom-in">
                                </div>
                                <div class="p-5">
                                    <h3 class="text-base font-bold text-gray-900 font-montserrat mb-1">Template Portofolio / Jasa Kreatif</h3>
                                    <p class="text-xs text-gray-500 leading-relaxed mb-4">Ideal untuk fotografer, desainer, freelancer, atau agensi kreatif yang ingin pamerkan karya terbaik mereka.</p>
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex gap-1.5 flex-wrap">
                                            <span class="bg-purple-50 text-purple-600 text-[10px] font-bold px-2 py-0.5 rounded-full border border-purple-100">Kreatif</span>
                                            <span class="bg-gray-50 text-gray-500 text-[10px] font-bold px-2 py-0.5 rounded-full border border-gray-100">Galeri</span>
                                        </div>
                                        <button type="button" @click="isModalOpen = true; modalImage = '{{ asset('images/template_portfolio.webp') }}'; modalTitle = 'Template Portofolio / Jasa Kreatif'"
                                                class="flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors cursor-pointer">
                                            Preview <i class='bx bx-expand-alt text-sm'></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 5: Landing Page -->
                            <div x-show="activeFilter === 'all' || activeFilter === 'landing'"
                                 class="flex-none w-[86%] sm:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-0.85rem)] snap-center sm:snap-start bg-white rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-xl transition-all overflow-hidden group/card">
                                <div class="jw-browser-bar justify-between">
                                    <div class="flex items-center gap-1"><span class="jw-dot bg-rose-400"></span><span class="jw-dot bg-amber-400"></span><span class="jw-dot bg-emerald-400"></span></div>
                                    <span class="text-[10px] text-gray-400 font-medium">promo.lktech.online</span>
                                    <span class="bg-sky-500 text-white text-[9px] font-black px-2 py-0.5 rounded-full uppercase">Landing Page</span>
                                </div>
                                <div class="relative overflow-hidden h-48 bg-sky-50">
                                    <img src="{{ asset('images/template_landingpage.webp') }}" alt="Template Landing Page" loading="lazy"
                                         @click="isModalOpen = true; modalImage = '{{ asset('images/template_landingpage.webp') }}'; modalTitle = 'Template Landing Page Promosi'"
                                         class="w-full h-full object-cover object-top group-hover/card:scale-105 transition-transform duration-500 cursor-zoom-in">
                                </div>
                                <div class="p-5">
                                    <h3 class="text-base font-bold text-gray-900 font-montserrat mb-1">Template Landing Page Promosi</h3>
                                    <p class="text-xs text-gray-500 leading-relaxed mb-4">Dirancang untuk konversi tinggi. Cocok untuk promosi produk, event, atau layanan dengan satu halaman yang persuasif.</p>
                                    <div class="flex items-center justify-between gap-2">
                                        <div class="flex gap-1.5 flex-wrap">
                                            <span class="bg-sky-50 text-sky-600 text-[10px] font-bold px-2 py-0.5 rounded-full border border-sky-100">Promosi</span>
                                            <span class="bg-gray-50 text-gray-500 text-[10px] font-bold px-2 py-0.5 rounded-full border border-gray-100">1 Halaman</span>
                                        </div>
                                        <button type="button" @click="isModalOpen = true; modalImage = '{{ asset('images/template_landingpage.webp') }}'; modalTitle = 'Template Landing Page Promosi'"
                                                class="flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-blue-700 transition-colors cursor-pointer">
                                            Preview <i class='bx bx-expand-alt text-sm'></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                    </div>

                    <!-- Next Button -->
                    <button type="button" @click="scrollNext()" aria-label="Geser template ke kanan"
                        class="flex absolute right-1 sm:right-0 top-1/2 -translate-y-1/2 sm:translate-x-4 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white/95 border border-gray-200 shadow-lg items-center justify-center text-gray-700 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all cursor-pointer">
                        <i class='bx bx-chevron-right text-2xl'></i>
                    </button>
                </div>

                <!-- CTA -->
                <div class="text-center mt-6">
                    <p class="text-sm text-gray-500 mb-3">Tidak menemukan template yang cocok? Kami bisa membuat desain custom dari nol!</p>
                    <a href="https://wa.me/628567354046?text=Halo%20LKTech,%20saya%20ingin%20konsultasi%20desain%20website%20custom." target="_blank"
                       class="jw-btn-primary">
                        <i class='bx bxl-whatsapp text-xl'></i> Konsultasi Desain Custom
                    </a>
                </div>
            </div>

            <!-- Modal Lightbox -->
            <div x-show="isModalOpen" style="display: none;" 
                 class="fixed inset-0 z-50 flex flex-col items-center justify-start bg-black/80 backdrop-blur-sm p-4 sm:p-6 overflow-y-auto" 
                 @click.self="isModalOpen = false" 
                 @keydown.escape.window="isModalOpen = false"
                 x-transition.opacity.duration.300ms>
                <div class="w-full max-w-5xl flex items-center justify-between bg-white/95 rounded-t-xl px-4 py-2.5 mt-4 border-b border-gray-200" @click.stop>
                    <span class="font-bold text-sm text-gray-900" x-text="modalTitle"></span>
                    <div class="flex items-center gap-2">
                        <a :href="'https://wa.me/628567354046?text=' + encodeURIComponent('Halo LKTech, saya tertarik memesan ' + modalTitle)"
                           target="_blank"
                           class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg inline-flex items-center gap-1">
                            <i class='bx bxl-whatsapp text-base'></i> Pesan Desain Ini
                        </a>
                        <button type="button" @click="isModalOpen = false" class="text-gray-500 hover:text-gray-900 rounded-lg p-1 cursor-pointer">
                            <i class='bx bx-x text-2xl'></i>
                        </button>
                    </div>
                </div>
                <img :src="modalImage" :alt="modalTitle" class="max-w-full lg:max-w-5xl w-full h-auto shadow-2xl mb-8 rounded-b-xl bg-white" @click.stop>
            </div>
        </div>

        <!-- Packages Grid -->
        <div id="paket" class="jw-pricing-section pt-12 pb-16">
            <div class="jw-pricing-dots hidden md:block"></div>
            <div class="jw-pricing-grid-bg hidden md:block"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-10 md:mb-12">
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 font-montserrat mb-2.5 tracking-tight">Pilihan Paket Harga</h2>
                    <p class="text-xs sm:text-sm text-gray-500 max-w-xl mx-auto px-2">Solusi tepat untuk segala skala bisnis. Harga transparan tanpa biaya tersembunyi.</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-7 lg:gap-8 items-stretch">
                    
                    @forelse($packages as $package)
                    @php
                        $isFeatured = str_contains(strtolower($package->badge ?? ''), 'populer') || $loop->index === 1;
                        $badgeLabel = !empty($package->badge)
                            ? $package->badge
                            : ($loop->index === 0 ? 'Pilihan UMKM' : ($isFeatured ? 'Paling Populer' : 'Bisnis Online'));

                        $btnText = 'Pilih Paket Starter';
                        if ($loop->index === 1) {
                            $btnText = 'Pilih Paket Populer';
                        } elseif ($loop->index === 2) {
                            $btnText = 'Konsultasi Paket E-Commerce';
                        }
                    @endphp
                    <!-- Card: {{ $package->nama_paket }} -->
                    <div class="jw-price-card {{ $isFeatured ? 'jw-price-card-featured' : '' }} group">
                        @if(!empty($badgeLabel))
                        <div class="jw-price-badge">
                            {{ $badgeLabel }}
                        </div>
                        @endif
                        
                        <div class="flex-grow relative z-10 text-center">
                            <h3 class="{{ $isFeatured ? 'text-xl font-extrabold text-white' : 'text-lg font-extrabold text-slate-900' }} mb-3 font-montserrat leading-snug md:min-h-[3.25rem]">
                                {{ $package->nama_paket }}
                            </h3>
                            <p class="text-xs leading-relaxed text-left md:min-h-[3.75rem]" style="color: {{ $isFeatured ? '#cbd5e1' : '#475569' }};">
                                {{ $package->deskripsi_singkat ?? 'Paket Website' }}
                            </p>
                            
                            <div class="mt-5 mb-7 flex items-baseline justify-center gap-1.5">
                                <span class="text-sm font-semibold" style="color: {{ $isFeatured ? '#bae6fd' : '#475569' }};">Rp</span>
                                <span class="text-4xl font-black tracking-tight {{ $isFeatured ? 'text-white jw-price-amount-featured' : 'text-slate-900' }}">
                                    {{ number_format($package->harga_mulai, 0, ',', '.') }}
                                </span>
                            </div>
                            
                            <ul class="space-y-3 mb-7 text-xs text-left {{ $isFeatured ? 'font-medium' : 'font-medium' }}">
                                @if($package->fitur_list)
                                    @foreach(explode("\n", $package->fitur_list) as $fitur)
                                        @if(trim($fitur))
                                        <li class="flex items-start gap-2.5">
                                            <i class='bx bxs-check-circle text-lg shrink-0 mt-0.5' style="color: {{ $isFeatured ? '#22d3ee' : '#2563eb' }};"></i>
                                            <span class="leading-relaxed" style="color: {{ $isFeatured ? '#e2e8f0' : '#334155' }};">{{ trim($fitur) }}</span>
                                        </li>
                                        @endif
                                    @endforeach
                                @endif
                            </ul>
                        </div>

                        <div class="mt-auto pt-5 relative z-10" style="border-top: 1px solid {{ $isFeatured ? 'rgba(255,255,255,0.14)' : '#e2e8f0' }};">
                            @php
                                $waText = urlencode("Halo LKtech, saya ingin konsultasi mengenai Jasa Pembuatan Website (".$package->nama_paket.").");
                            @endphp
                            <a href="https://wa.me/628567354046?text={{ $waText }}" target="_blank"
                               class="jw-price-btn {{ $isFeatured ? 'jw-price-btn-featured' : '' }}">
                                {{ $btnText }}
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-1 md:col-span-3 text-center py-12 text-gray-500">
                        <i class='bx bx-info-circle text-4xl mb-3 text-gray-400'></i>
                        <p>Paket Jasa Website belum tersedia saat ini. Silakan hubungi kami untuk informasi lebih lanjut.</p>
                    </div>
                    @endforelse

                </div>
            </div>
        </div>

        <!-- Alur Kerja (Workflow) -->
        <div class="bg-white pt-10 pb-12 relative overflow-hidden">
            <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMSIgY3k9IjEiIHI9IjEiIGZpbGw9IiNFMkU4RjAiLz48L3N2Zz4=')] opacity-50"></div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center mb-8 md:mb-10">
                    <span class="text-brand-600 font-bold tracking-wider uppercase text-[10px] mb-2 inline-block bg-brand-50 px-3 py-1 rounded-full border border-brand-100">Step By Step</span>
                    <h2 class="text-xl sm:text-2xl md:text-3xl font-black text-gray-900 font-montserrat mb-2 md:mb-3 tracking-tight">Alur Kerja Kami</h2>
                    <p class="text-[11px] sm:text-sm text-gray-500 max-w-xl mx-auto px-2">Proses yang terstruktur untuk memastikan hasil akhir yang memuaskan dan sesuai ekspektasi.</p>
                </div>
                
                <style>
                    .snake-h { background: repeating-linear-gradient(90deg, #93c5fd 0px, #93c5fd 8px, transparent 8px, transparent 16px); animation: snake-h-anim 1s linear infinite; }
                    .snake-h-rev { background: repeating-linear-gradient(270deg, #93c5fd 0px, #93c5fd 8px, transparent 8px, transparent 16px); animation: snake-h-rev-anim 1s linear infinite; }
                    .snake-v { background: repeating-linear-gradient(180deg, #93c5fd 0px, #93c5fd 8px, transparent 8px, transparent 16px); animation: snake-v-anim 1s linear infinite; }
                    @keyframes snake-h-anim { from { background-position: 0 0; } to { background-position: 16px 0; } }
                    @keyframes snake-h-rev-anim { from { background-position: 0 0; } to { background-position: -16px 0; } }
                    @keyframes snake-v-anim { from { background-position: 0 0; } to { background-position: 0 16px; } }
                </style>

                <div class="grid grid-cols-3 md:grid-cols-5 gap-y-8 md:gap-y-4 gap-x-2 md:gap-x-4 text-center relative px-2 sm:px-0">
                    
                    <!-- Connecting Line Desktop (Single continuous line) -->
                    <div class="hidden md:block absolute top-[38px] left-[10%] right-[10%] h-[4px] snake-h z-0"></div>

                    <!-- Step 1 -->
                    <div class="relative z-10 flex flex-col items-center text-center group col-start-1 row-start-1 md:col-auto md:row-auto">
                        <!-- Connecting Line Mobile -->
                        <div class="absolute top-[22px] left-1/2 w-1/2 h-[3px] snake-h z-0 md:hidden"></div>
                        
                        <div class="relative z-10 w-12 h-12 md:w-20 md:h-20 shrink-0 mx-auto bg-white border-[3px] md:border-4 border-brand-100 text-brand-600 rounded-full flex items-center justify-center text-lg md:text-3xl font-black shadow-sm mb-2 md:mb-4 group-hover:bg-brand-600 group-hover:text-white group-hover:border-brand-600 transition-all duration-300 group-hover:scale-110">
                            1
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-[11px] md:text-base leading-tight mb-1 md:mb-2">Konsultasi</h4>
                            <p class="text-[9px] md:text-xs text-gray-500 px-0.5 md:px-2 leading-tight md:leading-relaxed">Diskusi konsep & fitur.</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative z-10 flex flex-col items-center text-center group col-start-2 row-start-1 md:col-auto md:row-auto">
                        <!-- Connecting Line Mobile -->
                        <div class="absolute top-[22px] left-0 w-full h-[3px] snake-h z-0 md:hidden"></div>

                        <div class="relative z-10 w-12 h-12 md:w-20 md:h-20 shrink-0 mx-auto bg-white border-[3px] md:border-4 border-brand-100 text-brand-600 rounded-full flex items-center justify-center text-lg md:text-3xl font-black shadow-sm mb-2 md:mb-4 group-hover:bg-brand-600 group-hover:text-white group-hover:border-brand-600 transition-all duration-300 group-hover:scale-110">
                            2
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-[11px] md:text-base leading-tight mb-1 md:mb-2">Desain UI/UX</h4>
                            <p class="text-[9px] md:text-xs text-gray-500 px-0.5 md:px-2 leading-tight md:leading-relaxed">Pembuatan mockup.</p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative z-10 flex flex-col items-center text-center group col-start-3 row-start-1 md:col-auto md:row-auto">
                        <!-- Connecting Line Mobile -->
                        <div class="absolute top-[22px] left-0 w-1/2 h-[3px] snake-h z-0 md:hidden"></div>
                        <!-- Drop down line to Row 2 (Step 4) -->
                        <div class="absolute top-[22px] left-[calc(50%-1.5px)] w-[3px] h-[calc(100%+32px)] snake-v z-0 md:hidden"></div>

                        <div class="relative z-10 w-12 h-12 md:w-20 md:h-20 shrink-0 mx-auto bg-white border-[3px] md:border-4 border-brand-100 text-brand-600 rounded-full flex items-center justify-center text-lg md:text-3xl font-black shadow-sm mb-2 md:mb-4 group-hover:bg-brand-600 group-hover:text-white group-hover:border-brand-600 transition-all duration-300 group-hover:scale-110">
                            3
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-[11px] md:text-base leading-tight mb-1 md:mb-2">Development</h4>
                            <p class="text-[9px] md:text-xs text-gray-500 px-0.5 md:px-2 leading-tight md:leading-relaxed">Coding rapi & cepat.</p>
                        </div>
                    </div>

                    <!-- Step 4 (Moves to Left on Mobile) -->
                    <div class="relative z-10 flex flex-col items-center text-center group col-start-3 row-start-2 md:col-auto md:row-auto">
                        <!-- Connecting Line Mobile (Flows Right to Left) -->
                        <div class="absolute top-[22px] left-0 w-1/2 h-[3px] snake-h-rev z-0 md:hidden"></div>

                        <div class="relative z-10 w-12 h-12 md:w-20 md:h-20 shrink-0 mx-auto bg-white border-[3px] md:border-4 border-brand-100 text-brand-600 rounded-full flex items-center justify-center text-lg md:text-3xl font-black shadow-sm mb-2 md:mb-4 group-hover:bg-brand-600 group-hover:text-white group-hover:border-brand-600 transition-all duration-300 group-hover:scale-110">
                            4
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-[11px] md:text-base leading-tight mb-1 md:mb-2">Revisi</h4>
                            <p class="text-[9px] md:text-xs text-gray-500 px-0.5 md:px-2 leading-tight md:leading-relaxed">Penyempurnaan akhir.</p>
                        </div>
                    </div>

                    <!-- Step 5 (Ends at Center on Mobile) -->
                    <div class="relative z-10 flex flex-col items-center text-center group col-start-2 row-start-2 md:col-auto md:row-auto">
                        <!-- Connecting Line Mobile (Receives from Right) -->
                        <div class="absolute top-[22px] right-0 w-1/2 h-[3px] snake-h-rev z-0 md:hidden"></div>

                        <div class="relative z-10 w-12 h-12 md:w-20 md:h-20 shrink-0 mx-auto bg-emerald-500 border-[3px] md:border-4 border-emerald-100 text-white rounded-full flex items-center justify-center text-lg md:text-3xl font-black shadow-[0_0_15px_rgba(16,185,129,0.4)] mb-2 md:mb-4 group-hover:scale-110 transition-all duration-300">
                            <i class='bx bx-check'></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-emerald-600 text-[11px] md:text-base leading-tight mb-1 md:mb-2">Rilis & Panduan</h4>
                            <p class="text-[9px] md:text-xs text-gray-500 px-0.5 md:px-2 leading-tight md:leading-relaxed">Website siap pakai.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <section class="bg-white py-6 md:py-8 px-4 sm:px-6 lg:px-8">
            <div class="max-w-5xl mx-auto jw-cta-card rounded-2xl px-5 py-6 md:px-9 md:py-7 relative overflow-hidden">
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-5 text-center md:text-left">
                    <div class="max-w-2xl">
                        <h2 class="text-lg sm:text-xl md:text-2xl font-black text-slate-900 font-montserrat mb-1.5 tracking-tight leading-snug">
                            Siap Membawa Bisnis Anda
                            <span class="bg-gradient-to-r from-blue-600 via-cyan-500 to-teal-500 bg-clip-text text-transparent">ke Level Selanjutnya?</span>
                        </h2>
                        <p class="text-slate-600 text-xs md:text-sm leading-relaxed">
                            Jangan biarkan kompetitor mendahului Anda. Mari ciptakan website profesional yang meningkatkan kredibilitas dan penjualan hari ini juga!
                        </p>
                    </div>
                    <a href="https://wa.me/628567354046?text=Halo%20LKtech,%20saya%20ingin%20konsultasi%20mengenai%20Jasa%20Pembuatan%20Website."
                       target="_blank"
                       class="jw-btn-primary shrink-0 whitespace-nowrap !px-6 !py-3 text-sm">
                        <i class='bx bxl-whatsapp text-lg'></i>
                        <span>Hubungi Tim Kami</span>
                    </a>
                </div>
            </div>
        </section>
    </main>



    <!-- Footer -->
    <x-footer />

    <!-- Mobile Bottom Navigation -->
    <x-mobile-bottom-nav />

</body>
</html>
