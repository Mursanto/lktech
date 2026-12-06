<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LKClean – Jasa Cuci &amp; Laundry Sepatu Bogor (Tanah Sereal) | LKTech</title>
    <meta name="description" content="LKClean Shoes Laundry by LKTech Tanah Sereal Bogor – Jasa cuci sepatu profesional (Easy Clean, Basic Clean, Deep Clean, Premium Clean), reglue, dan perawatan kulit & suede. Gratis pickup & delivery < 2 km.">
    <meta name="keywords" content="laundry sepatu bogor, cuci sepatu bogor, LKClean, cuci sepatu tanah sereal, laundry sepatu murah bogor, deep clean sepatu bogor, perawatan suede bogor, reglue sepatu bogor, cuci sepatu antar jemput bogor, LKTech">
    <meta name="author" content="LKClean - LKTech Indonesia">
    <meta name="robots" content="index, follow">
    <meta name="geo.region" content="ID-JB">
    <meta name="geo.placename" content="Kota Bogor, Jawa Barat">
    <link rel="canonical" href="{{ route('laundry-sepatu') }}">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('laundry-sepatu') }}">
    <meta property="og:site_name" content="LKTech Indonesia">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="LKClean – Shoes Laundry Be Happy | Cuci Sepatu Bogor">
    <meta property="og:description" content="Sepatu kotor? Biar LKClean yang bereskan! Cuci bersih, wangi, perawatan per bahan (Easy, Basic, Deep, Premium Clean), gratis jemput-antar < 2 km area Tanah Sereal, Bogor.">
    <meta property="og:image" content="{{ asset('images/lkclean/logo-lkclean.webp') }}">
    <meta property="og:image:alt" content="Logo LKClean Shoes Laundry Be Happy – LKTech Bogor">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="LKClean – Jasa Cuci &amp; Laundry Sepatu Bogor | LKTech">
    <meta name="twitter:description" content="Cuci sepatu profesional mulai Rp 25.000 di Tanah Sereal, Bogor. Gratis pickup &amp; delivery radius < 2 km.">
    <meta name="twitter:image" content="{{ asset('images/lkclean/logo-lkclean.webp') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/webp" href="{{ asset('images/lkclean/logo-lkclean-sm.webp') }}">

    @php
        $lkcleanSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'DryCleaningOrLaundry',
                    '@id' => route('laundry-sepatu') . '#business',
                    'name' => 'LKClean – Shoes Laundry & Care Bogor',
                    'alternateName' => 'LKClean',
                    'description' => 'Jasa cuci dan perawatan sepatu profesional di Tanah Sereal, Kota Bogor. Melayani Easy Clean, Basic Clean, Deep Clean, Premium Clean, reglue, serta perawatan kulit & suede dengan gratis pickup & delivery < 2 km.',
                    'url' => route('laundry-sepatu'),
                    'logo' => asset('images/lkclean/logo-lkclean.webp'),
                    'image' => asset('images/lkclean/logo-lkclean.webp'),
                    'telephone' => '+628567354046',
                    'priceRange' => 'Rp 10.000 - Rp 55.000',
                    'parentOrganization' => [
                        '@type' => 'Organization',
                        'name' => 'LKTech Indonesia',
                        'url' => url('/'),
                    ],
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Villa Mutiara 1 Sektor 2 BLOK i-18 No. 03, Mekarwangi',
                        'addressLocality' => 'Tanah Sereal, Kota Bogor',
                        'addressRegion' => 'Jawa Barat',
                        'postalCode' => '16168',
                        'addressCountry' => 'ID',
                    ],
                    'areaServed' => [
                        '@type' => 'City',
                        'name' => 'Bogor',
                    ],
                    'openingHoursSpecification' => [
                        [
                            '@type' => 'OpeningHoursSpecification',
                            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                            'opens' => '09:00',
                            'closes' => '17:00',
                        ],
                    ],
                    'hasOfferCatalog' => [
                        '@type' => 'OfferCatalog',
                        'name' => 'Layanan Cuci & Perawatan Sepatu LKClean',
                        'itemListElement' => [
                            ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => '25000', 'itemOffered' => ['@type' => 'Service', 'name' => 'Easy Clean', 'description' => 'Cuci sandal, slip-on, dan flat shoes']],
                            ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => '30000', 'itemOffered' => ['@type' => 'Service', 'name' => 'Basic Clean', 'description' => 'Cuci upper & midsole untuk kotoran ringan sampai sedang']],
                            ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => '45000', 'itemOffered' => ['@type' => 'Service', 'name' => 'Deep Clean', 'description' => 'Cuci detail menyeluruh upper, midsole, outsole & insole untuk kotoran berat dan bau']],
                            ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => '55000', 'itemOffered' => ['@type' => 'Service', 'name' => 'Premium Clean', 'description' => 'Extra deep clean & detailing dengan anti-bakteri + parfum refresher']],
                            ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => '15000', 'itemOffered' => ['@type' => 'Service', 'name' => 'Express 1 Hari', 'description' => 'Tambahan layanan kilat selesai dalam 1 hari']],
                            ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => '15000', 'itemOffered' => ['@type' => 'Service', 'name' => 'Leather & Suede Treatment', 'description' => 'Perawatan khusus bahan kulit & suede agar tetap lembut']],
                        ],
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'Berapa lama sepatu saya selesai dicuci?',
                            'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Layanan reguler (Easy Clean, Basic Clean, Deep Clean, Premium Clean) selesai dalam 3 hari. Jika butuh cepat, tersedia layanan Express 1 Hari (+Rp 15.000) selesai di hari yang sama.'],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Layanan mana yang cocok untuk sepatu saya?',
                            'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Cukup kirimkan foto sepatu Anda via WhatsApp ke 0856-7354-046. Tim LKClean akan mengecek bahan dan tingkat kotoran lalu merekomendasikan paket yang paling sesuai.'],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Berapa ongkos pickup & delivery (antar-jemput)?',
                            'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Gratis untuk jarak di bawah 2 km dari workshop LKTech di Villa Mutiara 1 Sektor 2, Mekarwangi, Tanah Sereal, Bogor. Di atas 2 km dikenakan tarif Rp 10.000 per km.'],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Bagaimana cara pembayarannya?',
                            'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Pembayaran dapat dilakukan setelah sepatu selesai via QRIS, DANA, GoPay, Transfer Bank, atau Tunai.'],
                        ],
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'LKClean – Laundry Sepatu Bogor', 'item' => route('laundry-sepatu')],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($lkcleanSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Explicit LKClean Styles (guaranteed high contrast, smooth animations & full mobile responsiveness) --}}
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f9ff; color: #1f2937; overflow-x: hidden; }

        .container-lk {
            width: 100%;
            max-width: 1400px;
            margin-left: auto;
            margin-right: auto;
        }
        .text-navy-lk { color: #003b8e; }
        .text-cyan-lk { color: #0891b2; }
        .bg-sky-soft { background-color: #f0f7ff; }
        .border-sky-soft { border-color: #dbeafe; }

        .hero-lkclean {
            background: linear-gradient(135deg, #001a42 0%, #003b8e 42%, #0284c7 80%, #0891b2 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-lkclean::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .hero-inner {
            padding-top: 1.75rem;
            padding-bottom: 4.5rem;
        }
        @media (min-width: 768px) {
            .hero-inner {
                padding-top: 2.25rem;
                padding-bottom: 5.5rem;
            }
        }

        @keyframes shimmerClean {
            0%   { background-position: -200% center; }
            100% { background-position:  200% center; }
        }
        .text-shimmer-cyan {
            background: linear-gradient(90deg, #a5f3fc, #ffffff, #67e8f9, #ffffff, #a5f3fc);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmerClean 3.5s linear infinite;
        }

        @keyframes floatLogo {
            0%, 100% { transform: translateY(0px); }
            50%      { transform: translateY(-8px); }
        }
        .logo-float {
            animation: floatLogo 3.2s ease-in-out infinite;
            will-change: transform;
        }

        .logo-box-lk {
            width: 196px;
            height: 196px;
            border: 3px solid rgba(103, 232, 249, 0.55);
            box-shadow: 0 0 40px rgba(34, 211, 238, 0.28), 0 20px 50px rgba(0, 0, 0, 0.35);
        }
        @media (min-width: 640px) {
            .logo-box-lk {
                width: 215px;
                height: 215px;
            }
        }

        .badge-hero-red {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #ffffff;
        }
        .badge-hero-green {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
        }

        .ticker-lkclean {
            background: linear-gradient(90deg, #003b8e 0%, #0891b2 50%, #003b8e 100%);
            color: #ffffff;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        @keyframes tickerClean {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .ticker-inner {
            display: inline-block;
            animation: tickerClean 24s linear infinite;
            white-space: nowrap;
            will-change: transform;
        }
        .ticker-inner:hover { animation-play-state: paused; }

        /* Smooth Interactive Card Elevations */
        .lk-card-hover {
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.32s ease, border-color 0.32s ease;
        }
        .lk-card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 36px -12px rgba(0, 59, 142, 0.16);
        }

        /* Consistent 4:3 Thumbnail Aspect Ratio */
        .pkg-thumb {
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background-color: #f1f5f9;
        }
        .pkg-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .lk-card-hover:hover .pkg-thumb img {
            transform: scale(1.06);
        }

        /* Package Cards */
        .pkg-card-normal {
            background-color: #f8fbff;
            color: #1f2937;
            border: 1px solid #dbeafe;
        }
        .pkg-card-featured {
            background: linear-gradient(160deg, #002b6b 0%, #003b8e 55%, #0369a1 100%);
            color: #ffffff;
            border: 2px solid #22d3ee;
            box-shadow: 0 18px 36px -10px rgba(0, 59, 142, 0.35);
        }
        .pkg-badge-featured {
            background-color: #22d3ee;
            color: #002255;
        }
        .pkg-badge-normal {
            background-color: #003b8e;
            color: #ffffff;
        }
        .btn-pkg-normal {
            background-color: #003b8e;
            color: #ffffff;
            transition: background-color 0.25s ease, transform 0.2s ease;
        }
        .btn-pkg-normal:hover {
            background-color: #0284c7;
            transform: translateY(-1px);
        }
        .btn-pkg-featured {
            background-color: #ffffff;
            color: #003b8e;
            transition: background-color 0.25s ease, transform 0.2s ease;
        }
        .btn-pkg-featured:hover {
            background-color: #ecfeff;
            transform: translateY(-1px);
        }

        /* Addon Cards */
        .addon-card {
            background-color: #f0f7ff;
            border: 1px solid #dbeafe;
            transition: border-color 0.25s ease, transform 0.25s ease, box-shadow 0.25s ease;
        }
        .addon-card:hover {
            border-color: #38bdf8;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px -10px rgba(8, 145, 178, 0.18);
        }

        /* Filter Tabs */
        .filter-btn {
            background-color: #ffffff;
            color: #003b8e;
            border: 2px solid #bfdbfe;
            transition: all 0.25s ease;
        }
        .filter-btn:hover {
            background-color: #eff6ff;
        }
        .filter-btn.is-active {
            background-color: #003b8e;
            color: #ffffff;
            border-color: #003b8e;
            box-shadow: 0 4px 12px rgba(0, 59, 142, 0.25);
        }

        /* Why Section */
        .why-lkclean {
            background: linear-gradient(135deg, #002255 0%, #003b8e 52%, #0891b2 100%);
            color: #ffffff;
        }
        .why-card {
            background-color: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.24);
            backdrop-filter: blur(8px);
            transition: transform 0.3s ease, background-color 0.3s ease;
        }
        .why-card:hover {
            transform: translateY(-4px);
            background-color: rgba(255, 255, 255, 0.17);
        }
        .why-icon-box {
            background-color: rgba(34, 211, 238, 0.2);
            color: #67e8f9;
        }

        /* Hero 3-Column Layout: Left Text | Center Logo | Right Policy Box */
        .hero-3col {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            align-items: stretch;
        }
        @media (min-width: 1024px) {
            .hero-3col {
                grid-template-columns: minmax(0, 1.05fr) auto minmax(0, 1.15fr);
                gap: 1.5rem;
            }
        }

        /* Mobile-only Hero & CTA Simplification (desktop untouched) */
        .hero-top-badge { display: none; }
        @media (min-width: 768px) {
            .hero-top-badge { display: inline-flex; }
        }

        .hero-cta-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            width: 100%;
            margin-bottom: 0.85rem;
        }
        .hero-cta-row a {
            padding: 0.62rem 0.5rem !important;
            font-size: clamp(0.68rem, 3.1vw, 0.78rem);
            white-space: nowrap;
            justify-content: center;
            gap: 0.35rem;
            width: 100%;
        }
        @media (min-width: 640px) {
            .hero-cta-row {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: center;
                gap: 0.75rem;
                margin-bottom: 1rem;
            }
            .hero-cta-row a {
                padding: 0.65rem 1.25rem !important;
                font-size: 0.875rem;
                width: auto;
                gap: 0.5rem;
            }
        }
        @media (min-width: 1024px) {
            .hero-cta-row { justify-content: flex-start; }
        }

        .hero-features-desktop { display: none; }
        .hero-features-mobile {
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
            flex: 1;
            min-width: 0;
        }
        .hero-logo-stage {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 0.75rem;
            padding: 0.6rem 0;
            width: 100%;
        }
        .hero-float-pill {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.46rem 0.65rem;
            border-radius: 0.75rem;
            background: rgba(255, 255, 255, 0.11);
            border: 1px solid rgba(103, 232, 249, 0.28);
            box-shadow: 0 6px 16px rgba(0, 18, 51, 0.22);
            backdrop-filter: blur(8px);
            color: #e0f2fe;
            font-size: clamp(0.67rem, 2.85vw, 0.76rem);
            font-weight: 600;
            line-height: 1.25;
            animation: floatLogo 3.6s ease-in-out infinite;
        }
        .hero-float-pill-d2 { animation-delay: 0.45s; }
        .hero-float-pill-d3 { animation-delay: 0.9s; }

        @media (max-width: 639px) {
            .hero-inner {
                padding-top: 1.15rem;
                padding-bottom: 4.1rem;
            }
            .logo-box-lk {
                width: 124px;
                height: 124px;
                padding: 0.5rem !important;
                border-radius: 1.25rem !important;
                border-width: 2.5px;
                flex-shrink: 0;
            }
            .logo-box-lk .badge-hero-red {
                font-size: 9px !important;
                padding: 2px 8px !important;
                top: -9px !important;
                left: -4px !important;
            }
            .logo-box-lk .badge-hero-green {
                font-size: 9px !important;
                padding: 2px 8px !important;
                bottom: -9px !important;
                left: -4px !important;
            }
            .hero-policy-title {
                font-size: clamp(0.76rem, 3.85vw, 0.95rem) !important;
                white-space: nowrap;
                letter-spacing: -0.02em;
            }
            .hero-tagline {
                font-size: clamp(0.55rem, 2.35vw, 0.7rem) !important;
                letter-spacing: 0.01em !important;
                white-space: nowrap;
            }
            .stats-card {
                padding: 0.65rem 0.7rem !important;
                gap: 0.5rem !important;
            }
            .stats-icon {
                width: 2.15rem !important;
                height: 2.15rem !important;
                font-size: 1.15rem !important;
                border-radius: 0.625rem !important;
            }
            .stats-title {
                font-size: clamp(0.72rem, 3.1vw, 0.82rem) !important;
                line-height: 1.2 !important;
                white-space: nowrap;
            }
            .stats-sub {
                font-size: clamp(0.62rem, 2.5vw, 0.7rem) !important;
                line-height: 1.25 !important;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }
            .policy-grid {
                gap: 0.5rem !important;
            }
            .policy-card {
                flex-direction: row !important;
                align-items: center !important;
                text-align: left !important;
                gap: 0.7rem;
                padding: 0.6rem 0.75rem !important;
            }
            .policy-icon {
                width: 2.25rem !important;
                height: 2.25rem !important;
                margin-bottom: 0 !important;
                flex-shrink: 0;
                box-shadow: 0 0 12px rgba(245, 158, 11, 0.32);
            }
            .policy-content {
                flex: 1;
                min-width: 0;
            }
        }
        @media (min-width: 1024px) {
            .hero-features-desktop { display: flex; }
            .hero-features-mobile { display: none; }
            .hero-logo-stage {
                justify-content: center;
                padding-top: 0.75rem;
                padding-bottom: 0.75rem;
            }
        }

        .cta-btn-row {
            display: grid;
            grid-template-columns: 1.14fr 0.96fr;
            gap: 0.5rem;
            width: 100%;
        }
        .cta-btn-row a {
            padding: 0.65rem 0.45rem !important;
            font-size: clamp(0.64rem, 2.85vw, 0.78rem) !important;
            white-space: nowrap;
            justify-content: center;
            gap: 0.3rem;
            width: 100%;
        }
        @media (min-width: 640px) {
            .cta-btn-row {
                display: flex;
                flex-wrap: wrap;
                gap: 0.75rem;
                width: auto;
            }
            .cta-btn-row a {
                padding: 0.75rem 1.4rem !important;
                font-size: 0.875rem !important;
                width: auto;
                gap: 0.5rem;
            }
        }

        /* Bottom CTA */
        .cta-lkclean {
            background: linear-gradient(135deg, #001f4d 0%, #003b8e 50%, #0891b2 100%);
            color: #ffffff;
        }

        /* Subtle Scroll Reveal Animation */
        .reveal-item {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1), transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-item.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        @media (prefers-reduced-motion: reduce) {
            .reveal-item { opacity: 1; transform: none; transition: none; }
        }

        .lightbox-overlay {
            position: fixed; inset: 0;
            background: rgba(2, 18, 44, 0.92);
            z-index: 9999;
            display: flex; align-items: center; justify-content: center;
            padding: 1rem;
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased flex flex-col min-h-screen"
      x-data="{ lightboxOpen: false, lightboxSrc: '', lightboxCaption: '', baFilter: 'all', openFaq: 1 }">

    <x-navbar />

    <main class="flex-grow w-full pb-20 md:pb-0 overflow-x-hidden">

        {{-- ─── HERO SECTION ─── --}}
        <section class="hero-lkclean flex items-center relative">
            <div class="absolute top-0 right-0 w-96 h-96 rounded-full blur-3xl opacity-25 pointer-events-none" style="background-color: #22d3ee;"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full blur-3xl opacity-20 pointer-events-none" style="background-color: #3b82f6;"></div>

            <div class="container-lk px-4 sm:px-6 lg:px-8 relative z-10 hero-inner">
                <div class="hero-3col">

                    {{-- Kiri: Teks Utama --}}
                    <div class="text-center lg:text-left flex flex-col justify-between py-1">
                        <div>
                            <div class="hero-top-badge flex-wrap items-center justify-center lg:justify-start gap-2 px-3 py-1 rounded-full mb-3 text-xs font-semibold"
                                 style="background-color: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.28); color: #e0f2fe;">
                                <span class="flex items-center gap-1"><i class='bx bx-check-shield text-sm' style="color: #67e8f9;"></i> Unit Usaha LKTech Indonesia</span>
                                <span style="color: rgba(255,255,255,0.35);">•</span>
                                <span class="flex items-center gap-1"><i class='bx bx-map text-sm' style="color: #67e8f9;"></i> Tanah Sereal, Bogor</span>
                            </div>

                            <h1 class="font-black font-montserrat text-white leading-tight mb-2 tracking-tight"
                                style="font-size: clamp(1.55rem, 2.3vw, 2.15rem);">
                                Sepatu Kotor? <br class="hidden sm:block">
                                <span class="text-shimmer-cyan">LKClean Solusinya!</span>
                            </h1>

                            <p class="hero-tagline font-bold text-xs tracking-wide uppercase mb-2" style="color: #67e8f9;">
                                Shoes Laundry Be Happy — Bersih, Wangi &amp; Terawat
                            </p>

                            <p class="text-xs sm:text-sm leading-relaxed mb-4 max-w-lg mx-auto lg:mx-0" style="color: rgba(255,255,255,0.92);">
                                Kami cuci, rawat sesuai karakter material sepatu, dan antar kembali sepatu kesayanganmu.
                                Bersih, wangi, bebas bakteri, dengan standar perawatan profesional dari <strong>LKClean – LKTech Indonesia</strong>.
                            </p>
                        </div>

                        <div>
                            {{-- CTA Buttons --}}
                            <div class="hero-cta-row">
                                <a href="https://wa.me/628567354046?text=Halo%20LKClean%20LKTech%2C%20saya%20ingin%20order%20laundry%20sepatu."
                                   target="_blank" rel="noopener"
                                   class="inline-flex items-center justify-center gap-2 py-2.5 px-5 text-white font-bold rounded-xl transition-all shadow-lg text-xs sm:text-sm hover:opacity-95"
                                   style="background-color: #10b981;">
                                    <i class='bx bxl-whatsapp text-base sm:text-lg'></i> Order via WhatsApp
                                </a>
                                <a href="#layanan"
                                   class="inline-flex items-center justify-center gap-2 py-2.5 px-4 text-white font-bold rounded-xl transition-all text-xs sm:text-sm hover:bg-white/25"
                                   style="background-color: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.35);">
                                    <i class='bx bx-purchase-tag-alt text-sm sm:text-base'></i> Lihat Daftar Harga
                                </a>
                            </div>

                            <div class="hero-features-desktop flex-wrap items-center justify-center lg:justify-start text-xs font-medium" style="color: #e0f2fe; gap: 14px;">
                                <span class="flex items-center gap-1"><i class='bx bxs-truck text-sm' style="color: #67e8f9;"></i> Gratis Pickup &lt; 2 km</span>
                                <span class="flex items-center gap-1"><i class='bx bx-time-five text-sm' style="color: #67e8f9;"></i> Reguler 3 Hari / Express 1 Hari</span>
                                <span class="flex items-center gap-1"><i class='bx bx-qr text-sm' style="color: #67e8f9;"></i> QRIS &amp; Invoice Digital</span>
                            </div>
                        </div>
                    </div>

                    {{-- Tengah: Logo LKClean (+ Info Melayang di Kanan pada Mobile) --}}
                    <div class="hero-logo-stage">
                        <div class="relative logo-float bg-white rounded-3xl p-3 shadow-2xl flex items-center justify-center logo-box-lk">
                            <img src="{{ asset('images/lkclean/logo-lkclean.webp') }}"
                                 alt="Logo LKClean Shoes Laundry Be Happy"
                                 width="460" height="460"
                                 fetchpriority="high"
                                 class="w-full h-full object-contain">

                            {{-- Badge Sudut Kiri Atas --}}
                            <div class="badge-hero-red absolute font-extrabold px-3 py-1 rounded-full shadow-lg flex items-center gap-1 whitespace-nowrap"
                                 style="top: -13px; left: -10px; z-index: 20; font-size: 11px;">
                                <i class='bx bxs-star'></i> Kinclong Seperti Baru!
                            </div>

                            {{-- Badge Sudut Kiri Bawah --}}
                            <div class="badge-hero-green absolute font-extrabold px-3 py-1 rounded-full shadow-lg flex items-center gap-1 whitespace-nowrap"
                                 style="bottom: -13px; left: -10px; z-index: 20; font-size: 11px;">
                                <i class='bx bx-cycling'></i> Gratis Jemput &lt; 2 km
                            </div>
                        </div>

                        {{-- Floating Info Pills (Kanan Logo pada Mobile) --}}
                        <div class="hero-features-mobile">
                            <div class="hero-float-pill">
                                <i class='bx bxs-truck text-sm shrink-0' style="color: #67e8f9;"></i>
                                <span>Gratis Pickup &lt; 2 km</span>
                            </div>
                            <div class="hero-float-pill hero-float-pill-d2">
                                <i class='bx bx-time-five text-sm shrink-0' style="color: #67e8f9;"></i>
                                <span>Reguler 3 Hari / Express 1 Hari</span>
                            </div>
                            <div class="hero-float-pill hero-float-pill-d3">
                                <i class='bx bx-qr text-sm shrink-0' style="color: #67e8f9;"></i>
                                <span>QRIS &amp; Invoice Digital</span>
                            </div>
                        </div>
                    </div>

                    {{-- Kanan: Tagline & Jaminan Layanan LKClean --}}
                    <div class="flex">
                        <div class="w-full h-full rounded-3xl p-4 sm:p-5 shadow-2xl flex flex-col justify-between"
                             style="background-color: rgba(2, 23, 58, 0.55); border: 1px solid rgba(103, 232, 249, 0.25); backdrop-filter: blur(10px);">
                            <div class="mb-3">
                                <h2 class="hero-policy-title font-montserrat font-black text-base sm:text-lg text-white uppercase tracking-tight leading-tight mb-1">
                                    Barangmu, Tanggung Jawab Kami
                                </h2>
                                <p class="leading-relaxed" style="color: #cbd5e1; font-size: 11px;">
                                    LKClean merupakan layanan perawatan dan cuci sepatu profesional dari LKTech yang dirancang untuk memberikan kemudahan, kenyamanan, dan hasil yang maksimal.
                                </p>
                            </div>

                            <div class="policy-grid grid grid-cols-1 sm:grid-cols-2 gap-3">
                                {{-- 1. Garansi Cuci Ulang --}}
                                <div class="policy-card rounded-xl p-3 text-center flex flex-col items-center"
                                     style="background-color: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14);">
                                    <div class="policy-icon w-8 h-8 rounded-full flex items-center justify-center text-base mb-1.5 shadow"
                                         style="background-color: #f59e0b; color: #111827;">
                                        <i class='bx bx-check-shield'></i>
                                    </div>
                                    <div class="policy-content">
                                        <h3 class="font-montserrat font-extrabold text-white uppercase tracking-wide mb-0.5" style="font-size: 11px;">
                                            Garansi Cuci Ulang
                                        </h3>
                                        <p class="leading-snug" style="color: #e2e8f0; font-size: 10.5px;">
                                            Jika hasilnya kurang memuaskan, kami tangani kembali tanpa biaya tambahan. *S&amp;K berlaku
                                        </p>
                                    </div>
                                </div>

                                {{-- 2. Konsultasi Gratis --}}
                                <div class="policy-card rounded-xl p-3 text-center flex flex-col items-center"
                                     style="background-color: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14);">
                                    <div class="policy-icon w-8 h-8 rounded-full flex items-center justify-center text-base mb-1.5 shadow"
                                         style="background-color: #f59e0b; color: #111827;">
                                        <i class='bx bx-support'></i>
                                    </div>
                                    <div class="policy-content">
                                        <h3 class="font-montserrat font-extrabold text-white uppercase tracking-wide mb-0.5" style="font-size: 11px;">
                                            Konsultasi Gratis
                                        </h3>
                                        <p class="leading-snug" style="color: #e2e8f0; font-size: 10.5px;">
                                            Dapatkan rekomendasi terbaik dari tim kami agar sepatu dirawat dengan metode paling tepat &amp; aman.
                                        </p>
                                    </div>
                                </div>

                                {{-- 3. Gratis Jemput & Antar (< 2 KM) --}}
                                <div class="policy-card rounded-xl p-3 text-center flex flex-col items-center"
                                     style="background-color: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14);">
                                    <div class="policy-icon w-8 h-8 rounded-full flex items-center justify-center text-base mb-1.5 shadow"
                                         style="background-color: #f59e0b; color: #111827;">
                                        <i class='bx bx-cycling'></i>
                                    </div>
                                    <div class="policy-content">
                                        <h3 class="font-montserrat font-extrabold text-white uppercase tracking-wide mb-0.5" style="font-size: 11px;">
                                            Gratis Jemput &amp; Antar
                                        </h3>
                                        <p class="leading-snug" style="color: #e2e8f0; font-size: 10.5px;">
                                            Layanan antar jemput gratis hingga radius 2 KM dari workshop LKTech Tanah Sereal, Bogor.
                                        </p>
                                    </div>
                                </div>

                                {{-- 4. Jaminan Garansi Layanan --}}
                                <div class="policy-card rounded-xl p-3 text-center flex flex-col items-center"
                                     style="background-color: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.14);">
                                    <div class="policy-icon w-8 h-8 rounded-full flex items-center justify-center text-base mb-1.5 shadow"
                                         style="background-color: #f59e0b; color: #111827;">
                                        <i class='bx bx-badge-check'></i>
                                    </div>
                                    <div class="policy-content">
                                        <h3 class="font-montserrat font-extrabold text-white uppercase tracking-wide mb-0.5" style="font-size: 11px;">
                                            Jaminan Garansi Layanan
                                        </h3>
                                        <p class="leading-snug" style="color: #e2e8f0; font-size: 10.5px;">
                                            Dikerjakan profesional per bahan dengan standar kualitas LKClean &amp; invoice resmi LKTech.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Bottom Wave --}}
            <div class="absolute bottom-0 left-0 right-0 leading-none pointer-events-none">
                <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                    <path d="M0 60L60 50C120 40 240 20 360 15C480 10 600 20 720 28C840 36 960 40 1080 38C1200 36 1320 28 1380 24L1440 20V60H0Z" fill="#003b8e"/>
                </svg>
            </div>
        </section>

        {{-- ─── SCROLLING TICKER ─── --}}
        <div class="ticker-lkclean py-3 overflow-hidden">
            <div class="ticker-inner inline-block font-bold text-xs sm:text-sm tracking-wide">
                <span class="mx-6">👟 Promo Easy Clean Rp 25.000</span>
                <span class="mx-6">✨ Basic Clean Rp 30.000</span>
                <span class="mx-6">🔥 Deep Clean Rp 45.000 (Favorit!)</span>
                <span class="mx-6">💎 Premium Clean Rp 55.000</span>
                <span class="mx-6">⚡ Express 1 Hari +Rp 15.000</span>
                <span class="mx-6">🧴 Lem Sepatu Rp 10.000 – Rp 20.000</span>
                <span class="mx-6">👞 Leather &amp; Suede Treatment +Rp 15.000</span>
                <span class="mx-6">🛵 Gratis Pickup &amp; Delivery &lt; 2 km (Tanah Sereal, Bogor)</span>
                {{-- Duplicate for seamless marquee --}}
                <span class="mx-6">👟 Promo Easy Clean Rp 25.000</span>
                <span class="mx-6">✨ Basic Clean Rp 30.000</span>
                <span class="mx-6">🔥 Deep Clean Rp 45.000 (Favorit!)</span>
                <span class="mx-6">💎 Premium Clean Rp 55.000</span>
                <span class="mx-6">⚡ Express 1 Hari +Rp 15.000</span>
                <span class="mx-6">🧴 Lem Sepatu Rp 10.000 – Rp 20.000</span>
                <span class="mx-6">👞 Leather &amp; Suede Treatment +Rp 15.000</span>
                <span class="mx-6">🛵 Gratis Pickup &amp; Delivery &lt; 2 km (Tanah Sereal, Bogor)</span>
            </div>
        </div>

        {{-- ─── HIGHLIGHT STATS STRIP ─── --}}
        <section class="bg-sky-soft py-8">
            <div class="container-lk px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
                    <div class="stats-card reveal-item lk-card-hover bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-sky-soft flex items-center gap-3">
                        <div class="stats-icon w-11 h-11 rounded-xl flex items-center justify-center text-2xl shrink-0" style="background-color: #eff6ff; color: #003b8e;">
                            <i class='bx bx-purchase-tag'></i>
                        </div>
                        <div class="min-w-0">
                            <p class="stats-title font-extrabold text-gray-900 text-sm sm:text-base leading-tight">Mulai Rp 25rb</p>
                            <p class="stats-sub text-xs text-gray-500 truncate">Harga Promo Pasang</p>
                        </div>
                    </div>
                    <div class="stats-card reveal-item lk-card-hover bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-sky-soft flex items-center gap-3">
                        <div class="stats-icon w-11 h-11 rounded-xl flex items-center justify-center text-2xl shrink-0" style="background-color: #ecfeff; color: #0891b2;">
                            <i class='bx bx-time'></i>
                        </div>
                        <div class="min-w-0">
                            <p class="stats-title font-extrabold text-gray-900 text-sm sm:text-base leading-tight">Siap 3 Hari</p>
                            <p class="stats-sub text-xs text-gray-500 truncate">Express 1 Hari Ada</p>
                        </div>
                    </div>
                    <div class="stats-card reveal-item lk-card-hover bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-sky-soft flex items-center gap-3">
                        <div class="stats-icon w-11 h-11 rounded-xl flex items-center justify-center text-2xl shrink-0" style="background-color: #ecfdf5; color: #059669;">
                            <i class='bx bx-cycling'></i>
                        </div>
                        <div class="min-w-0">
                            <p class="stats-title font-extrabold text-gray-900 text-sm sm:text-base leading-tight">Gratis Pickup</p>
                            <p class="stats-sub text-xs text-gray-500 truncate">Jarak &lt; 2 km</p>
                        </div>
                    </div>
                    <div class="stats-card reveal-item lk-card-hover bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-sky-soft flex items-center gap-3">
                        <div class="stats-icon w-11 h-11 rounded-xl flex items-center justify-center text-2xl shrink-0" style="background-color: #fef2f2; color: #dc2626;">
                            <i class='bx bx-shield-quarter'></i>
                        </div>
                        <div class="min-w-0">
                            <p class="stats-title font-extrabold text-gray-900 text-sm sm:text-base leading-tight">Aman Per Bahan</p>
                            <p class="stats-sub text-xs text-gray-500 truncate">Canvas, Kulit, Knit</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ─── LAYANAN & DAFTAR HARGA ─── --}}
        <section id="layanan" class="bg-white py-12 sm:py-16 border-y border-gray-100">
            <div class="container-lk px-4 sm:px-6 lg:px-8">
                <div class="reveal-item text-center mb-10 sm:mb-12">
                    <span class="inline-flex items-center gap-1.5 font-bold tracking-widest uppercase mb-2 px-3 py-1 rounded-full"
                          style="color: #dc2626; background-color: #fef2f2; border: 1px solid #fecaca; font-size: 10px;">
                        <i class='bx bxs-discount text-xs'></i> Promo Spesial &bull; Hemat Rp 10.000 / Pasang
                    </span>
                    <h2 class="font-montserrat text-2xl sm:text-4xl font-black text-gray-900 mb-3 tracking-tight">
                        Pilih Perawatan Sepatumu
                    </h2>
                    <p class="text-gray-500 text-xs sm:text-sm max-w-2xl mx-auto">
                        Harga promo spesial transparan sejak awal. Belum yakin pilih layanan mana? Kirim foto sepatumu via WhatsApp, kami bantu pilihkan yang paling pas.
                    </p>
                </div>

                @php
                    $packages = [
                        [
                            'name' => 'Easy Clean',
                            'original_price' => 'Rp 35.000',
                            'price' => 'Rp 25.000',
                            'unit' => '/ pasang',
                            'img' => 'images/lkclean/hero-before-after.webp',
                            'w' => 720,
                            'h' => 540,
                            'desc' => 'Untuk sandal, slip-on, dan flat shoes.',
                            'features' => ['1x proses cuci menyeluruh', 'Estimasi siap dalam 3 hari'],
                            'featured' => false,
                            'badge' => null,
                        ],
                        [
                            'name' => 'Basic Clean',
                            'original_price' => 'Rp 40.000',
                            'price' => 'Rp 30.000',
                            'unit' => '/ pasang',
                            'img' => 'images/lkclean/svc-basic.webp',
                            'w' => 640,
                            'h' => 640,
                            'desc' => 'Untuk kotoran ringan sampai sedang.',
                            'features' => ['1–2x cuci upper & midsole', 'Estimasi siap dalam 3 hari'],
                            'featured' => false,
                            'badge' => null,
                        ],
                        [
                            'name' => 'Deep Clean',
                            'original_price' => 'Rp 55.000',
                            'price' => 'Rp 45.000',
                            'unit' => '/ pasang',
                            'img' => 'images/lkclean/svc-deep.webp',
                            'w' => 640,
                            'h' => 640,
                            'desc' => 'Kotoran berat, noda membandel, dan bau.',
                            'features' => ['3–4x cuci detail menyeluruh', 'Noda & bau hilang tuntas', 'Upper, midsole, outsole & insole'],
                            'featured' => true,
                            'badge' => 'Paling Dicari',
                        ],
                        [
                            'name' => 'Premium Clean',
                            'original_price' => 'Rp 65.000',
                            'price' => 'Rp 55.000',
                            'unit' => '/ pasang',
                            'img' => 'images/lkclean/svc-premium.webp',
                            'w' => 640,
                            'h' => 640,
                            'desc' => 'Extra deep clean untuk sepatu kesayangan.',
                            'features' => ['Extra deep clean & detailing', 'Anti-bakteri + parfum refresher'],
                            'featured' => false,
                            'badge' => 'Terlengkap',
                        ],
                    ];
                @endphp

                {{-- 4 Main Package Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($packages as $pkg)
                    <article class="reveal-item lk-card-hover relative rounded-2xl overflow-hidden flex flex-col shadow-sm {{ $pkg['featured'] ? 'pkg-card-featured' : 'pkg-card-normal' }}">
                        @if($pkg['badge'])
                        <span class="absolute top-3 left-3 z-10 font-extrabold uppercase tracking-wider px-3 py-1 rounded-full shadow {{ $pkg['featured'] ? 'pkg-badge-featured' : 'pkg-badge-normal' }}"
                              style="font-size: 10px;">
                            {{ $pkg['badge'] }}
                        </span>
                        @endif

                        <div class="pkg-thumb">
                            <img src="{{ asset($pkg['img']) }}" alt="{{ $pkg['name'] }} LKClean" width="{{ $pkg['w'] }}" height="{{ $pkg['h'] }}" loading="lazy" decoding="async">
                        </div>

                        <div class="p-5 flex flex-col flex-1">
                            <h3 class="font-montserrat font-extrabold text-lg" style="color: {{ $pkg['featured'] ? '#ffffff' : '#111827' }};">
                                {{ $pkg['name'] }}
                            </h3>

                            {{-- Harga Promo Coret --}}
                            <div class="mt-2 mb-3">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span class="text-xs font-semibold line-through" style="color: {{ $pkg['featured'] ? '#93c5fd' : '#9ca3af' }};">
                                        {{ $pkg['original_price'] }}
                                    </span>
                                    <span class="font-extrabold uppercase px-2 py-0.5 rounded-full tracking-wide"
                                          style="font-size: 9px; {{ $pkg['featured'] ? 'background-color: #fde047; color: #0f172a;' : 'background-color: #fee2e2; color: #dc2626;' }}">
                                        Hemat 10rb
                                    </span>
                                </div>
                                <div class="flex items-baseline gap-1">
                                    <span class="font-montserrat font-black text-2xl" style="color: {{ $pkg['featured'] ? '#67e8f9' : '#003b8e' }};">
                                        {{ $pkg['price'] }}
                                    </span>
                                    <span class="text-xs" style="color: {{ $pkg['featured'] ? '#bfdbfe' : '#6b7280' }};">
                                        {{ $pkg['unit'] }}
                                    </span>
                                </div>
                            </div>

                            <p class="text-xs mb-3" style="color: {{ $pkg['featured'] ? '#e0f2fe' : '#6b7280' }};">
                                {{ $pkg['desc'] }}
                            </p>
                            <ul class="space-y-1.5 text-xs mb-5 flex-1">
                                @foreach($pkg['features'] as $feat)
                                <li class="flex items-start gap-1.5" style="color: {{ $pkg['featured'] ? '#ffffff' : '#374151' }};">
                                    <i class='bx bx-check-circle text-sm shrink-0 mt-0.5' style="color: {{ $pkg['featured'] ? '#67e8f9' : '#059669' }};"></i>
                                    <span>{{ $feat }}</span>
                                </li>
                                @endforeach
                            </ul>

                            <a href="https://wa.me/628567354046?text={{ urlencode('Halo LKClean LKTech, saya ingin pilih layanan ' . $pkg['name'] . ' (Harga Promo ' . $pkg['price'] . '/pasang).') }}"
                               target="_blank" rel="noopener"
                               class="w-full py-2.5 px-4 rounded-xl font-bold text-xs sm:text-sm text-center flex items-center justify-center gap-1.5 {{ $pkg['featured'] ? 'btn-pkg-featured' : 'btn-pkg-normal' }}"
                               style="padding-top: 0.65rem; padding-bottom: 0.65rem;">
                                <i class='bx bxl-whatsapp text-base'></i> Pilih {{ $pkg['name'] }}
                            </a>
                        </div>
                    </article>
                    @endforeach
                </div>

                {{-- Layanan Tambahan (Add-Ons) --}}
                <div class="reveal-item mt-10">
                    <h3 class="font-montserrat font-bold text-center text-gray-800 text-sm sm:text-base mb-5 uppercase tracking-wider">
                        Layanan Tambahan &amp; Perawatan Khusus
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="addon-card rounded-2xl p-4 flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-white shadow-sm flex items-center justify-center text-2xl shrink-0" style="color: #f59e0b;">
                                <i class='bx bxs-zap'></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-gray-900 text-xs sm:text-sm">Express 1 Hari</p>
                                <p class="text-xs mt-0.5">
                                    <span class="line-through mr-1" style="color: #9ca3af;">+Rp 25.000</span>
                                    <span class="text-navy-lk font-black">+Rp 15.000</span>
                                </p>
                                <p class="text-gray-600 mt-0.5" style="font-size: 11px;">Selesai di hari yang sama.</p>
                            </div>
                        </div>

                        <div class="addon-card rounded-2xl p-4 flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-white shadow-sm flex items-center justify-center text-2xl shrink-0" style="color: #ef4444;">
                                <i class='bx bx-droplet'></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-gray-900 text-xs sm:text-sm">Lem Sepatu</p>
                                <p class="text-xs mt-0.5">
                                    <span class="line-through mr-1" style="color: #9ca3af;">Rp 20rb–30rb</span>
                                    <span class="text-navy-lk font-black">Rp 10rb–20rb</span>
                                </p>
                                <p class="text-gray-600 mt-0.5" style="font-size: 11px;">Tergantung tingkat kerusakan.</p>
                            </div>
                        </div>

                        <div class="addon-card rounded-2xl p-4 flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-white shadow-sm flex items-center justify-center text-2xl shrink-0" style="color: #059669;">
                                <i class='bx bx-cycling'></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-gray-900 text-xs sm:text-sm">Pickup &amp; Delivery</p>
                                <p class="text-xs mt-0.5">
                                    <span class="line-through mr-1" style="color: #9ca3af;">Rp 20.000/km</span>
                                    <span class="text-navy-lk font-black">Rp 10.000/km</span>
                                </p>
                                <p class="text-gray-600 mt-0.5" style="font-size: 11px;">Gratis untuk jarak di bawah 2 km.</p>
                            </div>
                        </div>

                        <div class="addon-card rounded-2xl p-4 flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-white shadow-sm flex items-center justify-center text-2xl shrink-0" style="color: #0891b2;">
                                <i class='bx bx-diamond'></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-gray-900 text-xs sm:text-sm">Leather &amp; Suede</p>
                                <p class="text-xs mt-0.5">
                                    <span class="line-through mr-1" style="color: #9ca3af;">+Rp 25.000</span>
                                    <span class="text-navy-lk font-black">+Rp 15.000</span>
                                </p>
                                <p class="text-gray-600 mt-0.5" style="font-size: 11px;">Perawatan khusus bahan kulit &amp; suede.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ─── CARA ORDER ─── --}}
        <section class="bg-sky-soft py-12 sm:py-16">
            <div class="container-lk px-4 sm:px-6 lg:px-8">
                <div class="reveal-item text-center mb-10">
                    <span class="inline-block font-bold tracking-widest uppercase mb-2 px-3 py-1 rounded-full"
                          style="color: #003b8e; background-color: #e0f2fe; border: 1px solid #bae6fd; font-size: 10px;">
                        Cara Order
                    </span>
                    <h2 class="font-montserrat text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                        Gampang, Tinggal Chat WhatsApp
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach([
                        ['num' => '1', 'icon' => 'bxl-whatsapp', 'title' => 'Chat WhatsApp', 'desc' => 'Kirim foto sepatumu via WhatsApp dan pilih paket layanan yang diinginkan.'],
                        ['num' => '2', 'icon' => 'bx-cycling', 'title' => 'Pickup / Antar', 'desc' => 'Kami jemput sepatumu (gratis < 2 km) atau antar langsung ke workshop LKTech.'],
                        ['num' => '3', 'icon' => 'bx-brush', 'title' => 'Proses Cuci', 'desc' => 'Sepatu dibersihkan detail sesuai jenis material dan tingkat kotoran.'],
                        ['num' => '4', 'icon' => 'bx-package', 'title' => 'Diantar Kembali', 'desc' => 'Bersih, wangi, siap dipakai lagi! Bayar praktis via QRIS, DANA, GoPay, atau Tunai.'],
                    ] as $step)
                    <div class="reveal-item lk-card-hover bg-white rounded-2xl p-5 sm:p-6 border border-sky-soft shadow-sm relative">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-full text-white font-montserrat font-black flex items-center justify-center text-base shadow shrink-0"
                                 style="background-color: #003b8e;">
                                {{ $step['num'] }}
                            </div>
                            <h3 class="font-montserrat font-bold text-gray-900 text-base flex items-center gap-1.5">
                                <i class='bx {{ $step['icon'] }} text-lg text-cyan-lk'></i> {{ $step['title'] }}
                            </h3>
                        </div>
                        <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ─── BEFORE & AFTER HASIL CUCI ─── --}}
        <section id="hasil" class="bg-white py-12 sm:py-16 border-y border-gray-100">
            <div class="container-lk px-4 sm:px-6 lg:px-8">
                <div class="reveal-item text-center mb-8">
                    <span class="inline-block font-bold tracking-widest uppercase mb-2 px-3 py-1 rounded-full"
                          style="color: #003b8e; background-color: #e0f2fe; border: 1px solid #bae6fd; font-size: 10px;">
                        Before &amp; After
                    </span>
                    <h2 class="font-montserrat text-2xl sm:text-4xl font-black text-gray-900 mb-3 tracking-tight">
                        Dari Kusam Jadi Kinclong
                    </h2>
                    <p class="text-gray-500 text-xs sm:text-sm max-w-xl mx-auto">
                        Foto asli perbandingan sebelum dan sesudah perawatan. Klik foto untuk melihat detail lebih besar.
                    </p>
                </div>

                {{-- Filter Tabs --}}
                <div class="flex flex-wrap justify-center gap-2 mb-8">
                    <button @click="baFilter = 'all'"
                            :class="baFilter === 'all' ? 'is-active' : ''"
                            class="filter-btn px-4 py-1.5 rounded-full text-xs font-bold cursor-pointer">
                        Semua Foto (9)
                    </button>
                    <button @click="baFilter = 'running'"
                            :class="baFilter === 'running' ? 'is-active' : ''"
                            class="filter-btn px-4 py-1.5 rounded-full text-xs font-bold cursor-pointer">
                        Sepatu Lari (6)
                    </button>
                    <button @click="baFilter = 'lainnya'"
                            :class="baFilter === 'lainnya' ? 'is-active' : ''"
                            class="filter-btn px-4 py-1.5 rounded-full text-xs font-bold cursor-pointer">
                        Sneakers &amp; Insole (3)
                    </button>
                </div>

                @php
                    $beforeAfterItems = [
                        ['img' => 'images/lkclean/hasil-quest6-outsole.webp', 'w' => 405, 'h' => 720, 'title' => 'Nike Quest 6 – Outsole', 'desc' => 'Kiri sudah dicuci bersih merah cerah, kanan sebelum dicuci.', 'cat' => 'running'],
                        ['img' => 'images/lkclean/hasil-quest6-top.webp', 'w' => 720, 'h' => 405, 'title' => 'Nike Quest 6 – Upper & Insole', 'desc' => 'Bagian atas mesh hitam & insole bersih bebas debu dan bau.', 'cat' => 'running'],
                        ['img' => 'images/lkclean/hasil-quest6-midsole.webp', 'w' => 720, 'h' => 405, 'title' => 'Nike Quest 6 – Midsole Putih', 'desc' => 'Bawah sudah dicuci putih bersih, atas sebelum dicuci.', 'cat' => 'running'],
                        ['img' => 'images/lkclean/hasil-interact-side.webp', 'w' => 720, 'h' => 405, 'title' => 'Nike Interact Run – Samping', 'desc' => 'Upper rajut abu & midsole oranye tampak jauh lebih cerah.', 'cat' => 'running'],
                        ['img' => 'images/lkclean/hasil-interact-outsole.webp', 'w' => 405, 'h' => 720, 'title' => 'Nike Interact Run – Outsole', 'desc' => 'Kotoran tanah & noda pada tapak sol terangkat maksimal.', 'cat' => 'running'],
                        ['img' => 'images/lkclean/hasil-interact-top.webp', 'w' => 405, 'h' => 720, 'title' => 'Nike Interact Run – Upper Knit', 'desc' => 'Kiri bersih merata, kanan sebelum treatment Deep Clean.', 'cat' => 'running'],
                        ['img' => 'images/lkclean/ba-skechers.webp', 'w' => 720, 'h' => 720, 'title' => 'Knit Sneakers', 'desc' => 'Kiri sudah dicuci, kanan belum. Sepasang yang sama.', 'cat' => 'lainnya'],
                        ['img' => 'images/lkclean/ba-insole.webp', 'w' => 720, 'h' => 720, 'title' => 'Insole Treatment', 'desc' => 'Noda keringat membandel dan bau tidak sedap hilang.', 'cat' => 'lainnya'],
                        ['img' => 'images/lkclean/ba-adidas.webp', 'w' => 720, 'h' => 720, 'title' => 'Midsole Sepatu Lari', 'desc' => 'Lumpur di sol hilang, warna putih kembali cerah.', 'cat' => 'lainnya'],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($beforeAfterItems as $item)
                    <figure x-show="baFilter === 'all' || baFilter === '{{ $item['cat'] }}'"
                            x-transition.opacity
                            @click="lightboxSrc = '{{ asset($item['img']) }}'; lightboxCaption = '{{ $item['title'] }} — {{ $item['desc'] }}'; lightboxOpen = true"
                            class="lk-card-hover group rounded-2xl overflow-hidden bg-white border border-sky-soft shadow-sm cursor-pointer">
                        <div class="relative aspect-square overflow-hidden bg-gray-100">
                            <img src="{{ asset($item['img']) }}" alt="{{ $item['title'] }}" width="{{ $item['w'] }}" height="{{ $item['h'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy" decoding="async">
                            <span class="absolute bottom-3 right-3 text-white font-semibold px-3 py-1 rounded-full flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity"
                                  style="background-color: rgba(0,0,0,0.65); font-size: 11px;">
                                <i class='bx bx-zoom-in'></i> Perbesar
                            </span>
                        </div>
                        <figcaption class="p-4">
                            <h3 class="font-montserrat font-bold text-gray-900 text-sm mb-1">{{ $item['title'] }}</h3>
                            <p class="text-xs text-gray-600 leading-relaxed">{{ $item['desc'] }}</p>
                        </figcaption>
                    </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ─── KENAPA LKCLEAN ─── --}}
        <section class="why-lkclean py-10 sm:py-12">
            <div class="container-lk px-4 sm:px-6 lg:px-8">
                <div class="reveal-item text-center mb-7">
                    <span class="inline-block font-bold tracking-widest uppercase mb-2 px-3 py-1 rounded-full"
                          style="color: #a5f3fc; background-color: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.24); font-size: 10px;">
                        Kenapa LKClean
                    </span>
                    <h2 class="font-montserrat text-xl sm:text-3xl font-black text-white tracking-tight">
                        Sepatumu Kami Rawat Seperti Milik Sendiri
                    </h2>
                </div>

                @php
                    $whyItems = [
                        [
                            'icon' => 'bx-droplet',
                            'title' => 'Perawatan Per Bahan',
                            'desc' => 'Canvas, mesh, knit, kulit, hingga suede — tiap material ditangani dengan cairan cleaner khusus dan sikat yang tepat agar warna tidak pudar.',
                        ],
                        [
                            'icon' => 'bx-receipt',
                            'title' => 'Harga Jelas & Transparan',
                            'desc' => 'Daftar harga jelas di awal tanpa biaya tersembunyi. Setiap pesanan mendapatkan bukti order resmi melalui WhatsApp.',
                        ],
                        [
                            'icon' => 'bx-cycling',
                            'title' => 'Jemput & Antar ke Rumah',
                            'desc' => 'Tidak perlu keluar rumah. Kami sediakan layanan pickup & delivery gratis untuk radius di bawah 2 km dari workshop Tanah Sereal.',
                        ],
                    ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($whyItems as $w)
                    <div class="reveal-item why-card rounded-2xl p-4 sm:p-5">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="why-icon-box w-10 h-10 rounded-xl flex items-center justify-center text-xl shrink-0">
                                <i class='bx {{ $w['icon'] }}'></i>
                            </div>
                            <h3 class="font-montserrat font-bold text-sm sm:text-base text-white leading-snug">{{ $w['title'] }}</h3>
                        </div>
                        <p class="text-xs sm:text-sm leading-relaxed" style="color: #e0f2fe;">
                            {{ $w['desc'] }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ─── FAQ ─── --}}
        <section id="faq" class="bg-white py-12 sm:py-16 border-t border-gray-100">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="reveal-item text-center mb-10">
                    <span class="inline-block font-bold tracking-widest uppercase mb-2 px-3 py-1 rounded-full"
                          style="color: #003b8e; background-color: #e0f2fe; border: 1px solid #bae6fd; font-size: 10px;">
                        FAQ
                    </span>
                    <h2 class="font-montserrat text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
                        Pertanyaan yang Sering Ditanya
                    </h2>
                </div>

                @php
                    $faqs = [
                        ['id' => 1, 'q' => 'Berapa lama sepatu saya selesai dicuci?', 'a' => 'Layanan reguler (Easy Clean, Basic Clean, Deep Clean, Premium Clean) selesai dalam 3 hari. Jika butuh cepat, tersedia layanan Express 1 Hari (+Rp 15.000) selesai di hari yang sama.'],
                        ['id' => 2, 'q' => 'Layanan mana yang cocok untuk sepatu saya?', 'a' => 'Cukup kirimkan foto sepatu Anda via WhatsApp ke 0856-7354-046. Tim LKClean akan mengecek bahan dan tingkat kotoran lalu merekomendasikan paket yang paling sesuai.'],
                        ['id' => 3, 'q' => 'Berapa ongkos pickup & delivery (antar-jemput)?', 'a' => 'Gratis untuk jarak di bawah 2 km dari workshop LKTech di Villa Mutiara 1 Sektor 2, Mekarwangi, Tanah Sereal, Bogor. Di atas 2 km dikenakan tarif Rp 10.000 per km.'],
                        ['id' => 4, 'q' => 'Bagaimana cara pembayarannya?', 'a' => 'Pembayaran dapat dilakukan setelah sepatu selesai via QRIS, DANA, GoPay, Transfer Bank, atau Tunai.'],
                    ];
                @endphp

                <div class="space-y-3">
                    @foreach($faqs as $faq)
                    <div class="reveal-item bg-sky-soft border border-sky-soft rounded-2xl overflow-hidden transition-all">
                        <button @click="openFaq = openFaq === {{ $faq['id'] }} ? null : {{ $faq['id'] }}"
                                class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 font-bold text-gray-900 text-xs sm:text-sm cursor-pointer">
                            <span>{{ $faq['q'] }}</span>
                            <i class='bx text-xl text-navy-lk transition-transform duration-200 shrink-0' :class="openFaq === {{ $faq['id'] }} ? 'bx-minus' : 'bx-plus'"></i>
                        </button>
                        <div x-show="openFaq === {{ $faq['id'] }}" x-transition class="px-5 pb-4 text-xs sm:text-sm text-gray-600 leading-relaxed">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="flex flex-wrap justify-center gap-2 mt-7">
                    @foreach(['QRIS', 'DANA', 'GoPay', 'Transfer Bank', 'Tunai'] as $payMethod)
                    <span class="px-4 py-2 rounded-xl bg-white border border-sky-soft text-navy-lk font-bold text-xs shadow-sm">
                        {{ $payMethod }}
                    </span>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ─── LOKASI & CTA + ORDER CEPAT ─── --}}
        <section class="cta-lkclean py-12 sm:py-16">
            <div class="container-lk px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                    <div class="reveal-item">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full font-bold uppercase tracking-widest mb-4"
                              style="background-color: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.24); color: #a5f3fc; font-size: 10px;">
                            <span class="w-2 h-2 rounded-full animate-pulse" style="background-color: #34d399;"></span>
                            Workshop LKClean – Bogor
                        </span>
                        <h2 class="font-montserrat text-2xl sm:text-4xl font-black text-white mb-3 leading-tight">
                            Siap Bikin Sepatumu Kinclong Lagi?
                        </h2>
                        <p class="text-xs sm:text-sm mb-6 leading-relaxed max-w-lg" style="color: #e0f2fe;">
                            Chat kami sekarang untuk konsultasi gratis atau penjadwalan antar-jemput di area Tanah Sereal, Bogor &amp; sekitarnya.
                        </p>

                        <div class="space-y-3 mb-7 text-xs sm:text-sm" style="color: #f0f9ff;">
                            <div class="flex items-start gap-3">
                                <i class='bx bx-map text-xl shrink-0 mt-0.5' style="color: #67e8f9;"></i>
                                <span>Villa Mutiara 1 Sektor 2 BLOK i-18 No. 03, Mekarwangi, Tanah Sereal, Kota Bogor 16168</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class='bx bxl-whatsapp text-xl shrink-0' style="color: #34d399;"></i>
                                <a href="https://wa.me/628567354046" target="_blank" class="font-bold text-white hover:underline">0856-7354-046</a>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class='bx bx-time-five text-xl shrink-0' style="color: #67e8f9;"></i>
                                <span>Senin – Sabtu: 09.00 – 17.00 WIB</span>
                            </div>
                        </div>

                        <div class="cta-btn-row">
                            <a href="https://wa.me/628567354046?text=Halo%20LKClean%20LKTech%2C%20saya%20mau%20order%20laundry%20sepatu."
                               target="_blank" rel="noopener"
                               class="inline-flex items-center gap-2 px-6 py-3 text-white font-bold rounded-xl shadow-lg transition-all text-xs sm:text-sm hover:opacity-95"
                               style="background-color: #10b981;">
                                <i class='bx bxl-whatsapp text-base sm:text-xl'></i> Chat WhatsApp Sekarang
                            </a>
                            <a href="https://maps.google.com/?q=LKtech+TN+SEREAL+Tanah+Sereal+Bogor"
                               target="_blank" rel="noopener"
                               class="inline-flex items-center gap-2 px-5 py-3 bg-white text-navy-lk font-bold rounded-xl shadow transition-all text-xs sm:text-sm hover:bg-gray-100">
                                <i class='bx bx-navigation text-base sm:text-lg' style="color: #ef4444;"></i> Petunjuk Arah Maps
                            </a>
                        </div>
                    </div>

                    {{-- Kalkulator Estimasi & Order Cepat --}}
                    <div x-data="{
                            pkgName: 'Deep Clean',
                            pkgPrice: 45000,
                            qty: 1,
                            express: false,
                            leather: false,
                            delivery: 'Antar Sendiri ke Workshop (Gratis)',
                            get total() {
                                let perPair = this.pkgPrice + (this.express ? 15000 : 0) + (this.leather ? 15000 : 0);
                                return perPair * this.qty;
                            },
                            get savings() {
                                return 10000 * this.qty;
                            },
                            formatRp(val) {
                                return 'Rp ' + val.toLocaleString('id-ID');
                            },
                            get waUrl() {
                                let addons = [];
                                if (this.express) addons.push('Express 1 Hari (+Rp 15.000/psg)');
                                if (this.leather) addons.push('Leather & Suede Treatment (+Rp 15.000/psg)');
                                let addonText = addons.length ? addons.join(', ') : 'Tidak ada';
                                let msg = 'Halo LKClean LKTech, saya ingin order laundry sepatu:\n'
                                    + '• Paket: ' + this.pkgName + ' (Promo ' + this.formatRp(this.pkgPrice) + '/pasang)\n'
                                    + '• Jumlah: ' + this.qty + ' pasang\n'
                                    + '• Tambahan: ' + addonText + '\n'
                                    + '• Pengantaran: ' + this.delivery + '\n'
                                    + '• Estimasi Biaya Cuci: ' + this.formatRp(this.total);
                                return 'https://wa.me/628567354046?text=' + encodeURIComponent(msg);
                            }
                        }"
                        class="reveal-item rounded-3xl bg-white text-gray-800 shadow-2xl p-5 sm:p-6 border border-blue-100">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3 mb-4">
                            <div>
                                <span class="font-extrabold uppercase tracking-widest" style="color: #0891b2; font-size: 10px;">Order Cepat</span>
                                <h3 class="font-montserrat font-black text-base sm:text-lg" style="color: #003b8e;">Hitung Estimasi Cuci Sepatu</h3>
                            </div>
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl shrink-0" style="background-color: #eff6ff; color: #003b8e;">
                                <i class='bx bx-calculator'></i>
                            </div>
                        </div>

                        {{-- Pilih Paket --}}
                        <div class="mb-4">
                            <label class="block font-bold text-gray-600 uppercase tracking-wider mb-1.5" style="font-size: 11px;">1. Pilih Paket Perawatan</label>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" @click="pkgName = 'Easy Clean'; pkgPrice = 25000"
                                        :style="pkgName === 'Easy Clean' ? 'background-color:#003b8e;color:#ffffff;border-color:#003b8e;' : 'background-color:#f8fafc;color:#1f2937;border-color:#e2e8f0;'"
                                        class="px-3 py-2 rounded-xl border text-left transition-all cursor-pointer">
                                    <span class="block text-xs font-bold">Easy Clean</span>
                                    <span class="block line-through opacity-60" style="font-size: 10px;">Rp 35.000</span>
                                    <span class="block font-bold" style="font-size: 11px;">Rp 25.000 / psg</span>
                                </button>
                                <button type="button" @click="pkgName = 'Basic Clean'; pkgPrice = 30000"
                                        :style="pkgName === 'Basic Clean' ? 'background-color:#003b8e;color:#ffffff;border-color:#003b8e;' : 'background-color:#f8fafc;color:#1f2937;border-color:#e2e8f0;'"
                                        class="px-3 py-2 rounded-xl border text-left transition-all cursor-pointer">
                                    <span class="block text-xs font-bold">Basic Clean</span>
                                    <span class="block line-through opacity-60" style="font-size: 10px;">Rp 40.000</span>
                                    <span class="block font-bold" style="font-size: 11px;">Rp 30.000 / psg</span>
                                </button>
                                <button type="button" @click="pkgName = 'Deep Clean'; pkgPrice = 45000"
                                        :style="pkgName === 'Deep Clean' ? 'background-color:#003b8e;color:#ffffff;border-color:#003b8e;' : 'background-color:#f8fafc;color:#1f2937;border-color:#e2e8f0;'"
                                        class="px-3 py-2 rounded-xl border text-left transition-all cursor-pointer">
                                    <span class="block text-xs font-bold">Deep Clean ★</span>
                                    <span class="block line-through opacity-60" style="font-size: 10px;">Rp 55.000</span>
                                    <span class="block font-bold" style="font-size: 11px;">Rp 45.000 / psg</span>
                                </button>
                                <button type="button" @click="pkgName = 'Premium Clean'; pkgPrice = 55000"
                                        :style="pkgName === 'Premium Clean' ? 'background-color:#003b8e;color:#ffffff;border-color:#003b8e;' : 'background-color:#f8fafc;color:#1f2937;border-color:#e2e8f0;'"
                                        class="px-3 py-2 rounded-xl border text-left transition-all cursor-pointer">
                                    <span class="block text-xs font-bold">Premium Clean</span>
                                    <span class="block line-through opacity-60" style="font-size: 10px;">Rp 65.000</span>
                                    <span class="block font-bold" style="font-size: 11px;">Rp 55.000 / psg</span>
                                </button>
                            </div>
                        </div>

                        {{-- Jumlah & Tambahan --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                            <div>
                                <label class="block font-bold text-gray-600 uppercase tracking-wider mb-1.5" style="font-size: 11px;">2. Jumlah Pasang</label>
                                <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-gray-50 w-full">
                                    <button type="button" @click="if(qty > 1) qty--" class="px-4 py-2 font-black text-gray-700 hover:bg-gray-200 cursor-pointer">-</button>
                                    <span x-text="qty + ' Pasang'" class="flex-1 text-center text-xs font-extrabold text-gray-900"></span>
                                    <button type="button" @click="qty++" class="px-4 py-2 font-black text-gray-700 hover:bg-gray-200 cursor-pointer">+</button>
                                </div>
                            </div>
                            <div>
                                <label class="block font-bold text-gray-600 uppercase tracking-wider mb-1.5" style="font-size: 11px;">3. Opsi Antar-Jemput</label>
                                <select x-model="delivery" class="w-full px-3 py-2 rounded-xl border border-gray-200 bg-gray-50 text-xs font-semibold text-gray-800 focus:outline-none">
                                    <option value="Antar Sendiri ke Workshop (Gratis)">Antar Sendiri (Gratis)</option>
                                    <option value="Pickup & Delivery < 2 km (Gratis)">Pickup &lt; 2 km (Gratis)</option>
                                    <option value="Pickup & Delivery > 2 km (Rp 10.000/km)">Pickup &gt; 2 km (Rp 10rb/km)</option>
                                </select>
                            </div>
                        </div>

                        {{-- Add-ons --}}
                        <div class="flex flex-wrap gap-2 mb-4 text-xs">
                            <label class="inline-flex items-center gap-1.5 cursor-pointer select-none bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-200">
                                <input type="checkbox" x-model="express" class="rounded text-blue-600">
                                <span class="font-semibold text-gray-700">Express 1 Hari (+Rp 15rb)</span>
                            </label>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer select-none bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-200">
                                <input type="checkbox" x-model="leather" class="rounded text-blue-600">
                                <span class="font-semibold text-gray-700">Leather &amp; Suede (+Rp 15rb)</span>
                            </label>
                        </div>

                        {{-- Total & Submit --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-gray-100">
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <p class="font-bold text-gray-500 uppercase" style="font-size: 10px;">Estimasi Biaya Cuci</p>
                                    <span x-text="'Hemat ' + formatRp(savings)" class="font-extrabold px-1.5 py-0.5 rounded-full" style="font-size: 9px; background-color: #fee2e2; color: #dc2626;"></span>
                                </div>
                                <p x-text="formatRp(total)" class="font-montserrat font-black text-xl sm:text-2xl" style="color: #003b8e;"></p>
                            </div>
                            <a :href="waUrl" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-2 px-5 py-3 text-white font-bold rounded-xl shadow-md transition-all text-xs sm:text-sm hover:opacity-95"
                               style="background-color: #10b981;">
                                <i class='bx bxl-whatsapp text-lg'></i> Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    {{-- Lightbox Modal --}}
    <div x-show="lightboxOpen"
         x-transition.opacity
         @click="lightboxOpen = false"
         @keydown.escape.window="lightboxOpen = false"
         class="lightbox-overlay"
         x-cloak>
        <div class="relative max-w-3xl w-full text-center" @click.stop>
            <button @click="lightboxOpen = false"
                    aria-label="Tutup gambar"
                    class="absolute -top-10 right-0 text-white text-3xl font-bold cursor-pointer hover:opacity-80">
                <i class='bx bx-x'></i>
            </button>
            <img :src="lightboxSrc" :alt="lightboxCaption" class="max-h-[82vh] max-w-full mx-auto rounded-2xl shadow-2xl border border-white/20">
            <p x-text="lightboxCaption" class="text-white text-xs sm:text-sm font-medium mt-3"></p>
        </div>
    </div>

    <x-footer />
    <x-mobile-bottom-nav />

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const items = document.querySelectorAll('.reveal-item');
            if (!('IntersectionObserver' in window)) {
                items.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });
            items.forEach(el => observer.observe(el));
        });
    </script>

</body>
</html>
