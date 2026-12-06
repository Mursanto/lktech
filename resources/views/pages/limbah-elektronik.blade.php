<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bintang – Jual Beli Limbah Elektronik &amp; Scrap PC/Laptop | LKTech</title>
    <x-seo-meta
        title="Bintang – Jual Beli Limbah Elektronik &amp; Scrap PC/Laptop | Mitra LKTech"
        description="Bintang Scrap (Mitra resmi LKTech Tanah Sereal Bogor) – Layanan jual beli limbah elektronik, scrap PC/Laptop, motherboard bekas, PCB, RAM, CPU rusak, casing server &amp; baterai."
        keywords="jual limbah elektronik bogor, pengepul e-waste bogor, jual scrap pc laptop bekas, jual motherboard pcb rusak, bintang scrap LKTech"
        serviceName="Bintang Scrap – Limbah Elektronik"
        :image="asset('images/logo-bintang-v2.webp')"
        :canonical="route('limbah-elektronik')"
        :breadcrumbs="[['name' => 'Beranda', 'url' => url('/')], ['name' => 'Limbah Elektronik', 'url' => route('limbah-elektronik')]]"
    />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@700;800;900&family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
        
    <style>
        body { font-family: 'Inter', sans-serif; }

        .hero-bintang {
            background:
                radial-gradient(circle at 78% 48%, rgba(16, 185, 129, 0.24) 0%, rgba(6, 95, 70, 0.14) 32%, transparent 62%),
                linear-gradient(125deg, #02140c 0%, #053827 36%, #065f46 68%, #043929 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-bintang::before {
            content: '';
            position: absolute; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='240' viewBox='0 0 240 240'%3E%3Cpolygon points='0,0 120,40 80,140' fill='%2310b981' fill-opacity='0.045'/%3E%3Cpolygon points='120,40 240,0 200,120' fill='%2334d399' fill-opacity='0.035'/%3E%3Cpolygon points='80,140 200,120 140,240' fill='%23059669' fill-opacity='0.05'/%3E%3Cpolygon points='0,180 80,140 60,240' fill='%23ffffff' fill-opacity='0.02'/%3E%3C/svg%3E");
            background-size: 280px 280px;
            pointer-events: none;
        }
        .mitra-card-stage {
            position: relative;
            width: 100%;
            max-width: 340px;
            padding: 12px;
        }
        .mitra-circuit-bg {
            position: absolute;
            inset: -26px -34px;
            width: calc(100% + 68px);
            height: calc(100% + 52px);
            pointer-events: none;
            opacity: 0.9;
        }
        .mitra-glass-card {
            position: relative;
            z-index: 2;
            border-radius: 18px;
            padding: 18px 20px 16px;
            background: linear-gradient(145deg, rgba(12, 48, 38, 0.78) 0%, rgba(5, 25, 22, 0.9) 100%);
            border: 1px solid rgba(110, 231, 183, 0.34);
            box-shadow:
                0 22px 48px -12px rgba(0, 0, 0, 0.65),
                0 0 36px rgba(16, 185, 129, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(14px);
        }
        .mitra-tile-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin: 14px 0 12px;
        }
        .mitra-tile {
            aspect-ratio: 1 / 1;
            border-radius: 12px;
            background: linear-gradient(160deg, rgba(6, 78, 59, 0.55), rgba(3, 27, 23, 0.85));
            border: 1px solid rgba(110, 231, 183, 0.22);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08), 0 6px 14px rgba(0, 0, 0, 0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }
        .mitra-tile:hover {
            transform: translateY(-2px);
            border-color: rgba(52, 211, 153, 0.55);
        }

        .ewaste-section {
            background: radial-gradient(circle at 50% 0%, #0f2532 0%, #0b1220 55%, #070b14 100%);
        }
        .ewaste-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 14px;
        }
        @media (min-width: 640px) {
            .ewaste-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1024px) {
            .ewaste-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }
        }
        .ewaste-type-card {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            min-height: 86px;
            padding: 12px 12px 12px 14px;
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(18, 34, 48, 0.92) 0%, rgba(11, 33, 35, 0.78) 60%, rgba(10, 56, 44, 0.52) 100%);
            border: 1px solid rgba(52, 211, 153, 0.22);
            box-shadow: 0 10px 26px -14px rgba(0, 0, 0, 0.75), inset 0 1px 0 rgba(255, 255, 255, 0.06);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease, box-shadow 0.25s ease;
        }
        .ewaste-type-card:hover {
            transform: translateY(-3px);
            border-color: rgba(52, 211, 153, 0.55);
            box-shadow: 0 14px 32px -12px rgba(16, 185, 129, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }
        .ewaste-card-left {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
            flex: 1;
            position: relative;
            z-index: 2;
        }
        .ewaste-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: linear-gradient(145deg, rgba(16, 48, 52, 0.9), rgba(15, 23, 42, 0.9));
            border: 1px solid rgba(52, 211, 153, 0.24);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }
        .ewaste-iso-art {
            width: 82px;
            height: 62px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.45));
        }
        .ewaste-other-banner {
            margin-top: 18px;
            border-radius: 14px;
            padding: 14px 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            background: linear-gradient(90deg, rgba(6, 78, 59, 0.44) 0%, rgba(10, 44, 46, 0.52) 100%);
            border: 1px solid rgba(52, 211, 153, 0.34);
            box-shadow: 0 10px 28px -16px rgba(16, 185, 129, 0.35);
        }

        .glow-emerald { box-shadow: 0 0 22px rgba(16,185,129,0.4), 0 4px 15px rgba(16,185,129,0.2); }
        @keyframes pulseBadge { 0%,100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @keyframes floatUp { 0%,100% { transform: translateY(0px); } 50% { transform: translateY(-5px); } }
        .float-anim { animation: floatUp 4.5s ease-in-out infinite; }
        .gallery-img-wrap { overflow: hidden; border-radius: 0.75rem; position: relative; }
        .gallery-img-wrap img { transition: transform 0.4s ease; width: 100%; height: 100%; object-fit: cover; }
        .gallery-img-wrap:hover img { transform: scale(1.07); }
        .gallery-img-wrap .overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(4,120,87,0.65) 0%, transparent 60%);
            opacity: 0; transition: opacity 0.3s ease;
            display: flex; align-items: flex-end; padding: 8px;
        }
        .gallery-img-wrap:hover .overlay { opacity: 1; }
        @keyframes ctaPulse { 0%,100% { box-shadow: 0 0 0 0 rgba(16,185,129,0.45); } 50% { box-shadow: 0 0 0 10px rgba(16,185,129,0); } }
        .cta-pulse { animation: ctaPulse 2.5s ease-in-out infinite; }
        .divider-emerald { background: linear-gradient(90deg, transparent, #10b981, transparent); height: 2px; }
        .lightbox-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.92); z-index: 9999; display: flex; align-items: center; justify-content: center; }
        .lightbox-img { max-width: 90vw; max-height: 88vh; object-fit: contain; border-radius: 8px; box-shadow: 0 0 60px rgba(52,211,153,0.3); }
    </style>
</head>
<body class="bg-gray-950 text-white antialiased">

    @include('components.navbar')

    {{-- ── HERO SECTION ── --}}
    <section class="hero-bintang flex items-center py-6 lg:py-8 px-4 relative">
        <div class="max-w-6xl mx-auto w-full relative z-10">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-8 lg:gap-12">

                {{-- LEFT: Text --}}
                <div class="flex-1 min-w-0 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 mb-3 px-3 py-1 rounded-full" style="background:rgba(6,78,59,0.55);border:1px solid rgba(52,211,153,0.42);">
                        <span class="w-1.5 h-1.5 rounded-full" style="background:#34d399;animation:pulseBadge 2s infinite;"></span>
                        <span class="text-[10px] font-bold tracking-wider uppercase" style="color:#6ee7b7;">Layanan Mitra LKTech Indonesia</span>
                    </div>

                    <h1 class="font-outfit font-black text-2xl sm:text-3xl lg:text-4xl leading-tight mb-3">
                        <span class="text-white">Bintang &ndash; </span><span style="color:#34d399;">Jual Beli Limbah</span><br>
                        <span style="color:#34d399;">Elektronik &amp; Scrap</span>
                        <span class="text-white font-bold"> PC/Laptop</span>
                    </h1>

                    <p class="text-xs sm:text-sm leading-relaxed mb-5 max-w-xl mx-auto lg:mx-0" style="color:#d1d5db;">
                        Kami menerima <strong style="color:#6ee7b7;">semua jenis limbah elektronik</strong> dan komponen PC/Laptop bekas.
                        Proses cepat, harga kompetitif, dan ramah lingkungan.
                    </p>

                    <div class="flex flex-row items-center justify-center lg:justify-start gap-2.5 flex-wrap">
                        <a href="https://wa.me/628567354046?text=Halo%20Bintang%2C%20saya%20ingin%20bertanya%20tentang%20layanan%20jual%20beli%20limbah%20elektronik"
                           target="_blank"
                           class="cta-pulse inline-flex items-center gap-2 font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition-all duration-200 text-white whitespace-nowrap"
                           style="background:linear-gradient(135deg,#10b981,#059669);border:1px solid rgba(110,231,183,0.45);">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Hubungi Mitra via WA
                        </a>
                        <a href="#gallery"
                           class="inline-flex items-center gap-2 font-semibold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition-all duration-200 text-white whitespace-nowrap"
                           style="background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.22);backdrop-filter:blur(6px);">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Lihat Galeri
                        </a>
                    </div>
                </div>

                {{-- RIGHT: Glassmorphic Mitra Bintang Card with Circuit Network --}}
                <div class="mitra-card-stage mx-auto lg:mx-0">
                    <svg class="mitra-circuit-bg" viewBox="0 0 420 260" fill="none" aria-hidden="true">
                        <path d="M20 70 H90 L110 90 H145" stroke="#34d399" stroke-opacity="0.45" stroke-width="1.5"/>
                        <path d="M10 130 H125" stroke="#34d399" stroke-opacity="0.35" stroke-width="1.5"/>
                        <path d="M35 190 H88 L108 170 H140" stroke="#6ee7b7" stroke-opacity="0.4" stroke-width="1.5"/>
                        <path d="M275 82 H330 L352 60 H405" stroke="#34d399" stroke-opacity="0.45" stroke-width="1.5"/>
                        <path d="M285 132 H395" stroke="#34d399" stroke-opacity="0.4" stroke-width="1.5"/>
                        <path d="M275 182 H325 L348 205 H402" stroke="#6ee7b7" stroke-opacity="0.4" stroke-width="1.5"/>
                        <path d="M165 18 V45 L180 60" stroke="#34d399" stroke-opacity="0.35" stroke-width="1.3"/>
                        <path d="M255 18 V45 L240 60" stroke="#34d399" stroke-opacity="0.35" stroke-width="1.3"/>
                        <path d="M175 242 V215 L190 200" stroke="#34d399" stroke-opacity="0.35" stroke-width="1.3"/>
                        <path d="M250 242 V215 L235 200" stroke="#34d399" stroke-opacity="0.35" stroke-width="1.3"/>
                        <circle cx="20" cy="70" r="3" fill="#34d399"/>
                        <circle cx="10" cy="130" r="2.5" fill="#6ee7b7"/>
                        <circle cx="35" cy="190" r="3" fill="#34d399"/>
                        <circle cx="405" cy="60" r="3" fill="#34d399"/>
                        <circle cx="395" cy="132" r="3.5" fill="#6ee7b7"/>
                        <circle cx="402" cy="205" r="3" fill="#34d399"/>
                        <circle cx="165" cy="18" r="2.5" fill="#fbbf24" fill-opacity="0.8"/>
                        <circle cx="255" cy="18" r="2.5" fill="#34d399"/>
                        <circle cx="175" cy="242" r="2.5" fill="#34d399"/>
                        <circle cx="250" cy="242" r="2.5" fill="#fbbf24" fill-opacity="0.8"/>
                    </svg>

                    <div class="mitra-glass-card float-anim">
                        <div class="flex items-center justify-center gap-2.5">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background:rgba(6,78,59,0.85);border:1.5px solid #fbbf24;box-shadow:0 0 12px rgba(251,191,36,0.35);">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                    <polygon points="12,2.5 14.9,8.6 21.5,9.5 16.7,14.1 17.9,20.7 12,17.5 6.1,20.7 7.3,14.1 2.5,9.5 9.1,8.6" fill="#fbbf24"/>
                                </svg>
                            </div>
                            <span class="font-outfit font-extrabold text-sm sm:text-base tracking-wider text-white uppercase">Mitra Bintang</span>
                        </div>

                        <div class="mitra-tile-grid">
                            {{-- Tile 1: Recycle --}}
                            <div class="mitra-tile" title="Ramah Lingkungan">
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none">
                                    <path d="M7.5 7.5L10.5 3L13.5 7.5" stroke="#22c55e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M16.5 10.5L20 15.5L15 17.5" stroke="#4ade80" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9.5 17.5L4 15.5L7 10.5" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="12" cy="12.5" r="4.5" stroke="#34d399" stroke-width="1.7" stroke-dasharray="5 3"/>
                                </svg>
                            </div>
                            {{-- Tile 2: PCB / Chip --}}
                            <div class="mitra-tile" title="PCB & Komponen IC">
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none">
                                    <rect x="6" y="6" width="12" height="12" rx="2" fill="#065f46" stroke="#34d399" stroke-width="1.6"/>
                                    <rect x="9" y="9" width="6" height="6" rx="1" fill="#10b981" stroke="#a7f3d0" stroke-width="1"/>
                                    <path d="M9 3V6M12 3V6M15 3V6M9 18V21M12 18V21M15 18V21M3 9H6M3 12H6M3 15H6M18 9H21M18 12H21M18 15H21" stroke="#6ee7b7" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                            </div>
                            {{-- Tile 3: Laptop --}}
                            <div class="mitra-tile" title="Laptop & PC Bekas">
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none">
                                    <rect x="4" y="5" width="16" height="10.5" rx="1.5" fill="#1e293b" stroke="#cbd5e1" stroke-width="1.6"/>
                                    <rect x="6" y="7" width="12" height="6.5" rx="0.6" fill="#0f172a"/>
                                    <path d="M2.5 18H21.5L20 15.5H4L2.5 18Z" fill="#cbd5e1"/>
                                </svg>
                            </div>
                        </div>

                        <p class="text-center text-xs font-semibold tracking-wide" style="color:#d1fae5;">
                            Estimasi &amp; Valuasi Cepat
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ── JENIS LIMBAH SECTION ── --}}
    <section class="ewaste-section py-9 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-6">
                <span class="inline-block text-[10px] font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-2" style="background:rgba(6,78,59,0.45);border:1px solid rgba(52,211,153,0.4);color:#34d399;">Kami Terima</span>
                <h2 class="font-outfit font-black text-xl sm:text-2xl lg:text-3xl text-white">Jenis Limbah <span style="color:#34d399;">yang Diterima</span></h2>
                <p class="text-xs sm:text-sm mt-1.5" style="color:#9ca3af;">Semua komponen elektronik bekas, rusak, atau tidak terpakai kami beli dengan harga wajar.</p>
                <div class="divider-emerald max-w-xs mx-auto mt-3.5 rounded-full"></div>
            </div>

            <div class="ewaste-grid">
                {{-- 1. Motherboard Bekas --}}
                <div class="ewaste-type-card">
                    <div class="ewaste-card-left">
                        <div class="ewaste-icon-box">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="4" width="18" height="13" rx="2" fill="#38bdf8" stroke="#bae6fd" stroke-width="1.2"/>
                                <rect x="5.5" y="6.5" width="13" height="8" rx="0.8" fill="#0284c7"/>
                                <path d="M9 20H15M12 17V20" stroke="#94a3b8" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-sm text-white leading-tight mb-0.5 truncate">Motherboard Bekas</h3>
                            <p class="text-xs leading-tight truncate" style="color:#94a3b8;">Semua merk &amp; generasi</p>
                        </div>
                    </div>
                    <div class="ewaste-iso-art" aria-hidden="true">
                        <svg width="82" height="62" viewBox="0 0 90 68" fill="none">
                            <polygon points="45,8 84,28 45,54 6,34" fill="#065f46" stroke="#34d399" stroke-width="1.4"/>
                            <polygon points="45,54 84,28 84,33 45,59" fill="#064e3b"/>
                            <polygon points="6,34 45,54 45,59 6,39" fill="#043326"/>
                            <polygon points="40,18 58,27 45,36 27,27" fill="#1e293b" stroke="#94a3b8" stroke-width="1"/>
                            <polygon points="41,22 52,28 44,33 33,27" fill="#64748b"/>
                            <line x1="57" y1="36" x2="72" y2="26" stroke="#38bdf8" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="61" y1="39" x2="76" y2="29" stroke="#38bdf8" stroke-width="2.5" stroke-linecap="round"/>
                            <line x1="22" y1="38" x2="38" y2="46" stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="28" cy="24" r="2.2" fill="#34d399"/>
                            <circle cx="65" cy="24" r="2" fill="#cbd5e1"/>
                        </svg>
                    </div>
                </div>

                {{-- 2. PCB / Board --}}
                <div class="ewaste-type-card">
                    <div class="ewaste-card-left">
                        <div class="ewaste-icon-box">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="6" y="7" width="12" height="12" rx="2" fill="#475569" stroke="#94a3b8" stroke-width="1.2"/>
                                <path d="M9 3.5V7M15 3.5V7" stroke="#fbbf24" stroke-width="2" stroke-linecap="round"/>
                                <rect x="9" y="10" width="6" height="5" rx="1" fill="#10b981"/>
                                <path d="M12 19V21.5" stroke="#a855f7" stroke-width="2.4" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-sm text-white leading-tight mb-0.5 truncate">PCB / Board</h3>
                            <p class="text-xs leading-tight truncate" style="color:#94a3b8;">Printed Circuit Board</p>
                        </div>
                    </div>
                    <div class="ewaste-iso-art" aria-hidden="true">
                        <svg width="82" height="62" viewBox="0 0 90 68" fill="none">
                            <polygon points="44,12 82,30 44,50 8,32" fill="#047857" stroke="#6ee7b7" stroke-width="1.2"/>
                            <polygon points="44,20 74,34 44,52 14,38" fill="#065f46" stroke="#34d399" stroke-width="1.2"/>
                            <polygon points="36,26 52,33 44,39 28,32" fill="#0f172a" stroke="#94a3b8" stroke-width="1"/>
                            <path d="M22 33L34 28M52 33L66 39M40 42L56 36" stroke="#fbbf24" stroke-width="1.4" stroke-linecap="round"/>
                            <circle cx="58" cy="28" r="2" fill="#fbbf24"/>
                            <circle cx="30" cy="40" r="2" fill="#34d399"/>
                        </svg>
                    </div>
                </div>

                {{-- 3. RAM / CPU Rusak --}}
                <div class="ewaste-type-card">
                    <div class="ewaste-card-left">
                        <div class="ewaste-icon-box">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="4" y="4" width="16" height="16" rx="2" fill="#4f46e5" stroke="#a5b4fc" stroke-width="1.2"/>
                                <rect x="7" y="4" width="10" height="5.5" rx="0.8" fill="#e2e8f0"/>
                                <rect x="7" y="12.5" width="10" height="6" rx="0.8" fill="#f8fafc"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-sm text-white leading-tight mb-0.5 truncate">RAM / CPU Rusak</h3>
                            <p class="text-xs leading-tight truncate" style="color:#94a3b8;">DDR2, DDR3, DDR4, DDR5</p>
                        </div>
                    </div>
                    <div class="ewaste-iso-art" aria-hidden="true">
                        <svg width="82" height="62" viewBox="0 0 90 68" fill="none">
                            {{-- RAM stick --}}
                            <polygon points="12,18 68,8 74,22 18,32" fill="#065f46" stroke="#34d399" stroke-width="1.2"/>
                            <polygon points="20,18 30,16 32,24 22,26" fill="#0f172a"/>
                            <polygon points="34,15 44,13 46,21 36,23" fill="#0f172a"/>
                            <polygon points="48,13 58,11 60,19 50,21" fill="#0f172a"/>
                            <line x1="20" y1="31" x2="72" y2="21" stroke="#fbbf24" stroke-width="2.2" stroke-dasharray="3 2"/>
                            {{-- CPU chip --}}
                            <polygon points="56,34 80,43 60,57 36,48" fill="#047857" stroke="#6ee7b7" stroke-width="1.2"/>
                            <polygon points="56,38 72,44 60,52 44,46" fill="#cbd5e1" stroke="#94a3b8" stroke-width="0.9"/>
                            <text x="58" y="47" font-family="monospace" font-size="6.5" font-weight="bold" fill="#0f172a" text-anchor="middle">CPU</text>
                        </svg>
                    </div>
                </div>

                {{-- 4. Casing PC --}}
                <div class="ewaste-type-card">
                    <div class="ewaste-card-left">
                        <div class="ewaste-icon-box">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="7" y="3" width="10" height="18" rx="1.8" fill="#334155" stroke="#94a3b8" stroke-width="1.3"/>
                                <line x1="9.5" y1="6.5" x2="14.5" y2="6.5" stroke="#38bdf8" stroke-width="1.4" stroke-linecap="round"/>
                                <line x1="9.5" y1="9.5" x2="14.5" y2="9.5" stroke="#38bdf8" stroke-width="1.4" stroke-linecap="round"/>
                                <circle cx="12" cy="17" r="1.4" fill="#34d399"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-sm text-white leading-tight mb-0.5 truncate">Casing PC</h3>
                            <p class="text-xs leading-tight truncate" style="color:#94a3b8;">ATX, mATX, SFF</p>
                        </div>
                    </div>
                    <div class="ewaste-iso-art" aria-hidden="true">
                        <svg width="82" height="62" viewBox="0 0 90 68" fill="none">
                            <polygon points="34,12 56,5 74,14 52,21" fill="#334155" stroke="#64748b" stroke-width="1"/>
                            <polygon points="34,12 52,21 52,58 34,49" fill="#0f172a" stroke="#475569" stroke-width="1.1"/>
                            <polygon points="52,21 74,14 74,50 52,58" fill="#1e293b" stroke="#34d399" stroke-width="1.1"/>
                            <polygon points="56,24 70,19 70,45 56,50" fill="#0b1324" stroke="#38bdf8" stroke-width="0.9"/>
                            <circle cx="63" cy="30" r="4" stroke="#34d399" stroke-width="1.4"/>
                            <circle cx="63" cy="40" r="3.5" stroke="#38bdf8" stroke-width="1.2"/>
                            <line x1="40" y1="20" x2="40" y2="44" stroke="#34d399" stroke-width="1.5" stroke-opacity="0.7"/>
                        </svg>
                    </div>
                </div>

                {{-- 5. Server Bekas --}}
                <div class="ewaste-type-card">
                    <div class="ewaste-card-left">
                        <div class="ewaste-icon-box">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="9" y="4" width="6" height="4.5" rx="0.8" fill="#cbd5e1"/>
                                <rect x="4" y="13" width="5.5" height="4.5" rx="0.8" fill="#cbd5e1"/>
                                <rect x="14.5" y="13" width="5.5" height="4.5" rx="0.8" fill="#cbd5e1"/>
                                <path d="M12 8.5V11M7 11H17M7 11V13M17 11V13" stroke="#34d399" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-sm text-white leading-tight mb-0.5 truncate">Server Bekas</h3>
                            <p class="text-xs leading-tight truncate" style="color:#94a3b8;">Rack &amp; tower server</p>
                        </div>
                    </div>
                    <div class="ewaste-iso-art" aria-hidden="true">
                        <svg width="82" height="62" viewBox="0 0 90 68" fill="none">
                            <polygon points="24,18 62,8 80,18 42,28" fill="#334155" stroke="#64748b" stroke-width="1"/>
                            <polygon points="24,18 42,28 42,56 24,46" fill="#0f172a" stroke="#475569" stroke-width="1.1"/>
                            <polygon points="42,28 80,18 80,46 42,56" fill="#1e293b" stroke="#34d399" stroke-width="1.1"/>
                            <line x1="46" y1="33" x2="76" y2="25" stroke="#64748b" stroke-width="1.8"/>
                            <line x1="46" y1="39" x2="76" y2="31" stroke="#64748b" stroke-width="1.8"/>
                            <line x1="46" y1="45" x2="76" y2="37" stroke="#64748b" stroke-width="1.8"/>
                            <circle cx="48" cy="32.5" r="1.3" fill="#34d399"/>
                            <circle cx="48" cy="38.5" r="1.3" fill="#38bdf8"/>
                            <circle cx="48" cy="44.5" r="1.3" fill="#34d399"/>
                        </svg>
                    </div>
                </div>

                {{-- 6. Baterai / Adaptor --}}
                <div class="ewaste-type-card">
                    <div class="ewaste-card-left">
                        <div class="ewaste-icon-box">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="9.5" y="3.5" width="5" height="2" rx="0.6" fill="#a7f3d0"/>
                                <rect x="6.5" y="5.5" width="11" height="14.5" rx="2" fill="#10b981" stroke="#6ee7b7" stroke-width="1.2"/>
                                <path d="M12.5 8.5L10 13H12.5L11.5 16.5L14.5 12H12L12.5 8.5Z" fill="#fef08a"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-sm text-white leading-tight mb-0.5 truncate">Baterai / Adaptor</h3>
                            <p class="text-xs leading-tight truncate" style="color:#94a3b8;">Laptop &amp; UPS baterai</p>
                        </div>
                    </div>
                    <div class="ewaste-iso-art" aria-hidden="true">
                        <svg width="82" height="62" viewBox="0 0 90 68" fill="none">
                            {{-- Power brick / UPS battery --}}
                            <polygon points="36,12 68,5 80,14 48,21" fill="#334155" stroke="#64748b" stroke-width="1"/>
                            <polygon points="36,12 48,21 48,48 36,39" fill="#0f172a" stroke="#475569" stroke-width="1.1"/>
                            <polygon points="48,21 80,14 80,41 48,48" fill="#1e293b" stroke="#34d399" stroke-width="1.1"/>
                            <path d="M64 24L59 31H63L61 37L67 29H63L64 24Z" fill="#4ade80"/>
                            {{-- Cylindrical Li-ion cell --}}
                            <polygon points="18,40 44,32 50,42 24,50" fill="#059669" stroke="#6ee7b7" stroke-width="1"/>
                            <circle cx="21" cy="45" r="4.5" fill="#10b981" stroke="#a7f3d0" stroke-width="1"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="ewaste-other-banner">
                <div class="flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="#34d399" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-[200px]">
                    <p class="text-sm font-semibold mb-0.5" style="color:#6ee7b7;">Ada jenis limbah lain?</p>
                    <p class="text-xs" style="color:#cbd5e1;">Hubungi kami terlebih dahulu untuk konfirmasi. Kami terbuka menerima berbagai jenis komponen elektronik bekas lainnya yang tidak tercantum di atas.</p>
                </div>
                <a href="https://wa.me/628567354046?text=Halo%20Bintang%2C%20saya%20ingin%20tanya%20apakah%20kalian%20menerima..."
                   target="_blank"
                   class="flex-shrink-0 text-white text-xs font-bold px-4 py-2 rounded-lg transition-colors whitespace-nowrap"
                   style="background:#10b981;box-shadow:0 4px 12px rgba(16,185,129,0.3);">
                    Tanya Dulu
                </a>
            </div>
        </div>
    </section>

    {{-- ── GALLERY SECTION ── --}}
    <section id="gallery" class="py-7 px-4" style="background:#030712;" x-data="{ lightboxOpen: false, lightboxSrc: '', lightboxCaption: '' }">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-4">
                <span class="inline-block text-[10px] font-bold uppercase tracking-widest px-2.5 py-0.5 rounded-full mb-1.5" style="background:rgba(120,53,15,0.4);border:1px solid rgba(245,158,11,0.4);color:#fbbf24;">Portfolio &amp; Galeri</span>
                <h2 class="font-outfit font-black text-xl sm:text-2xl text-white">Foto <span style="color:#fbbf24;">Limbah Kami</span></h2>
                <p class="text-xs mt-1" style="color:#9ca3af;">Dokumentasi nyata koleksi dan proses jual beli scrap elektronik Bintang.</p>
                <div class="divider-emerald max-w-xs mx-auto mt-3 rounded-full"></div>
            </div>

            {{--
                ======================================================
                GALLERY PHOTO MAPPING — Edit sesuai kebutuhan
                ======================================================
                Format: ['file' => 'nama-file.ext', 'caption' => 'Keterangan']
                Letakkan foto di: public/images/bintang/
                ======================================================
            --}}
            @php
            $galleryPhotos = [
                // wa_224614.jpeg (WA 22.46.14) & wa_224615_1.jpeg (WA 22.46.15 (1)) dihapus
                ['file' => 'scrap1.jfif',      'caption' => 'Koleksi Scrap Elektronik'],
                ['file' => 'scrap2.jfif',      'caption' => 'Koleksi Scrap Elektronik'],
                ['file' => 'scarp3.jfif',      'caption' => 'Komponen PCB Bekas'],
                ['file' => 'scrap4.jfif',      'caption' => 'Scrap Komponen'],
                ['file' => 'scrap5.jpg',       'caption' => 'Limbah Elektronik'],
                ['file' => 'scrap6.jpg',       'caption' => 'Limbah Elektronik'],
                ['file' => 'scrap7.jpg',       'caption' => 'Scrap PC/Laptop'],
                ['file' => 'scrap8.jpg',       'caption' => 'Scrap PC/Laptop'],
                ['file' => 'wa_224615.jpeg',   'caption' => 'Koleksi Limbah'],
                ['file' => 'wa_224615_3.jpeg', 'caption' => 'Koleksi Limbah'],
                ['file' => 'wa_224616.jpeg',   'caption' => 'Koleksi Limbah'],
                ['file' => 'wa_224616_1.jpeg', 'caption' => 'Koleksi Limbah'],
                ['file' => 'wa_224616_2.jpeg', 'caption' => 'Koleksi Limbah'],
                ['file' => 'wa_224616_3.jpeg', 'caption' => 'Koleksi Limbah'],
                ['file' => 'wa_224617.jpeg',   'caption' => 'Koleksi Limbah'],
                ['file' => 'wa_224617_1.jpeg', 'caption' => 'Koleksi Limbah'],
            ];
            @endphp

            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                @foreach($galleryPhotos as $photo)
                <div class="gallery-img-wrap aspect-[4/3] cursor-pointer rounded-lg overflow-hidden group border border-slate-800" style="background:#1f2937;"
                     @click="lightboxOpen = true; lightboxSrc = '{{ asset('images/bintang/' . $photo['file']) }}'; lightboxCaption = '{{ $photo['caption'] }}'">
                    <img src="{{ asset('images/bintang/' . $photo['file']) }}"
                         alt="{{ $photo['caption'] }}"
                         loading="lazy"
                         class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-105"
                         onerror="this.parentElement.style.display='none'">
                    <div class="overlay">
                        <span class="text-white text-xs font-semibold truncate">{{ $photo['caption'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Lightbox --}}
            <div x-show="lightboxOpen"
                 x-cloak
                 x-transition.opacity
                 class="lightbox-overlay"
                 @click.self="lightboxOpen = false"
                 @keydown.escape.window="lightboxOpen = false">
                <div class="relative flex flex-col items-center px-4">
                    <button @click="lightboxOpen = false"
                            class="absolute -top-8 right-0 text-3xl leading-none"
                            style="color:rgba(255,255,255,0.6);">&times;</button>
                    <img :src="lightboxSrc" :alt="lightboxCaption" class="lightbox-img">
                    <p class="text-sm mt-3 text-center" style="color:#d1d5db;" x-text="lightboxCaption"></p>
                </div>
            </div>
        </div>
    </section>

    {{-- ── CARA KERJA SECTION ── --}}
    <section class="py-7 px-4" style="background:#111827;">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-4">
                <span class="inline-block text-[10px] font-bold uppercase tracking-widest px-2.5 py-0.5 rounded-full mb-1.5" style="background:rgba(6,78,59,0.4);border:1px solid rgba(52,211,153,0.4);color:#34d399;">Proses Mudah</span>
                <h2 class="font-outfit font-black text-2xl text-white">Cara <span style="color:#34d399;">Jual Scrap</span> ke Bintang</h2>
                <div class="divider-emerald max-w-xs mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                @php
                $steps = [
                    ['step'=>'01','icon'=>'bx-chat','title'=>'Hubungi via WA','desc'=>'Chat atau telepon nomor mitra Bintang. Jelaskan jenis dan jumlah scrap yang Anda miliki.'],
                    ['step'=>'02','icon'=>'bx-camera','title'=>'Kirim Foto','desc'=>'Foto komponen elektronik dan kirim via WhatsApp. Kami akan memberikan estimasi harga.'],
                    ['step'=>'03','icon'=>'bx-check-shield','title'=>'Deal & Pickup','desc'=>'Setuju harga? Kami atur jadwal pickup langsung ke lokasi Anda atau Anda antar ke tempat kami.'],
                ];
                @endphp
                @foreach($steps as $step)
                <div class="relative rounded-xl p-4 text-center" style="background:rgba(31,41,55,0.5);border:1px solid rgba(55,65,81,0.5);">
                    <div class="inline-flex items-center justify-center w-10 h-10 rounded-full mb-3" style="background:rgba(6,78,59,0.6);border:1px solid rgba(52,211,153,0.4);">
                        <i class="bx {{ $step['icon'] }} text-xl" style="color:#34d399;"></i>
                    </div>
                    <div class="absolute top-3 left-3 font-outfit font-black text-4xl leading-none select-none" style="color:rgba(107,114,128,0.4);">{{ $step['step'] }}</div>
                    <h3 class="font-bold text-sm text-white mb-1">{{ $step['title'] }}</h3>
                    <p class="text-xs leading-relaxed" style="color:#9ca3af;">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ── CTA BOTTOM ── --}}
    <section class="hero-bintang py-6 sm:py-12 px-4 text-center relative overflow-hidden">
        <div class="circuit-line absolute top-[40%] left-0 right-0"></div>
        <div class="max-w-2xl mx-auto relative z-10">
            <div class="float-anim inline-block mb-3 sm:mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 sm:w-14 sm:h-14 mx-auto" viewBox="0 0 60 60">
                    <circle cx="30" cy="30" r="28" fill="rgba(6,95,70,0.5)" stroke="#10b981" stroke-width="1.5"/>
                    <path d="M30,12 A18,18 0 0,1 47.6,27" fill="none" stroke="#fbbf24" stroke-width="3" stroke-linecap="round"/>
                    <polygon points="50,23 49,31 43,27" fill="#fbbf24"/>
                    <path d="M47.6,33 A18,18 0 0,1 12.4,33" fill="none" stroke="#fbbf24" stroke-width="3" stroke-linecap="round"/>
                    <polygon points="9,37 10,29 16,33" fill="#fbbf24"/>
                    <path d="M12.4,27 A18,18 0 0,1 30,12" fill="none" stroke="#fbbf24" stroke-width="3" stroke-linecap="round"/>
                    <polygon points="27,8 33,12 27,16" fill="#fbbf24"/>
                </svg>
            </div>
            <h2 class="font-outfit font-black text-[17px] sm:text-3xl text-white mb-1 sm:mb-2 whitespace-nowrap">
                Siap Jual Limbah <span style="color:#fbbf24;">Elektronik Anda?</span>
            </h2>
            <p class="text-[11px] sm:text-sm mb-4 sm:mb-6 leading-tight" style="color:#d1d5db;">Dapatkan harga terbaik untuk scrap PC, laptop, & komponen elektronik bekas. Proses cepat, transparan, ramah lingkungan.</p>
            <a href="https://wa.me/628567354046?text=Halo%20Bintang%2C%20saya%20mau%20jual%20limbah%20elektronik%20saya"
               target="_blank"
               class="cta-pulse glow-emerald inline-flex items-center gap-1.5 sm:gap-2 text-white font-black text-sm sm:text-base px-5 py-2.5 sm:px-8 sm:py-4 rounded-xl sm:rounded-2xl transition-all duration-200"
               style="background:#10b981;">
                <svg class="w-4 h-4 sm:w-6 sm:h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Hubungi Mitra via WhatsApp
            </a>
        </div>
    </section>

    @include('components.footer')

    <!-- Mobile Bottom Navigation -->
    <x-mobile-bottom-nav />

</body>
</html>
