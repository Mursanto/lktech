<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $settings->nama_toko ?? 'LKTech TN SEREAL' }} — Laptop Bekas Berkualitas Premium Bogor</title>

    <!-- SEO Meta Tags -->
    <meta name="description" content="LKTech TN SEREAL — Jual laptop bekas berkualitas premium dengan garansi software lifetime. Tersedia servis laptop, rakit PC, jasa website, dan WiFi voucher di Bogor.">
    <meta name="keywords" content="laptop bekas bogor, laptop second berkualitas, servis laptop bogor, rakit PC bogor, LKTech, jual laptop murah">
    <meta name="author" content="LKTech TN SEREAL">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url('/') }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:site_name" content="LKTech Indonesia">
    <meta property="og:title" content="{{ $settings->nama_toko ?? 'LKTech TN SEREAL' }} — Laptop Bekas Premium Bogor">
    <meta property="og:description" content="Laptop bekas berkualitas dengan garansi software lifetime. Servis, rakit PC, jasa website, laundry sepatu LKClean, &amp; solusi IT Hijas Indonesia.">
    <meta property="og:image" content="{{ asset('images/LKtech.webp') }}">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $settings->nama_toko ?? 'LKTech TN SEREAL' }} — Laptop Bekas Premium">
    <meta name="twitter:description" content="Laptop bekas berkualitas dengan garansi software lifetime di Bogor.">
    <meta name="twitter:image" content="{{ asset('images/LKtech.webp') }}">

    @php
        $homeSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'ComputerStore',
                    '@id' => url('/') . '#store',
                    'name' => $settings->nama_toko ?? 'LKTech TN SEREAL — LKTech Indonesia',
                    'description' => 'Toko laptop bekas berkualitas bergaransi software lifetime di Bogor, menyediakan service PC & laptop, rakit PC custom, sewa laptop, jasa website, WiFi Starlink, serta layanan mitra LKTech.',
                    'url' => url('/'),
                    'logo' => asset('images/LKtech-sm.webp'),
                    'image' => asset('images/LKtech.webp'),
                    'telephone' => '+628567354046',
                    'email' => 'sales@lktech.online',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Villa Mutiara 1 Sektor 2 BLOK i-18 No. 03, Mekarwangi',
                        'addressLocality' => 'Tanah Sereal, Kota Bogor',
                        'addressRegion' => 'Jawa Barat',
                        'postalCode' => '16168',
                        'addressCountry' => 'ID',
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                            'opens' => '09:00',
                            'closes' => '17:00',
                        ],
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'url' => url('/'),
                    'name' => 'LKTech Indonesia',
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => url('/katalog') . '?search={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($homeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/LKtech-sm.webp') }}">

    <!-- Preload LCP: Navbar Logo (5KB) & Mobile Primary Product Card LCP Image -->
    <link rel="preload" as="image" href="{{ asset('images/LKtech-sm.webp') }}">
    @php
        $firstProductForLcp = isset($products) && $products->isNotEmpty() ? $products->first() : null;
        $lcpResponsive = $firstProductForLcp ? ($firstProductForLcp->responsive_image ?? []) : [];
        $lcp300 = $lcpResponsive['thumb_300'] ?? ($firstProductForLcp ? $firstProductForLcp->display_thumbnail : null);
        $lcp600 = $lcpResponsive['mobile_600'] ?? ($firstProductForLcp ? $firstProductForLcp->display_thumbnail : null);
        $lcp1200 = $lcpResponsive['desktop_1200'] ?? ($firstProductForLcp ? $firstProductForLcp->display_image : null);
    @endphp
    @if($firstProductForLcp && $lcp600)
        <link rel="preload" as="image" href="{{ $lcp600 }}" imagesrcset="{{ $lcp300 }} 300w, {{ $lcp600 }} 600w, {{ $lcp1200 }} 1200w" imagesizes="(max-width: 640px) 45vw, (max-width: 1024px) 30vw, 220px" fetchpriority="high">
    @endif

    <!-- Fonts & Icons (display=swap) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@700;800;900&display=swap">

    <!-- Boxicons (+ font-display:swap override) -->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    <style>
        /* Override font-display untuk Boxicons agar tidak block render */
        @font-face {
            font-family: 'boxicons';
            font-display: swap;
            src: url('https://unpkg.com/boxicons@2.1.4/fonts/boxicons.woff2') format('woff2'),
                 url('https://unpkg.com/boxicons@2.1.4/fonts/boxicons.woff') format('woff');
        }
    </style>

    <!-- CRITICAL ABOVE-THE-FOLD INLINE CSS (FASE 2: Menurunkan FCP) -->
    <style>
        *, ::before, ::after { box-sizing: border-box; border-width: 0; border-style: solid; border-color: #e5e7eb; }
        html { line-height: 1.5; -webkit-text-size-adjust: 100%; font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        body { margin: 0; background-color: #f8fafc; color: #1f2937; }
        header { background-color: #ffffff; border-bottom: 1px solid #e5e7eb; position: sticky; top: 0; z-index: 50; }
        .hero-section { position: relative; background: linear-gradient(180deg, #f0f7ff 0%, #ffffff 100%); overflow: hidden; }
        .hero-container { width: 100%; max-width: 80rem; margin-left: auto; margin-right: auto; padding: 0.75rem 0.375rem; }
        @media (min-width: 640px) { .hero-container { padding: 1rem 1.5rem; } }
        @media (min-width: 1024px) { .hero-container { padding: 1.25rem 2rem; } }
        .hero-title { font-family: 'Montserrat', sans-serif; font-weight: 900; line-height: 1.2; color: #111827; }
        .btn-primary { background: linear-gradient(to right, #1E56A0, #00B0FF); color: #ffffff; border-radius: 0.5rem; }
        .btn-outline { background: transparent; border: 2px solid #1E56A0; color: #1E56A0; border-radius: 0.5rem; }
    </style>

    <!-- Tailwind CSS (sinkron: mencegah layout shift/CLS akibat render tanpa layout) -->
    <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\Vite::asset('resources/css/app.css') }}">
    @vite('resources/js/app.js')
    
        <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        [x-cloak] { display: none !important; }

        /* ==========================================
           RADAR WAVE — PROMO PRODUCT CARDS
           ========================================== */

        /* Badge Promo Utama - Warna Merah Crimson */
        .badge-promo-live {
            position: absolute;
            top: 0;
            left: 0;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #ffffff;
            font-size: 9px;
            font-weight: 900;
            letter-spacing: 0.04em;
            padding: 3px 8px 3px 6px;
            border-bottom-right-radius: 10px;
            border-top-left-radius: 11px;
            z-index: 20;
            text-shadow: 0 1px 2px rgba(0,0,0,0.3);
            white-space: nowrap;
            animation: badgeGlow 1.5s infinite;
        }

        @keyframes badgeGlow {
            0%   { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); }
            50%  { box-shadow: 0 0 10px 2px rgba(220, 38, 38, 0.7); }
            100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); }
        }

        /* Radar / pulsing ring effect on promo card wrapper */
        @keyframes radarPulse {
            0%   { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.6); }
            50%  { box-shadow: 0 0 0 12px rgba(239, 68, 68, 0.0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.0); }
        }

        /* Border Kartu Promo Merah Halus */
        .promo-card-radar {
            border: 2px solid #ef4444 !important;
            border-radius: 12px;
            animation: radarPulse 2.2s ease-out infinite;
        }

        .promo-card-radar:hover {
            animation-play-state: paused;
        }

        /* ==========================================
           PIANO WAVE ANIMATION UNTUK SERVICE CARDS
           ========================================== */
        /* pianoWave — GPU-only (transform only, no box-shadow animation) */
        @keyframes pianoWave {
          0%, 100% { transform: translateY(0) translateZ(0); }
          50%       { transform: translateY(-4px) translateZ(0); }
        }

        .service-card {
          animation: pianoWave 4s infinite ease-in-out;
          will-change: transform;
          transition: box-shadow 0.3s ease;
        }

        .service-card:nth-child(1) { animation-delay: 0.0s; }
        .service-card:nth-child(2) { animation-delay: 0.4s; }
        .service-card:nth-child(3) { animation-delay: 0.8s; }
        .service-card:nth-child(4) { animation-delay: 1.2s; }
        .service-card:nth-child(5) { animation-delay: 1.6s; }
        .service-card:nth-child(6) { animation-delay: 2.0s; }
        .service-card:nth-child(7) { animation-delay: 2.4s; }

        .service-card:hover {
          animation-play-state: paused;
          box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.25);
          border-color: #93c5fd;
        }

        /* ==========================================
           RESET CONTAINER UNTUK MENCEGAH SPACE KOSONG
           ========================================== */
        .hero-section,
        .hero-container,
        .hero-content {
          height: auto !important;
          min-height: 0 !important;
          padding-bottom: 0 !important;
        }

        /* Styling Judul Utama Baru */
        .hero-title {
          font-weight: 800;
          letter-spacing: -0.02em;
          color: #0f172a;
          margin-top: 0;
          margin-bottom: 10px;
        }

        /* Shimmer Animation — GPU-accelerated via transform */
        @keyframes shimmer {
            0%   { transform: translateX(-100%); opacity: 1; }
            100% { transform: translateX(100%); opacity: 1; }
        }
        .text-shimmer {
            position: relative;
            background: linear-gradient(to right, #2563eb 20%, #93c5fd 50%, #2563eb 80%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            will-change: transform;
        }
        .text-shimmer::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.45) 50%, transparent 100%);
            animation: shimmer 2.5s linear 3;
            opacity: 0; /* tersembunyi setelah animasi selesai */
            will-change: transform;
        }

        /* ==========================================
           LIFETIME — GPU-Friendly: opacity pulse, no text-shadow
           ========================================== */
        @keyframes lifetimePulse {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.72; }
        }
        .text-lifetime-glow {
            background: linear-gradient(90deg, #047857 0%, #10b981 40%, #34d399 75%, #10b981 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: 900;
            font-size: 1.2em;
            letter-spacing: -0.01em;
            animation: lifetimePulse 2.5s ease-in-out 3;
            will-change: opacity;
        }

        /* Aksesibilitas & performa: matikan animasi untuk pengguna reduced-motion */
        @media (prefers-reduced-motion: reduce) {
            .text-shimmer::after, .text-lifetime-glow, .badge-promo-live,
            .promo-card-radar, .service-card { animation: none !important; will-change: auto; }
        }

        /* ==========================================
           PENYESUAIAN TAMPILAN WEB MOBILE (< 640px)
           ========================================== */
        @media (max-width: 639px) {
          .hero-section {
            padding: 10px 6px 6px 6px !important;
            background-color: #f0f9ff;
          }

          .hero-badge {
            font-size: 0.7rem !important;
            padding: 4px 10px !important;
            margin-bottom: 6px !important;
          }

          .hero-title {
            font-size: 0.95rem !important;
            line-height: 1.25 !important;
            margin-bottom: 8px !important;
          }

          .hero-description {
            font-size: 0.60rem !important;
            line-height: 1.25 !important;
            margin-bottom: 10px !important;
          }

          .hero-buttons {
            display: grid !important;
            grid-template-columns: 1.25fr 1fr 0.85fr !important;
            gap: 6px !important;
            margin-bottom: 10px !important;
          }

          .hero-buttons .btn {
            padding: 8px 6px !important;
            font-size: clamp(0.65rem, 2.8vw, 0.78rem) !important;
            white-space: nowrap !important;
          }

          .hero-trust-bar {
            display: flex !important;
            align-items: center !important;
            flex-wrap: nowrap !important;
            gap: 4px !important;
            font-size: 0.68rem !important;
            color: #475569 !important;
            padding-top: 6px !important;
            border-top: 1px solid rgba(0, 0, 0, 0.05) !important;
            overflow-x: auto !important;
            white-space: nowrap !important;
          }

          .hero-trust-bar .divider {
            color: #cbd5e1 !important;
            margin: 0 2px !important;
          }

          .mp-label {
            font-weight: 500 !important;
          }

          .mp-icons img {
            height: 14px !important;
            width: auto !important;
          }
        }

        /* ==========================================
           HERO PROMO FRAME & 5-CARD ECOSYSTEM STRIP
           ========================================== */
        .promo-banner-frame {
            aspect-ratio: 16 / 10;
            border-radius: 1.25rem;
            overflow: hidden;
            background: linear-gradient(135deg, #0b2447 0%, #19376d 100%);
            border: 1px solid rgba(255, 255, 255, 0.55);
            box-shadow: 0 18px 36px -12px rgba(15, 23, 42, 0.25);
            transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.35s ease;
        }
        .promo-banner-frame:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 42px -12px rgba(30, 86, 160, 0.28);
        }
        .promo-banner-frame img {
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .promo-banner-frame:hover img {
            transform: scale(1.03);
        }

        .partner-strip-section {
            padding: 0.75rem 0 0.2rem;
        }
        @media (min-width: 1024px) {
            .partner-strip-section {
                padding: 0.9rem 0 0.35rem;
            }
        }
        .partner-strip-wrap {
            position: relative;
        }
        .partner-strip-grid {
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
            padding: 0.25rem 1.35rem 0.45rem;
            scroll-snap-type: x mandatory;
            scroll-padding-inline: 1.35rem;
            scroll-behavior: smooth;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .partner-strip-grid::-webkit-scrollbar { display: none; }
        .partner-scroll-btn {
            position: absolute;
            top: calc(50% - 2px);
            transform: translateY(-50%);
            z-index: 10;
            width: 24px;
            height: 24px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #cbd5e1;
            color: #334155;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.14);
            cursor: pointer;
            transition: opacity 0.2s ease, background-color 0.2s ease, transform 0.2s ease;
        }
        .partner-scroll-btn:hover {
            background-color: #f8fafc;
            color: #0f4c81;
        }
        .partner-scroll-btn.is-edge {
            opacity: 0.5;
        }
        .partner-scroll-prev { left: 0; }
        .partner-scroll-next { right: 0; }
        @media (max-width: 1279px) {
            .partner-order-laundry { order: 1; }
            .partner-order-ewaste { order: 2; }
            .partner-order-solusi-it { order: 3; }
            .partner-order-wifi { order: 4; }
            .partner-order-furniture { order: 5; }
            .partner-order-culinary { order: 6; }
            .partner-order-website { order: 7; }
        }
        @media (min-width: 1280px) {
            .partner-scroll-btn {
                display: none;
            }
            .partner-strip-grid {
                display: grid;
                grid-template-columns: repeat(7, minmax(0, 1fr));
                gap: 0.5rem;
                overflow: visible;
                padding: 0.25rem 0 0.4rem;
            }
        }
        .partner-pill-card {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.6rem 0.7rem;
            border-radius: 0.9rem;
            border-width: 1px;
            border-style: solid;
            text-decoration: none;
            min-width: 152px;
            height: 100%;
            flex-shrink: 0;
            scroll-snap-align: start;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
        }
        @media (min-width: 1280px) {
            .partner-pill-card {
                min-width: 0;
                flex-shrink: 1;
                padding: 0.6rem 0.65rem;
            }
        }
        .partner-pill-card:hover {
            transform: translateY(-4px) !important;
            box-shadow: 0 12px 24px -10px rgba(15, 23, 42, 0.16);
        }
        .partner-pill-icon {
            width: 2.1rem;
            height: 2.1rem;
            border-radius: 0.65rem;
            background-color: rgba(255, 255, 255, 0.88);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06);
        }
        .partner-pill-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 0.78rem;
            color: #0f172a;
            line-height: 1.18;
        }
        .partner-pill-sub {
            font-size: 0.67rem;
            color: #475569;
            font-weight: 500;
            line-height: 1.25;
            margin-top: 1px;
        }

        .katalog-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.65rem;
        }
        @media (min-width: 640px) {
            .katalog-header-row { margin-bottom: 0.85rem; }
        }

        .hero-cta-3grid {
            display: grid;
            grid-template-columns: 1.25fr 1fr 0.85fr;
            gap: 0.45rem;
            width: 100%;
            margin-bottom: 1rem;
        }
        @media (min-width: 640px) {
            .hero-cta-3grid {
                grid-template-columns: 1.15fr 1fr 0.9fr;
                gap: 0.75rem;
            }
        }
        .btn-hero-konsultasi {
            background: linear-gradient(135deg, #0f4c81 0%, #1d6fa5 100%);
            color: #ffffff;
            border: 1px solid #0f4c81;
            border-radius: 0.65rem;
            box-shadow: 0 6px 16px -4px rgba(15, 76, 129, 0.28);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }
        .btn-hero-konsultasi:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -6px rgba(15, 76, 129, 0.35);
        }
        .btn-hero-katalog {
            background-color: #ffffff;
            color: #0f4c81;
            border: 1.5px solid #bfdbfe;
            border-radius: 0.65rem;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }
        .btn-hero-katalog:hover {
            background-color: #f0f7ff;
            border-color: #60a5fa;
            transform: translateY(-1px);
        }
        .btn-hero-bermitra {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1.5px solid #a7f3d0;
            border-radius: 0.65rem;
            box-shadow: 0 2px 8px rgba(6, 95, 70, 0.06);
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }
        .btn-hero-bermitra:hover {
            background-color: #d1fae5;
            border-color: #6ee7b7;
            transform: translateY(-1px);
        }

    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased flex flex-col min-h-screen" x-data="{ loginModalOpen: {{ $errors->any() || session('showLoginPopup') ? 'true' : 'false' }} }" :class="loginModalOpen ? 'overflow-hidden' : ''">

    <!-- Top Navbar (Tokopedia Style) -->

    <x-navbar />

    <!-- Main Content -->
    <main class="flex-grow w-full">
        
        <!-- Hero Section -->
        @if(!request()->has('search'))
        <section class="hero-section bg-gradient-to-br from-white via-brand-50 to-cyan-50 text-gray-900 border-b border-gray-200 relative overflow-hidden">
            <!-- Subtle abstract shapes -->
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 rounded-full bg-cyan-200 opacity-40 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-brand-200 opacity-40 blur-3xl"></div>
            
            <div class="hero-container px-1.5 sm:max-w-7xl sm:mx-auto sm:px-6 lg:px-8 py-3 lg:py-5 relative z-10 w-full">
                <div class="grid grid-cols-1 md:grid-cols-12 items-center gap-4 lg:gap-6">
                    
                    <!-- Left: Text (60%) -->
                    <div class="hero-content md:col-span-7 flex flex-col">
                        <!-- Judul & Deskripsi Ringkas -->
                        <h1 class="hero-title text-xl sm:text-3xl lg:text-4xl font-montserrat font-black leading-tight tracking-tight text-gray-900 drop-shadow-sm mb-2 sm:mb-3 text-justify">
                            Laptop Bekas <span class="text-shimmer">Berkualitas Premium</span> untuk Produktivitas Tanpa Batas
                        </h1>
                        <p class="hero-description text-gray-600 text-[9px] sm:text-xs md:text-sm leading-tight font-medium mb-3 text-justify">
                            Pilihan bijak dapatkan perangkat spesifikasi tinggi — lolos uji QC ketat, dilengkapi garansi software <span class="text-lifetime-glow">Lifetime</span> dan terjamin, serta dukungan after-sales yang siap membantu Anda kapan saja.
                        </p>

                        <!-- Tombol CTA (3 Tombol Sejajar Rapi & Sejuk) -->
                        <div class="hero-buttons hero-cta-3grid">
                            <a href="https://wa.me/628567354046?text=Halo%20LKtech,%20saya%20ingin%20Konsultasi%20Gratis." target="_blank" class="btn btn-hero-konsultasi justify-center text-center px-3 sm:px-4 py-2 sm:py-2.5 font-bold text-xs sm:text-sm flex items-center gap-1.5 whitespace-nowrap">
                                <i class='bx bxl-whatsapp text-sm sm:text-base shrink-0 hidden sm:inline-block'></i>
                                <span>Konsultasi Gratis</span>
                            </a>
                            <a href="{{ route('katalog.index', ['category_id' => 1]) }}" class="btn btn-hero-katalog justify-center text-center px-3 sm:px-4 py-2 sm:py-2.5 font-bold text-xs sm:text-sm flex items-center gap-1.5 whitespace-nowrap">
                                <i class='bx bx-grid-alt text-sm sm:text-base shrink-0 hidden sm:inline-block'></i>
                                <span>Lihat Katalog</span>
                            </a>
                            <button type="button"
                                    onclick="window.dispatchEvent(new CustomEvent('open-contact-modal'));"
                                    class="btn btn-hero-bermitra justify-center text-center px-3 sm:px-4 py-2 sm:py-2.5 font-bold text-xs sm:text-sm flex items-center gap-1.5 whitespace-nowrap cursor-pointer">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="shrink-0 hidden sm:inline-block">
                                    <path d="M11.6 15.2a1 1 0 0 1-1.4 0l-3.4-3.4a3 3 0 0 1 0-4.2l1.6-1.6a3 3 0 0 1 4.2 0l.4.4.4-.4a3 3 0 0 1 4.2 0l1.6 1.6a3 3 0 0 1 0 4.2l-4.6 4.6a1 1 0 0 1-1.4-1.4l4.6-4.6a1 1 0 0 0 0-1.4L16.2 7.4a1 1 0 0 0-1.4 0l-1.1 1.1a1 1 0 0 1-1.4 0l-1.1-1.1a1 1 0 0 0-1.4 0L8.2 9a1 1 0 0 0 0 1.4l3.4 3.4a1 1 0 0 1 0 1.4zM4 13a1 1 0 0 1 1 1v3h2a1 1 0 1 1 0 2H4a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1zm16 0a1 1 0 0 1 1 1v4a1 1 0 0 1-1 1h-3a1 1 0 1 1 0-2h2v-3a1 1 0 0 1 1-1z"/>
                                </svg>
                                <span>Bermitra</span>
                            </button>
                        </div>

                        <!-- Marketplace & Rating Bar (Rapat & 1 Baris di Mobile) -->
                        <div class="hero-trust-bar flex flex-row items-center flex-nowrap overflow-x-auto gap-2 pt-1.5 text-[10px] sm:text-xs text-gray-500 border-t border-gray-150 mt-1 whitespace-nowrap w-full scrollbar-none">
                            <span class="rating-text flex items-center gap-0.5 font-bold text-gray-800 shrink-0">⭐ <strong>4.9</strong> <span class="font-normal text-gray-500 text-[9px] sm:text-[10px]">(Rating Toko)</span></span>
                            <span class="divider text-gray-300 shrink-0 hidden sm:inline">•</span>
                            <span class="mp-label font-semibold shrink-0 hidden sm:inline">Tersedia juga di Marketplace resmi kami:</span>
                            <div class="mp-icons flex items-center hover:opacity-90 transition-opacity duration-300 mix-blend-multiply shrink-0">
                                <img src="{{ asset('images/Logo-TokPed-TikTok-Shopee.webp') }}" alt="Marketplace Resmi LKTech" width="300" height="83" class="h-[18px] sm:h-7 w-auto object-contain" loading="eager" fetchpriority="low" decoding="async">
                            </div>
                        </div>



                    </div>
                    
                    <!-- Right: Dynamic Promo Banner (40%) - Conditional Backend Rendering (FASE 3) -->
                    @if(!($isMobile ?? false))
                    <div class="md:col-span-5 hidden md:block relative px-4 lg:px-8 flex justify-center">
                        @php
                            $promoBanners = [];
                            if (isset($setting)) {
                                $promoBanners = $setting->promo_banners ?? [];
                                if (empty($promoBanners) && $setting->promo_image_path) {
                                    $promoBanners[] = [
                                        'image' => $setting->promo_image_path,
                                        'link' => $setting->promo_link
                                    ];
                                }
                                
                                // Filter out inactive banners
                                $promoBanners = array_filter($promoBanners, function($banner) {
                                    return !is_array($banner) || !isset($banner['is_active']) || $banner['is_active'];
                                });
                                $promoBanners = array_values($promoBanners);
                            }
                            if (isset($dynamicPromoBanners) && count($dynamicPromoBanners) > 0) {
                                $promoBanners = array_merge($promoBanners, $dynamicPromoBanners);
                            }
                        @endphp
                        
                        @if(count($promoBanners) > 0)
                            <div class="relative w-full max-w-lg mx-auto group"
                                 x-data="{ 
                                    activeSlide: 0, 
                                    slides: {{ count($promoBanners) }},
                                    init() {
                                        if(this.slides > 1) {
                                            setInterval(() => {
                                                this.activeSlide = this.activeSlide === this.slides - 1 ? 0 : this.activeSlide + 1
                                            }, 8000);
                                        }
                                    }
                                 }">
                                 
                                <div class="promo-banner-frame relative">
                                    @foreach($promoBanners as $index => $banner)
                                        <div x-show="activeSlide === {{ $index }}" 
                                             x-transition:enter="transition ease-out duration-700"
                                             x-transition:enter-start="opacity-0 scale-95"
                                             x-transition:enter-end="opacity-100 scale-100"
                                             x-transition:leave="transition ease-in duration-700 absolute inset-0"
                                             x-transition:leave-start="opacity-100 scale-100"
                                             x-transition:leave-end="opacity-0 scale-105"
                                             class="absolute inset-0 w-full h-full flex items-center justify-center">
                                            @php 
                                                if (Str::startsWith($banner['image'], 'http') || Str::startsWith($banner['image'], '/storage')) {
                                                    $imgSrc = $banner['image'];
                                                } else {
                                                    // Fix for paths like 'public/catalog/...'
                                                    $cleanPath = str_replace('public/', '', $banner['image']);
                                                    $imgSrc = asset('storage/' . $cleanPath);
                                                }
                                                $isProductBanner = isset($banner['title']);
                                            @endphp
                                            @if(!empty($banner['link']))
                                                <a href="{{ $banner['link'] }}" class="block w-full h-full relative">
                                                    <img width="800" height="500" @if($index === 0) loading="eager" fetchpriority="high" decoding="sync" @else loading="lazy" fetchpriority="low" decoding="async" @endif src="{{ $imgSrc }}" alt="Promo Banner {{ $index + 1 }}" class="w-full h-full {{ $isProductBanner ? 'object-cover' : 'object-contain' }}">
                                                    @if($isProductBanner)
                                                        <!-- Promo Badge moved to Top-Right -->
                                                        <div class="absolute top-3 right-3 bg-gradient-to-r from-red-600 to-amber-500 text-white text-[10px] px-2.5 py-0.5 rounded-full shadow-md font-bold uppercase tracking-wide z-10">🔥 Hot Promo</div>
                                                        
                                                        <div class="absolute inset-x-0 bottom-0 h-[48%] bg-gradient-to-t from-black/95 via-black/65 to-transparent flex flex-col justify-end px-4 pb-3.5">
                                                            <h3 class="text-white font-bold text-xs sm:text-sm leading-tight mb-0.5 font-montserrat">{{ $banner['title'] }}</h3>
                                                            
                                                            @php
                                                                $hasValidProcessor = !empty($banner['processor']) && !in_array(strtolower(trim($banner['processor'])), ['-', 'n/a', 'none', 'na', '']);
                                                                $hasValidRam = !empty($banner['ram']) && !in_array(strtolower(trim($banner['ram'])), ['-', 'n/a', 'none', 'na', '']);
                                                                $hasValidStorage = !empty($banner['storage']) && !in_array(strtolower(trim($banner['storage'])), ['-', 'n/a', 'none', 'na', '']);
                                                                $hasValidScreen = !empty($banner['screen_size']) && $banner['screen_size'] > 0;
                                                                $showSpecs = $hasValidProcessor || $hasValidRam || $hasValidStorage;
                                                            @endphp
                                                            
                                                            @if($showSpecs)
                                                                <p class="text-gray-200 text-[9px] sm:text-[10px] line-clamp-2 mb-1 font-medium leading-relaxed">
                                                                    @if($hasValidProcessor)<span class="mr-1.5">Processor {{ $banner['processor'] }}</span>@endif
                                                                    @if($hasValidRam)<span class="mr-1.5">RAM {{ $banner['ram'] }}</span>@endif
                                                                    @if($hasValidStorage)<span class="mr-1.5">Storage {{ $banner['storage'] }}</span>@endif
                                                                    @if($hasValidScreen)<span>Layar {{ $banner['screen_size'] }} Inci</span>@endif
                                                                </p>
                                                            @elseif(!empty($banner['marketing_description']))
                                                                <p class="text-gray-200 text-[9px] sm:text-[10px] line-clamp-2 mb-1 font-medium leading-relaxed">{{ $banner['marketing_description'] }}</p>
                                                            @endif
                                                            
                                                            @if(isset($banner['price']))
                                                                <div class="flex items-center gap-2">
                                                                    <span class="text-emerald-400 font-bold text-sm sm:text-base">Rp {{ number_format($banner['price'], 0, ',', '.') }}</span>
                                                                    @php
                                                                        $crossedPriceBanner = $banner['original_price'] ?? ($banner['price'] * 1.15);
                                                                    @endphp
                                                                    <span class="text-gray-200 text-[10px] line-through hidden sm:inline">Rp {{ number_format($crossedPriceBanner, 0, ',', '.') }}</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </a>
                                            @else
                                                <img width="800" height="500" @if($index === 0) loading="eager" fetchpriority="high" decoding="sync" @else loading="lazy" fetchpriority="low" decoding="async" @endif src="{{ $imgSrc }}" alt="Promo Banner {{ $index + 1 }}" class="w-full h-full object-contain">
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                
                                @if(count($promoBanners) > 1)
                                    <!-- Left/Right Arrow Buttons (Manual navigation) -->
                                    <button @click="activeSlide = activeSlide === 0 ? slides - 1 : activeSlide - 1" aria-label="Banner Sebelumnya"
                                            class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/35 hover:bg-black/55 text-white flex items-center justify-center transition-all opacity-0 group-hover:opacity-100 z-20">
                                        <i class='bx bx-chevron-left text-xl'></i>
                                    </button>
                                    <button @click="activeSlide = activeSlide === slides - 1 ? 0 : activeSlide + 1" aria-label="Banner Selanjutnya"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/35 hover:bg-black/55 text-white flex items-center justify-center transition-all opacity-0 group-hover:opacity-100 z-20">
                                        <i class='bx bx-chevron-right text-xl'></i>
                                    </button>

                                    <!-- Dots Indicators -->
                                    <div class="flex justify-center gap-2 mt-2.5">
                                        @foreach($promoBanners as $index => $banner)
                                            <button @click="activeSlide = {{ $index }}" 
                                                    aria-label="Lihat Banner {{ $loop->iteration }}"
                                                    class="w-2.5 h-2.5 rounded-full transition-all duration-300"
                                                    :class="activeSlide === {{ $index }} ? 'bg-brand-600 w-6' : 'bg-brand-300 hover:bg-brand-400'"></button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @else
                            <!-- Placeholder jika belum ada promo -->
                            <div class="aspect-[16/9] w-full max-w-lg mx-auto rounded-3xl overflow-hidden shadow-2xl border border-white/20 bg-transparent transform rotate-1 hover:rotate-0 transition duration-700 hover:scale-105">
                                <img width="800" height="800" loading="lazy" src="https://images.unsplash.com/photo-1588872657578-7efd1f1555ed?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Laptop Premium" class="w-full h-full object-cover">
                            </div>
                        @endif
                    </div>
                    @endif

                </div>
            </div>
        </section>

        <!-- 7 Business Unit & Partner Services Strip -->
        <section class="partner-strip-section">
            <div class="px-1.5 sm:max-w-7xl sm:mx-auto sm:px-6 lg:px-8">
                <div class="partner-strip-wrap">
                    <button type="button" id="partnerStripPrev" class="partner-scroll-btn partner-scroll-prev is-edge" aria-label="Geser layanan ke kiri">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M15 6L9 12L15 18" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>

                    <div id="partnerStripGrid" class="partner-strip-grid">
                        {{-- Solusi IT / Hijas Indonesia --}}
                        <a href="{{ route('hijas-indonesia') }}"
                           class="partner-pill-card partner-order-solusi-it service-card"
                           style="background-color: #eef2ff; border-color: #c7d2fe;">
                            <div class="partner-pill-icon">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="6" rx="1.5" fill="#1e40af"/>
                                    <rect x="3" y="13" width="18" height="6" rx="1.5" fill="#0f766e"/>
                                    <circle cx="7" cy="7" r="1" fill="#93c5fd"/>
                                    <circle cx="7" cy="16" r="1" fill="#5eead4"/>
                                    <path d="M13 7H17M13 16H17" stroke="#ffffff" stroke-width="1.6" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="partner-pill-title">Solusi IT</p>
                                <p class="partner-pill-sub">Hijas Indonesia</p>
                            </div>
                        </a>

                        {{-- WiFi / V-Starlink --}}
                        <a href="{{ route('wifi-voucher') }}"
                           class="partner-pill-card partner-order-wifi service-card"
                           style="background-color: #eef5ff; border-color: #dbeafe;">
                            <div class="partner-pill-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M2.5 9.5C7.8 4.8 16.2 4.8 21.5 9.5" stroke="#0284c7" stroke-width="2.2" stroke-linecap="round"/>
                                    <path d="M5.7 13C9.3 9.7 14.7 9.7 18.3 13" stroke="#1d4ed8" stroke-width="2.2" stroke-linecap="round"/>
                                    <path d="M9 16.3C10.7 14.8 13.3 14.8 15 16.3" stroke="#0284c7" stroke-width="2.2" stroke-linecap="round"/>
                                    <circle cx="12" cy="19.5" r="1.6" fill="#1d4ed8"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="partner-pill-title">WiFi</p>
                                <p class="partner-pill-sub">V-Starlink</p>
                            </div>
                        </a>

                        {{-- Furniture --}}
                        <a href="{{ route('jasa-furniture') }}"
                           class="partner-pill-card partner-order-furniture service-card"
                           style="background-color: #fff6eb; border-color: #fed7aa;">
                            <div class="partner-pill-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="5" y="5" width="14" height="8" rx="2.5" fill="#d97706"/>
                                    <path d="M3.5 11.5C3.5 10.4 4.4 9.5 5.5 9.5H6.5V15.5H3.5V11.5Z" fill="#b45309"/>
                                    <path d="M17.5 9.5H18.5C19.6 9.5 20.5 10.4 20.5 11.5V15.5H17.5V9.5Z" fill="#b45309"/>
                                    <rect x="5.5" y="12.5" width="13" height="4.5" rx="1.2" fill="#f59e0b"/>
                                    <path d="M6.5 17V20M17.5 17V20" stroke="#78350f" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="partner-pill-title">Furniture</p>
                                <p class="partner-pill-sub">Jasa Furniture</p>
                            </div>
                        </a>

                        {{-- Culinary / Martabak Jawara --}}
                        <a href="{{ route('martabak-jawara') }}"
                           class="partner-pill-card partner-order-culinary service-card"
                           style="background-color: #fff1f2; border-color: #fecdd3;">
                            <div class="partner-pill-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M3.5 9.5L5.2 4.5H18.8L20.5 9.5H3.5Z" fill="#ef4444"/>
                                    <path d="M3.5 9.5C3.5 10.9 4.6 12 6 12C7.4 12 8.5 10.9 8.5 9.5C8.5 10.9 9.6 12 11 12C12.4 12 13.5 10.9 13.5 9.5C13.5 10.9 14.6 12 16 12C17.4 12 18.5 10.9 18.5 9.5C18.5 10.9 19.6 12 20.5 12" stroke="#b91c1c" stroke-width="1.4"/>
                                    <rect x="5" y="12" width="14" height="7.5" rx="1.2" fill="#fde68a" stroke="#b45309" stroke-width="1.3"/>
                                    <rect x="8.5" y="14" width="7" height="3.5" rx="0.6" fill="#f59e0b"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="partner-pill-title">Culinary</p>
                                <p class="partner-pill-sub">Martabak Jawara</p>
                            </div>
                        </a>

                        {{-- Laundry / LKClean (Mobile order #1) --}}
                        <a href="{{ route('laundry-sepatu') }}"
                           class="partner-pill-card partner-order-laundry service-card"
                           style="background-color: #eef9ff; border-color: #bae6fd;">
                            <div class="partner-pill-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M3.5 15.5L6.5 9.5L10.5 11.5L13 8.5C14.8 11.2 17 12.6 20 13.2C20.8 13.4 21 14.3 21 15.5V17.5H3.5V15.5Z" fill="#0284c7"/>
                                    <rect x="3" y="17" width="18" height="2.4" rx="1" fill="#e0f2fe" stroke="#0369a1" stroke-width="1.1"/>
                                    <circle cx="6.5" cy="5.5" r="1.4" fill="#38bdf8"/>
                                    <circle cx="10" cy="4.2" r="1" fill="#06b6d4"/>
                                    <circle cx="18" cy="6.2" r="1.2" fill="#38bdf8"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <p class="partner-pill-title">Laundry</p>
                                    <span style="color: #dc2626; background-color: #fee2e2; border: 1px solid #fecaca; font-size: 9px; font-weight: 800; padding: 1px 6px; border-radius: 9999px; letter-spacing: 0.04em; text-transform: uppercase; line-height: 1.3;">Baru</span>
                                </div>
                                <p class="partner-pill-sub">Laundry Sepatu</p>
                            </div>
                        </a>

                        {{-- E-waste / Limbah Elektronik (Mobile order #2) --}}
                        <a href="{{ route('limbah-elektronik') }}"
                           class="partner-pill-card partner-order-ewaste service-card"
                           style="background-color: #effdf5; border-color: #bbf7d0;">
                            <div class="partner-pill-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M12 3.5L15.2 9H8.8L12 3.5Z" fill="#16a34a"/>
                                    <path d="M5.5 13L8.7 18.5H3.2L5.5 13Z" fill="#22c55e"/>
                                    <path d="M18.5 13L20.8 18.5H15.3L18.5 13Z" fill="#15803d"/>
                                    <circle cx="12" cy="13.2" r="3.4" stroke="#16a34a" stroke-width="2" stroke-dasharray="6 3"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="partner-pill-title">E-waste</p>
                                <p class="partner-pill-sub">Limbah Elektronik</p>
                            </div>
                        </a>

                        {{-- Website / Jasa Website --}}
                        <a href="{{ route('jasa-website') }}"
                           class="partner-pill-card partner-order-website service-card"
                           style="background-color: #f5f3ff; border-color: #ddd6fe;">
                            <div class="partner-pill-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="8.5" stroke="#4f46e5" stroke-width="1.9"/>
                                    <ellipse cx="12" cy="12" rx="4" ry="8.5" stroke="#6366f1" stroke-width="1.6"/>
                                    <path d="M4 12H20M5.5 8H18.5M5.5 16H18.5" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="partner-pill-title">Website</p>
                                <p class="partner-pill-sub">Jasa Website</p>
                            </div>
                        </a>
                    </div>

                    <button type="button" id="partnerStripNext" class="partner-scroll-btn partner-scroll-next" aria-label="Geser layanan ke kanan">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </section>
        @endif

        <!-- Product Grid Section -->
        <div id="katalog" class="px-1.5 sm:max-w-7xl sm:mx-auto sm:px-6 lg:px-8 pt-2 pb-6 lg:pt-3 lg:pb-8 flex-shrink-0">
            
            @if(request()->has('search') && request()->search != '')
            <div class="mb-2 flex flex-wrap justify-between items-center gap-4">
                <div class="flex items-center gap-4 w-full">
                    <div>
                        <h2 class="text-sm font-bold text-gray-800">Hasil Pencarian: "{{ request()->search }}"</h2>
                        <p class="text-gray-500 text-xs mt-1">Menampilkan {{ $products->total() }} produk yang sesuai.</p>
                    </div>
                    <a href="{{ route('home') }}" class="text-brand-600 text-xs font-semibold hover:underline bg-brand-50 px-3 py-1.5 rounded-lg border border-brand-100 ml-auto">Lihat Semua</a>
                </div>
            </div>
            @else
            <div class="katalog-header-row">
                <div class="min-w-0">
                    <h2 class="text-base sm:text-lg font-black text-gray-900 font-montserrat tracking-tight leading-tight">
                        Laptop Pilihan <span class="text-brand-600">Untukmu</span>
                    </h2>
                </div>
                <a href="{{ route('katalog.index', ['category_id' => 1]) }}"
                   class="inline-flex items-center gap-1 text-brand-600 hover:text-brand-700 font-bold text-xs sm:text-sm whitespace-nowrap shrink-0 transition-colors">
                    Lihat Semua <i class='bx bx-right-arrow-alt text-base sm:text-lg'></i>
                </a>
            </div>
            @endif

            <!-- Precision Grid (Compact Design) -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-1.5 sm:gap-2">
                @forelse($products as $product)
                <x-product-card :product="$product" :loop-index="$loop->index" :is-lcp="$loop->first" />
                @empty
                <div class="col-span-full py-12 flex flex-col items-center justify-center text-center bg-white rounded-xl border border-gray-200">
                    <i class='bx bx-search-alt text-5xl text-gray-300 mb-3'></i>
                    <h3 class="text-base font-bold text-gray-800">Wah, produk tidak ditemukan!</h3>
                    <p class="text-gray-500 text-xs mt-1">Coba gunakan kata kunci lain untuk mencari produk idamanmu.</p>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if(method_exists($products, 'links'))
            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @endif
            
        </div>

        <!-- Produk Terlaris Section -->
        @if(!request()->has('search'))
        <div class="px-1.5 sm:max-w-7xl sm:mx-auto sm:px-6 lg:px-8 pt-2 pb-0">
            <div class="mb-1.5 border-b border-gray-100 pb-1.5">
                <div class="flex items-baseline gap-2.5">
                    <h2 class="text-base sm:text-lg font-black text-gray-900 font-montserrat tracking-tight flex items-center gap-1.5 whitespace-nowrap">
                        <i class='bx bxs-hot text-orange-500'></i> Produk Terlaris
                    </h2>
                    <p class="text-gray-400 text-xs truncate">Lisensi software, aksesoris, dan sparepart terfavorit.</p>
                </div>
            </div>

            @if(isset($softwareProducts) && $softwareProducts->count() > 0)
            <div class="mb-5 sm:mb-8" x-data="{ 
                get visibleCount() { 
                    if (window.innerWidth >= 1280) return 6;
                    if (window.innerWidth >= 1024) return 5;
                    if (window.innerWidth >= 768) return 4;
                    if (window.innerWidth >= 640) return 6;
                    return 6; 
                },
                count: 6
            }" x-init="count = visibleCount; window.addEventListener('resize', () => { count = visibleCount })">
                <div class="flex justify-between items-end mb-2">
                    <div class="min-w-0 flex-1 border-l-4 border-brand-500 pl-2">
                        <h3 class="text-sm sm:text-base font-bold text-gray-800 font-montserrat tracking-tight mb-0 flex items-center gap-2 truncate">
                            Lisensi & Software
                        </h3>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-1.5 sm:gap-2">
                    @foreach($softwareProducts as $index => $product)
                        <div class="w-full" x-show="{{ $index }} < count" style="display: none;" x-transition.opacity>
                            <x-product-card :product="$product" :loop-index="$index" :is-lcp="false" />
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if(isset($accessoriesProducts) && $accessoriesProducts->count() > 0)
            <div class="mb-5 sm:mb-8" x-data="{ 
                get visibleCount() { 
                    if (window.innerWidth >= 1280) return 6;
                    if (window.innerWidth >= 1024) return 5;
                    if (window.innerWidth >= 768) return 4;
                    if (window.innerWidth >= 640) return 6;
                    return 6; 
                },
                count: 6
            }" x-init="count = visibleCount; window.addEventListener('resize', () => { count = visibleCount })">
                <div class="flex justify-between items-end mb-3">
                    <div class="min-w-0 flex-1 border-l-4 border-amber-500 pl-2">
                        <h3 class="text-sm sm:text-base font-bold text-gray-800 font-montserrat tracking-tight mb-0 flex items-center gap-2 truncate">
                            Aksesoris
                        </h3>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-1.5 sm:gap-2">
                    @foreach($accessoriesProducts as $index => $product)
                        <div class="w-full" x-show="{{ $index }} < count" style="display: none;" x-transition.opacity>
                            <x-product-card :product="$product" :loop-index="$index" :is-lcp="false" />
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            @if(isset($sparepartProducts) && $sparepartProducts->count() > 0)
            <div class="mb-4 sm:mb-6" x-data="{ 
                get visibleCount() { 
                    if (window.innerWidth >= 1280) return 6;
                    if (window.innerWidth >= 1024) return 5;
                    if (window.innerWidth >= 768) return 4;
                    if (window.innerWidth >= 640) return 6;
                    return 6; 
                },
                count: 6
            }" x-init="count = visibleCount; window.addEventListener('resize', () => { count = visibleCount })">
                <div class="flex justify-between items-end mb-3">
                    <div class="min-w-0 flex-1 border-l-4 border-emerald-500 pl-2">
                        <h3 class="text-sm sm:text-base font-bold text-gray-800 font-montserrat tracking-tight mb-0 flex items-center gap-2 truncate">
                            Komponen & Sparepart
                        </h3>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-1.5 sm:gap-2">
                    @foreach($sparepartProducts as $index => $product)
                        <div class="w-full" x-show="{{ $index }} < count" style="display: none;" x-transition.opacity>
                            <x-product-card :product="$product" :loop-index="$index" :is-lcp="false" />
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @endif

        <!-- Cara Order Section -->
        @if(!request()->has('search'))
        <div class="bg-white py-3 lg:py-4 border-y border-gray-100">
            <div class="px-1.5 sm:max-w-7xl sm:mx-auto sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-3 min-w-0">
                    <div class="flex items-baseline gap-2.5 min-w-0 flex-1">
                        <h2 class="text-base sm:text-lg font-black text-gray-900 font-montserrat tracking-tight whitespace-nowrap">
                            Alur Pemesanan
                        </h2>
                        <p class="text-gray-400 text-xs truncate">Sistem kami terintegrasi dengan email</p>
                    </div>
                    <!-- Geser Indicator (Mobile Only) -->
                    <div class="flex sm:hidden items-center gap-1 text-gray-400 text-[10px] font-bold shrink-0 ml-2 bg-gray-50 px-2 py-1 rounded-full animate-pulse">
                        <i class='bx bx-chevron-left'></i>
                        <span>Geser</span>
                        <i class='bx bx-chevron-right'></i>
                    </div>
                </div>

                <div class="flex overflow-x-auto sm:grid sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5 relative pb-4 pt-1 snap-x snap-mandatory scroll-smooth [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none] -mx-4 px-4 sm:mx-0 sm:px-0">
                    <!-- Garis Penghubung (Hanya Desktop) -->
                    <div class="hidden lg:block absolute top-10 left-[12%] right-[12%] h-0.5 bg-gradient-to-r from-gray-100 via-brand-200 to-gray-100 z-0"></div>

                    <!-- Step 1 -->
                    <div class="relative z-10 flex flex-row items-start text-left group w-[85vw] sm:w-auto snap-center shrink-0 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm gap-3 sm:gap-4 transition-all hover:shadow-md hover:border-brand-100 h-full">
                        <div class="w-12 h-12 bg-brand-50 rounded-full flex items-center justify-center shrink-0 relative group-hover:scale-105 transition-transform duration-300">
                            <i class='bx bx-cart-add text-2xl text-brand-500'></i>
                            <div class="absolute -top-1 -right-1 w-5 h-5 bg-brand-600 text-white rounded-full flex items-center justify-center text-[10px] font-bold shadow-sm border border-white">1</div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 mb-1 text-[13px] sm:text-[14px]">Pilih &amp; Checkout</h3>
                            <p class="text-[11px] sm:text-xs text-gray-500 leading-snug whitespace-normal break-words">Pilih produk di katalog kami, masukkan ke keranjang, dan selesaikan form checkout.</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative z-10 flex flex-row items-start text-left group w-[85vw] sm:w-auto snap-center shrink-0 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm gap-3 sm:gap-4 transition-all hover:shadow-md hover:border-brand-100 h-full">
                        <div class="w-12 h-12 bg-brand-50 rounded-full flex items-center justify-center shrink-0 relative group-hover:scale-105 transition-transform duration-300">
                            <i class='bx bx-envelope-open text-2xl text-brand-500'></i>
                            <div class="absolute -top-1 -right-1 w-5 h-5 bg-brand-600 text-white rounded-full flex items-center justify-center text-[10px] font-bold shadow-sm border border-white">2</div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 mb-1 text-[13px] sm:text-[14px]">Proforma Invoice</h3>
                            <p class="text-[11px] sm:text-xs text-gray-500 leading-snug whitespace-normal break-words">Sistem otomatis mengirim tagihan awal beserta detail pesanan ke email Anda.</p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative z-10 flex flex-row items-start text-left group w-[85vw] sm:w-auto snap-center shrink-0 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm gap-3 sm:gap-4 transition-all hover:shadow-md hover:border-brand-100 h-full">
                        <div class="w-12 h-12 bg-brand-50 rounded-full flex items-center justify-center shrink-0 relative group-hover:scale-105 transition-transform duration-300">
                            <i class='bx bxs-file-pdf text-2xl text-brand-500'></i>
                            <div class="absolute -top-1 -right-1 w-5 h-5 bg-brand-600 text-white rounded-full flex items-center justify-center text-[10px] font-bold shadow-sm border border-white">3</div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 mb-1 text-[13px] sm:text-[14px]">Bayar &amp; Unduh Invoice</h3>
                            <p class="text-[11px] sm:text-xs text-gray-500 leading-snug whitespace-normal break-words">Setelah dibayar, Anda mendapat email lunas dan file <b>PDF Invoice</b> resmi.</p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="relative z-10 flex flex-row items-start text-left group w-[85vw] sm:w-auto snap-center shrink-0 bg-white p-4 rounded-2xl border border-gray-100 shadow-sm gap-3 sm:gap-4 transition-all hover:shadow-md hover:border-brand-100 h-full">
                        <div class="w-12 h-12 bg-brand-50 rounded-full flex items-center justify-center shrink-0 relative group-hover:scale-105 transition-transform duration-300">
                            <i class='bx bx-target-lock text-2xl text-brand-500'></i>
                            <div class="absolute -top-1 -right-1 w-5 h-5 bg-brand-600 text-white rounded-full flex items-center justify-center text-[10px] font-bold shadow-sm border border-white">4</div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 mb-1 text-[13px] sm:text-[14px]">Tracking Pesanan</h3>
                            <p class="text-[11px] sm:text-xs text-gray-500 leading-snug whitespace-normal break-words">Lacak status pesanan Anda dengan mudah menggunakan <b>Nomor Unik</b> dari email.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Google Reviews Section -->
        @if(isset($googleReviews) && $googleReviews->count() > 0 && !request()->has('search'))
        <div id="google-reviews" class="bg-[#F8FAFC] py-3 lg:py-4 border-y border-gray-100">
            <div class="px-1.5 sm:max-w-7xl sm:mx-auto sm:px-6 lg:px-8">
                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-2 md:mb-3 gap-3 px-2 sm:px-3">
                    <div class="min-w-0 flex-1">
                        <h2 class="text-base sm:text-lg font-black text-gray-900 font-montserrat tracking-tight mb-0 sm:mb-0.5 truncate">
                            Ulasan Pelanggan
                        </h2>
                        <p class="text-gray-500 text-[11px] sm:text-xs truncate mt-0.5">Ulasan asli langsung dari Google Maps bisnis LKTech</p>
                    </div>
                    
                    <div class="flex items-center bg-white p-3 rounded-2xl shadow-sm border border-gray-100 shrink-0">
                        <div class="flex flex-col mr-4">
                            <div class="flex items-center gap-1 text-yellow-400 text-lg">
                                <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
                            </div>
                            <p class="text-xs font-bold text-gray-800 mt-1">4.9 / 5.0 Rata-rata</p>
                            <p class="text-[10px] text-gray-500">{{ $googleReviews->count() }}+ Ulasan Terverifikasi</p>
                        </div>
                        <a href="https://g.page/r/CaM75CZX1cbpEAI/review" target="_blank" class="btn btn-primary text-xs sm:text-sm bg-[#1E56A0] hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-xl shadow-sm flex items-center gap-2 transition-colors">
                            Tulis Ulasan <i class='bx bx-link-external'></i>
                        </a>
                    </div>
                </div>

                <!-- Carousel -->
                <div class="relative w-full group px-0 sm:px-2" 
                     x-data="{ 
                        activeSlide: 0, 
                        isHovered: false,
                        slides: {{ count($googleReviews) }},
                        itemsPerSlide: window.innerWidth >= 1024 ? 4 : (window.innerWidth >= 640 ? 2 : 1),
                        get totalPages() { return Math.ceil(this.slides / this.itemsPerSlide); },
                        next() { this.activeSlide = this.activeSlide === this.totalPages - 1 ? 0 : this.activeSlide + 1; },
                        prev() { this.activeSlide = this.activeSlide === 0 ? this.totalPages - 1 : this.activeSlide - 1; },
                        init() {
                            window.addEventListener('resize', () => {
                                this.itemsPerSlide = window.innerWidth >= 1024 ? 4 : (window.innerWidth >= 640 ? 2 : 1);
                                this.activeSlide = 0;
                            });
                            if(this.totalPages > 1) {
                                setInterval(() => {
                                    if(!this.isHovered) {
                                        this.next();
                                    }
                                }, 8000);
                            }
                        }
                     }"
                     @mouseenter="isHovered = true"
                     @mouseleave="isHovered = false">
                     
                    <div class="overflow-hidden">
                        <div class="flex transition-transform duration-[2000ms] ease-in-out" 
                             :style="'transform: translateX(-' + (activeSlide * 100) + '%)'">
                            
                            @foreach($googleReviews as $review)
                                <div class="w-full sm:w-1/2 lg:w-1/4 shrink-0 px-2 sm:px-2.5">
                                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 h-full flex flex-col hover:shadow-md transition-shadow">
                                        <!-- Header Card -->
                                        <div class="flex items-start justify-between mb-2">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center font-bold overflow-hidden shrink-0 text-[11px]">
                                                    @if($review->reviewer_photo_url)
                                                        <img width="800" height="800" loading="lazy" src="{{ $review->reviewer_photo_url }}" alt="{{ $review->reviewer_name }}" class="w-full h-full object-cover">
                                                    @else
                                                        {{ substr($review->reviewer_name, 0, 1) }}
                                                    @endif
                                                </div>
                                                <div>
                                                    <h4 class="font-bold text-gray-800 text-[13px] leading-tight">{{ $review->reviewer_name }}</h4>
                                                    <p class="text-[9px] text-gray-500 mt-0.5">
                                                        {{ $review->review_time_text ?? ($review->review_created_at ? $review->review_created_at->diffForHumans() : '') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="w-5 h-5 rounded-full bg-white shadow-sm border border-gray-100 flex items-center justify-center shrink-0">
                                                <svg class="w-3 h-3" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                                                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.15C3.26 21.3 7.31 24 12 24z"/>
                                                    <path fill="#FBBC05" d="M5.28 14.24c-.25-.72-.38-1.49-.38-2.24s.13-1.52.38-2.24V6.61H1.29c-.8 1.6-1.29 3.41-1.29 5.39s.49 3.79 1.29 5.39l3.99-3.15z"/>
                                                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.61l3.99 3.15c.95-2.85 3.6-4.96 6.72-4.96z"/>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <!-- Rating -->
                                        <div class="flex text-yellow-400 text-xs mb-1.5">
                                            @for($i=1; $i<=5; $i++)
                                                @if($i <= $review->star_rating)
                                                    <i class='bx bxs-star'></i>
                                                @else
                                                    <i class='bx bx-star text-gray-300'></i>
                                                @endif
                                            @endfor
                                        </div>
                                        
                                        <!-- Content -->
                                        <div class="text-[12px] sm:text-[13px] text-gray-600 italic leading-relaxed line-clamp-3 flex-grow">
                                            "{{ $review->review_comment }}"
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            
                        </div>
                    </div>

                    <!-- Navigation Controls -->
                    <template x-if="totalPages >= 1">
                        <div>
                            <button @click="prev()" aria-label="Ulasan Sebelumnya" class="absolute top-1/2 -translate-y-1/2 -left-2 sm:-left-3 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white shadow-md border border-gray-200 text-gray-600 hover:bg-gray-50 hover:text-brand-600 flex items-center justify-center transition-all z-10 opacity-100 sm:flex">
                                <i class='bx bx-chevron-left text-xl sm:text-2xl'></i>
                            </button>
                            <button @click="next()" aria-label="Ulasan Selanjutnya" class="absolute top-1/2 -translate-y-1/2 -right-2 sm:-right-3 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-white shadow-md border border-gray-200 text-gray-600 hover:bg-gray-50 hover:text-brand-600 flex items-center justify-center transition-all z-10 opacity-100 sm:flex">
                                <i class='bx bx-chevron-right text-xl sm:text-2xl'></i>
                            </button>
                        </div>
                    </template>
                </div>
                
            </div>
        </div>
        @endif

        <!-- Blog & Panduan Section -->
        @if(isset($latestPosts) && $latestPosts->count() > 0 && !request()->has('search'))
        <div class="px-1.5 sm:max-w-7xl sm:mx-auto sm:px-6 lg:px-8 py-3 lg:py-4">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-baseline gap-2.5 min-w-0 flex-1">
                    <h2 class="text-base sm:text-lg font-black text-gray-900 font-montserrat tracking-tight whitespace-nowrap">Artikel & Panduan</h2>
                    <p class="text-gray-400 text-xs truncate">Tips, trik, dan edukasi seputar dunia IT untuk Anda.</p>
                </div>
                <a href="{{ route('blog.index') }}" class="flex items-center gap-1 text-brand-600 font-medium hover:text-brand-700 transition-colors text-xs sm:text-sm sm:font-bold whitespace-nowrap ml-3">
                    Lihat Semua <i class='bx bx-right-arrow-alt text-base sm:text-xl'></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($latestPosts->take(4) as $post)
                <div class="bg-white border border-gray-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex items-center p-2 group">
                    <!-- Thumbnail (Kiri) -->
                    <a href="{{ route('blog.show', $post->slug) }}" class="block w-20 h-20 sm:w-24 sm:h-24 bg-gray-100 rounded-lg overflow-hidden shrink-0 relative">
                        @if($post->thumbnail)
                            <img width="400" height="400" src="{{ $post->display_thumbnail }}" onerror="this.onerror=null; this.src='{{ asset('storage/' . str_replace('public/', '', $post->thumbnail)) }}';" alt="{{ $post->title }}" loading="lazy" decoding="async" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="absolute inset-0 w-full h-full flex items-center justify-center text-gray-400 bg-gray-200">
                                <i class='bx bx-image text-2xl'></i>
                            </div>
                        @endif
                    </a>
                    <!-- Content (Kanan) -->
                    <div class="w-full pl-3 pr-1 flex flex-col justify-center">
                        <div class="text-[10px] text-brand-600 font-bold mb-1 flex items-center gap-1">
                            <i class='bx bx-calendar'></i> {{ $post->published_at ? $post->published_at->format('d M Y') : $post->created_at->format('d M Y') }}
                        </div>
                        <h3 class="line-clamp-2 text-xs font-bold text-gray-900 leading-snug group-hover:text-brand-600 transition-colors">
                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                        </h3>
                    </div>
                </div>
                @endforeach
            </div>

        </div>
        @endif

    </main>

    <!-- Modal Form Hubungi Kami -->
    <x-contact-modal />

    <!-- Footer -->
    <x-footer />

    <!-- Login Modal (Pop-up Mode) -->
    <div x-show="loginModalOpen" class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto overflow-x-hidden bg-gray-900/50 backdrop-blur-sm p-4 sm:p-0" x-cloak>
        <!-- Modal Backdrop -->
        <div class="fixed inset-0" @click="loginModalOpen = false"></div>
        
        <!-- Modal Content -->
        <div x-show="loginModalOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 overflow-hidden z-10 border border-brand-100">
             
            <!-- Decorative Blue/Cyan header bar -->
            <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-blue-500 to-cyan-500"></div>
            
            <div class="absolute top-4 right-4">
                <button @click="loginModalOpen = false" aria-label="Tutup Modal Login" class="text-gray-400 hover:text-gray-600 focus:outline-none p-1 rounded-full hover:bg-gray-100 transition">
                    <i class='bx bx-x text-2xl'></i>
                </button>
            </div>

            <div class="text-center mb-6 mt-1">
                <img src="{{ asset('images/LKtech.webp') }}" alt="LKTech" class="h-16 sm:h-20 w-auto object-contain mx-auto mb-3 drop-shadow-sm hover:scale-105 transition-transform" width="800" height="953" loading="lazy" decoding="async">
                <h3 class="text-2xl font-black text-gray-800">Masuk ke Sistem</h3>
                <p class="text-sm text-gray-500 mt-1">Silakan masukkan kredensial Anda</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class='bx bx-envelope text-gray-400 text-lg'></i>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm transition-all bg-gray-50 hover:bg-white focus:bg-white @error('email') border-red-500 @enderror" placeholder="admin@lktech.com">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-[11px] mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class='bx bx-lock-alt text-gray-400 text-lg'></i>
                        </div>
                        <input id="password" type="password" name="password" required
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm transition-all bg-gray-50 hover:bg-white focus:bg-white @error('password') border-red-500 @enderror" placeholder="••••••••">
                    </div>
                    @error('password')
                        <p class="text-red-500 text-[11px] mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between mt-2">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-brand-600 shadow-sm focus:border-brand-300 focus:ring focus:ring-brand-200 focus:ring-opacity-50" name="remember">
                        <span class="ml-2 text-xs font-medium text-gray-600">Ingat Saya</span>
                    </label>
                    
                    @if (Route::has('password.request'))
                        <a class="text-xs font-semibold text-brand-600 hover:text-brand-800" href="{{ route('password.request') }}">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-brand-600 hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-colors">
                        Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Global Toast using Alpine -->
    <div x-data="{ showToast: false, toastMessage: '' }" 
         x-init="@if(session('success')) setTimeout(() => { $dispatch('show-toast', { message: '{{ session('success') }}' }) }, 500); @endif"
         @show-toast.window="toastMessage = $event.detail.message; showToast = true; setTimeout(() => showToast = false, 3000)"
         class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[110]" x-cloak>
        <div x-show="showToast"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-4"
             class="bg-gray-800 text-white px-4 py-2.5 rounded-full shadow-xl border border-gray-700 text-xs font-semibold flex items-center gap-2">
            <i class='bx bx-check-circle text-emerald-400 text-base'></i>
            <span x-text="toastMessage"></span>
        </div>
    </div>
    
    <script>
        function shareProduct(url) {
            if (navigator.share) {
                navigator.share({
                    title: 'Cek produk ini di LKTech!',
                    url: url
                }).catch(err => {
                    if (err.name !== 'AbortError') console.error(err);
                });
            } else {
                navigator.clipboard.writeText(url).then(() => {
                    window.dispatchEvent(new CustomEvent('show-toast', { detail: { message: 'Tautan produk berhasil disalin' } }));
                }).catch(console.error);
            }
        }
    </script>
    <!-- Mobile Bottom Navigation -->
    <x-mobile-bottom-nav />

    <!-- Floating Video Widget -->
    @php
        $activeVideo = \App\Models\PromoVideo::where('is_active', true)->latest()->first();
    @endphp

    @if($activeVideo)
    <div id="floatingVideoWidget" 
         class="fixed z-[9999] bg-black rounded-xl shadow-2xl overflow-hidden border-2 border-blue-600 pointer-events-none
                top-[65%] -translate-y-1/2 left-3 w-[140px] h-[180px] 
                sm:left-6 sm:w-[180px] sm:h-[190px] transition-all duration-300">
        
        <!-- Area Drag (Geser) -->
        <div id="dragHandle" class="absolute top-0 left-0 w-full h-10 z-20 cursor-move pointer-events-auto bg-gradient-to-b from-black/50 to-transparent" title="Geser Video">
            <div class="absolute top-0.5 left-1/2 -translate-x-1/2 w-8 h-1 bg-white/50 rounded-full"></div>
        </div>

        <div class="absolute top-2 left-1.5 right-1.5 flex justify-between items-center z-30 pointer-events-none gap-1">
            
            @if($activeVideo->target_url)
                <a href="{{ $activeVideo->target_url }}" 
                   target="_blank" 
                   title="{{ $activeVideo->title }}"
                   class="pointer-events-auto bg-red-600 hover:bg-red-700 text-white text-[8px] sm:text-[10px] font-bold px-2 py-0.5 rounded-full tracking-wide shadow flex items-center gap-1 max-w-[70%] transition">
                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="truncate">{{ $activeVideo->title }}</span>
                    <span class="text-[8px] sm:text-[9px] shrink-0">➔</span>
                </a>
            @else
                <div class="bg-red-600/90 text-white text-[8px] sm:text-[10px] font-bold px-2 py-0.5 rounded-full tracking-wide shadow flex items-center gap-1 max-w-[70%]">
                    <svg class="w-2.5 h-2.5 sm:w-3 sm:h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="truncate">{{ $activeVideo->title }}</span>
                </div>
            @endif

            <button onclick="closeVideoWidget()" aria-label="Tutup Video Promo"
                    class="pointer-events-auto bg-black/60 hover:bg-red-600 text-white rounded-full w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center text-[10px] sm:text-xs transition-colors shrink-0">
                ✕
            </button>
        </div>



        @if(preg_match('/\.(mp4|webm)$/i', $activeVideo->video_path))
            <video id="promoVideo" 
                   class="w-full h-full object-cover bg-black pointer-events-auto" 
                   controls 
                   preload="metadata" 
                   playsinline>
                <source src="{{ asset('storage/' . str_replace('public/', '', $activeVideo->video_path)) }}" type="video/mp4">
            </video>
        @else
            <img width="800" height="800" loading="lazy" id="promoVideo" src="{{ asset('storage/' . str_replace('public/', '', $activeVideo->video_path)) }}" class="w-full h-full object-cover bg-black pointer-events-auto">
        @endif
    </div>

    <script>
    // Fungsi Tutup Widget
    function closeVideoWidget() {
        const widget = document.getElementById('floatingVideoWidget');
        const promoVideo = document.getElementById('promoVideo');
        if (widget) {
            if (promoVideo && promoVideo.tagName.toLowerCase() === 'video') promoVideo.pause();
            widget.style.display = 'none';
            sessionStorage.setItem('promo_closed', 'true');
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        if (sessionStorage.getItem('promo_closed') === 'true') {
            const widget = document.getElementById('floatingVideoWidget');
            if (widget) widget.style.display = 'none';
        }

        // Logika Drag Widget
        const widget = document.getElementById('floatingVideoWidget');
        const dragHandle = document.getElementById('dragHandle');

        if (widget && dragHandle) {
            let isDragging = false;
            let startX, startY, initialLeft, initialTop;

            const onDragStart = (e) => {
                if (e.target.closest('a') || e.target.closest('button')) return;
                isDragging = true;
                
                const rect = widget.getBoundingClientRect();
                
                // Hapus class tailwind yang bisa konflik dengan inline style
                widget.classList.remove('top-[65%]', '-translate-y-1/2', 'left-3', 'sm:left-6', 'transition-all');
                
                widget.style.left = rect.left + 'px';
                widget.style.top = rect.top + 'px';

                const clientX = e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
                const clientY = e.type.includes('mouse') ? e.clientY : e.touches[0].clientY;

                startX = clientX;
                startY = clientY;
                initialLeft = parseInt(widget.style.left || 0, 10);
                initialTop = parseInt(widget.style.top || 0, 10);

                document.addEventListener('mousemove', onDragMove);
                document.addEventListener('mouseup', onDragEnd);
                document.addEventListener('touchmove', onDragMove, { passive: false });
                document.addEventListener('touchend', onDragEnd);
            };

            const onDragMove = (e) => {
                if (!isDragging) return;
                e.preventDefault();

                const clientX = e.type.includes('mouse') ? e.clientX : e.touches[0].clientX;
                const clientY = e.type.includes('mouse') ? e.clientY : e.touches[0].clientY;

                const dx = clientX - startX;
                const dy = clientY - startY;

                let newLeft = initialLeft + dx;
                let newTop = initialTop + dy;

                const maxX = window.innerWidth - widget.offsetWidth;
                const maxY = window.innerHeight - widget.offsetHeight;

                if (newLeft < 0) newLeft = 0;
                if (newLeft > maxX) newLeft = maxX;
                if (newTop < 0) newTop = 0;
                if (newTop > maxY) newTop = maxY;

                widget.style.left = newLeft + 'px';
                widget.style.top = newTop + 'px';
            };

            const onDragEnd = () => {
                isDragging = false;
                document.removeEventListener('mousemove', onDragMove);
                document.removeEventListener('mouseup', onDragEnd);
                document.removeEventListener('touchmove', onDragMove);
                document.removeEventListener('touchend', onDragEnd);
            };

            dragHandle.addEventListener('mousedown', onDragStart);
            dragHandle.addEventListener('touchstart', onDragStart, { passive: false });
        }
    });
    </script>
    @endif

    <script>
    (function() {
        function initVideoObserver() {
            if (!('IntersectionObserver' in window)) return;
            const videoObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    const video = entry.target;
                    if (entry.isIntersecting) {
                        if (!video.src && video.dataset.src) {
                            video.src = video.dataset.src;
                            video.load();
                        }
                        video.play().catch(() => {});
                    } else {
                        video.pause();
                    }
                });
            }, { rootMargin: '50px', threshold: 0.25 });

            document.querySelectorAll('.product-video-preview').forEach(v => videoObserver.observe(v));
        }

        if ('requestIdleCallback' in window) {
            requestIdleCallback(initVideoObserver);
        } else {
            window.addEventListener('load', initVideoObserver);
        }

        const partnerGrid = document.getElementById('partnerStripGrid');
        const prevBtn = document.getElementById('partnerStripPrev');
        const nextBtn = document.getElementById('partnerStripNext');

        if (partnerGrid && prevBtn && nextBtn) {
            const updateArrowEdges = () => {
                const maxScroll = Math.max(0, partnerGrid.scrollWidth - partnerGrid.clientWidth);
                prevBtn.classList.toggle('is-edge', partnerGrid.scrollLeft <= 6);
                nextBtn.classList.toggle('is-edge', partnerGrid.scrollLeft >= maxScroll - 6);
            };

            prevBtn.addEventListener('click', () => {
                partnerGrid.scrollBy({ left: -170, behavior: 'smooth' });
            });
            nextBtn.addEventListener('click', () => {
                partnerGrid.scrollBy({ left: 170, behavior: 'smooth' });
            });

            partnerGrid.addEventListener('scroll', updateArrowEdges, { passive: true });
            window.addEventListener('resize', updateArrowEdges);
            updateArrowEdges();
        }
    })();
    </script>
</body>
</html>






