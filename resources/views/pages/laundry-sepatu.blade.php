<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
    <meta name="twitter:description" content="Cuci sepatu profesional mulai Rp 30.000 di Tanah Sereal, Bogor. Gratis pickup &amp; delivery radius < 2 km.">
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
                    'priceRange' => 'Rp 10.000 - Rp 60.000',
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
                            ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => '30000', 'itemOffered' => ['@type' => 'Service', 'name' => 'Easy Clean', 'description' => 'Cuci sandal, slip-on, dan flat shoes']],
                            ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => '35000', 'itemOffered' => ['@type' => 'Service', 'name' => 'Basic Clean', 'description' => 'Cuci upper & midsole untuk kotoran ringan sampai sedang']],
                            ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => '50000', 'itemOffered' => ['@type' => 'Service', 'name' => 'Deep Clean', 'description' => 'Cuci detail menyeluruh upper, midsole, outsole & insole untuk kotoran berat dan bau']],
                            ['@type' => 'Offer', 'priceCurrency' => 'IDR', 'price' => '60000', 'itemOffered' => ['@type' => 'Service', 'name' => 'Premium Clean', 'description' => 'Extra deep clean & detailing dengan anti-bakteri + parfum refresher']],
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
            padding-bottom: 4.85rem;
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

        .ticker-floating-wrap {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 12px;
            z-index: 20;
        }
        .ticker-lkclean {
            background: linear-gradient(90deg, rgba(0, 34, 88, 0.78) 0%, rgba(4, 96, 136, 0.78) 50%, rgba(0, 34, 88, 0.78) 100%);
            color: #ffffff;
            border: 1px solid rgba(103, 232, 249, 0.34);
            border-radius: 9999px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 28px rgba(0, 14, 38, 0.35);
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
        .pkg-cta-2col {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.5rem;
            width: 100%;
        }
        .pkg-cta-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            padding: 0.65rem 0.45rem;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 0.76rem;
            line-height: 1.2;
            white-space: nowrap;
            transition: transform 0.2s ease, opacity 0.2s ease, background-color 0.25s ease;
            cursor: pointer;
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

        /* Hero 3-Zone Mockup Layout: Left Copy | Center 2-Row Slideshow | Right Runner Copy */
        .hero-3col {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.7rem;
            align-items: center;
        }
        @media (min-width: 640px) {
            .hero-3col { gap: 1.15rem; }
        }
        @media (min-width: 1024px) {
            .hero-3col {
                grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.85fr) minmax(0, 0.68fr);
                gap: 1.75rem;
            }
        }

        .hero-runner-bg {
            display: none;
        }
        .hero-runner-copy {
            display: none;
        }
        .hero-runner-mobile-card {
            display: flex;
            position: relative;
            align-items: center;
            border-radius: 1rem;
            overflow: hidden;
            padding: 0.75rem 0.9rem;
            background: linear-gradient(135deg, rgba(2, 23, 58, 0.78), rgba(4, 62, 128, 0.68));
            border: 1px solid rgba(103, 232, 249, 0.28);
            box-shadow: 0 12px 24px rgba(0, 14, 38, 0.28);
        }
        @media (min-width: 1024px) {
            .hero-runner-bg {
                display: block;
                position: absolute;
                top: 0;
                right: 0;
                bottom: 0;
                width: 42%;
                z-index: 1;
                pointer-events: none;
                overflow: hidden;
            }
            .hero-runner-bg img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center 42%;
                -webkit-mask-image: linear-gradient(90deg, transparent 0%, rgba(0,0,0,0.55) 20%, #000000 44%);
                mask-image: linear-gradient(90deg, transparent 0%, rgba(0,0,0,0.55) 20%, #000000 44%);
            }
            .hero-runner-bg-tint {
                position: absolute;
                inset: 0;
                background: linear-gradient(90deg, rgba(0, 42, 98, 0.6) 0%, rgba(0, 22, 56, 0.35) 45%, rgba(0, 18, 46, 0.48) 100%);
            }
            .hero-runner-copy {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-align: center;
                padding: 0.5rem 0.25rem;
            }
            .hero-runner-mobile-card {
                display: none;
            }
        }

        /* Mobile-only Hero & CTA Simplification (desktop untouched) */
        .hero-top-badge { display: none; }
        .hero-desc-justify {
            text-align: justify;
            text-justify: inter-word;
        }
        @media (min-width: 1024px) {
            .hero-desc-justify {
                text-align: left;
            }
        }
        @media (min-width: 768px) {
            .hero-top-badge { display: inline-flex; }
        }

        .hero-cta-row {
            display: none;
        }
        .hero-cta-row a {
            padding: 0.65rem 1.25rem !important;
            font-size: 0.875rem;
            white-space: nowrap;
            justify-content: center;
            gap: 0.5rem;
            width: auto;
        }
        @media (min-width: 768px) {
            .hero-cta-row {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: center;
                gap: 0.75rem;
                margin-bottom: 1rem;
            }
        }
        @media (min-width: 1024px) {
            .hero-cta-row { justify-content: flex-start; }
        }

        .hero-features-desktop {
            display: none;
            gap: 10px 14px;
        }
        .hero-slideshow-col {
            display: none;
        }
        @media (min-width: 768px) {
            .hero-features-desktop { display: flex; }
            .hero-slideshow-col { display: block; }
        }
        .hero-features-mobile {
            display: none;
        }
        .hero-slider-wrap {
            width: 100%;
            min-width: 0;
            background: rgba(2, 23, 58, 0.45);
            border: 1px solid rgba(103, 232, 249, 0.28);
            border-radius: 1.35rem;
            padding: 0.7rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 44px rgba(0, 14, 38, 0.35);
        }
        @media (min-width: 640px) {
            .hero-slider-wrap {
                padding: 0.95rem;
                border-radius: 1.5rem;
            }
        }
        .hero-slider-viewport {
            overflow: hidden;
            border-radius: 1rem;
        }
        .hero-slider-track {
            display: flex;
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }
        .hero-slide-page {
            min-width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.55rem;
        }
        @media (min-width: 640px) {
            .hero-slide-page {
                gap: 0.85rem;
            }
        }
        @media (min-width: 1024px) {
            .hero-slider-wrap {
                background: transparent;
                border: none;
                padding: 0;
                box-shadow: none;
                backdrop-filter: none;
            }
            .hero-slide-page {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }
        }
        .hero-slide-card {
            position: relative;
            display: block;
            border-radius: 1rem;
            overflow: hidden;
            height: 175px;
            border: 1.5px solid rgba(103, 232, 249, 0.45);
            background-color: #ffffff;
            box-shadow: 0 14px 30px rgba(0, 14, 38, 0.28);
            transition: transform 0.35s ease, border-color 0.35s ease;
        }
        .hero-slide-card:hover {
            border-color: rgba(103, 232, 249, 0.85);
        }
        @media (min-width: 640px) {
            .hero-slide-card { height: 225px; }
        }
        @media (min-width: 1024px) {
            .hero-slide-card { height: 168px; border-radius: 1.15rem; }
        }
        .hero-slide-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 42%;
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .hero-slide-card:hover img {
            transform: scale(1.06);
        }
        .hero-slide-scrim {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 18, 51, 0) 0%, rgba(0, 18, 51, 0) 45%, rgba(0, 18, 51, 0.56) 68%, rgba(0, 15, 42, 0.92) 100%);
            pointer-events: none;
        }
        .hero-slide-info {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 0.6rem 0.65rem;
            z-index: 5;
        }
        @media (min-width: 640px) {
            .hero-slide-info { padding: 0.7rem 0.9rem; }
        }
        .hero-slide-desc {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font-size: 10.5px;
            color: #e0f2fe;
        }
        .hero-slide-nav-btn {
            width: 1.75rem;
            height: 1.75rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        .hero-slide-nav-btn:hover {
            background-color: rgba(34, 211, 238, 0.35);
        }
        .hero-slide-badge {
            font-size: 8px;
            padding: 2px 6px;
        }
        @media (min-width: 640px) {
            .hero-slide-badge {
                font-size: 9px;
                padding: 2px 9px;
            }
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
                padding-top: 0.9rem;
                padding-bottom: 4.1rem;
            }
            .ticker-floating-wrap {
                bottom: 10px;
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
                padding: 0.75rem 1rem 0.75rem 0;
            }
            .logo-box-lk {
                width: 250px;
                height: 250px;
            }
        }

        .cta-btn-row {
            display: grid;
            grid-template-columns: 1.14fr 0.96fr;
            gap: 0.5rem;
            width: 100%;
        }
        .layanan-section-tight {
            padding-top: 0.15rem;
            padding-bottom: 2.5rem;
        }
        @media (min-width: 640px) {
            .layanan-section-tight {
                padding-top: 0.5rem;
                padding-bottom: 3.25rem;
            }
        }
        @media (min-width: 1024px) {
            .layanan-subtitle-1line {
                white-space: nowrap;
            }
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

        {{-- Data Paket Utama (dibagikan antara Hero Slideshow & Section Layanan) --}}
        @php
            $packages = [
                [
                    'name' => 'Easy Clean',
                    'original_price' => 'Rp 40.000',
                    'price' => 'Rp 30.000',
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
                    'original_price' => 'Rp 45.000',
                    'price' => 'Rp 35.000',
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
                    'original_price' => 'Rp 60.000',
                    'price' => 'Rp 50.000',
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
                    'original_price' => 'Rp 70.000',
                    'price' => 'Rp 60.000',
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
            $packageSlides = array_chunk($packages, 2);
        @endphp

        {{-- ─── HERO SECTION ─── --}}
        <section class="hero-lkclean flex items-center relative">
            <div class="absolute top-0 right-0 w-96 h-96 rounded-full blur-3xl opacity-25 pointer-events-none" style="background-color: #22d3ee;"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full blur-3xl opacity-20 pointer-events-none" style="background-color: #3b82f6;"></div>

            {{-- Right-Side Blended Runner Photo (Desktop) --}}
            <div class="hero-runner-bg">
                <img src="{{ asset('images/lkclean/hero-runners.webp') }}"
                     alt="Lari Lebih Jauh, Sepatu Tetap Bersih – LKClean"
                     width="720" height="964"
                     fetchpriority="high"
                     decoding="async">
                <div class="hero-runner-bg-tint"></div>
            </div>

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

                            <p class="hero-desc-justify text-xs sm:text-sm leading-relaxed mb-1 md:mb-4 max-w-2xl mx-auto lg:mx-0" style="color: rgba(255,255,255,0.92);">
                                Kami cuci, rawat sesuai karakter material sepatu, dan antar kembali sepatu kesayanganmu.
                                Bersih, wangi, bebas bakteri, dengan standar perawatan profesional dari <strong>LKClean – LKTech Indonesia</strong> —
                                dilengkapi <strong>jaminan garansi layanan</strong>.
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

                    {{-- Kanan: Slideshow Showcase Layanan (Per 2 Gambar, Info di Atas Foto) --}}
                    <div class="hero-slideshow-col w-full min-w-0"
                         x-data="{
                             activeSlide: 0,
                             totalSlides: {{ count($packageSlides) }},
                             paused: false,
                             timer: null,
                             start() {
                                 this.timer = setInterval(() => {
                                     if (!this.paused) {
                                         this.activeSlide = (this.activeSlide + 1) % this.totalSlides;
                                     }
                                 }, 4200);
                             },
                             prev() { this.activeSlide = (this.activeSlide - 1 + this.totalSlides) % this.totalSlides; },
                             next() { this.activeSlide = (this.activeSlide + 1) % this.totalSlides; }
                         }"
                         x-init="start()"
                         @mouseenter="paused = true"
                         @mouseleave="paused = false">

                        <div class="hero-slider-wrap">
                            {{-- Header Bar Slideshow --}}
                            <div class="flex items-center justify-between gap-2 mb-2.5 px-1">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-2 h-2 rounded-full shrink-0" style="background-color: #22d3ee;"></span>
                                    <span class="font-montserrat font-extrabold text-white uppercase tracking-wider truncate" style="font-size: 11px;">
                                        Pilih Perawatan Sepatumu
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <span class="text-xs font-bold mr-1" style="color: #a5f3fc; font-size: 11px;" x-text="(activeSlide + 1) + ' / ' + totalSlides"></span>
                                    <button type="button" @click="prev()" aria-label="Slide sebelumnya" class="hero-slide-nav-btn">
                                        <i class='bx bx-chevron-left text-base'></i>
                                    </button>
                                    <button type="button" @click="next()" aria-label="Slide berikutnya" class="hero-slide-nav-btn">
                                        <i class='bx bx-chevron-right text-base'></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Slider Viewport (Per 2 Gambar) --}}
                            <div class="hero-slider-viewport">
                                <div class="hero-slider-track" :style="'transform: translateX(-' + (activeSlide * 100) + '%)'">
                                    @foreach($packageSlides as $sIdx => $slideGroup)
                                    <div class="hero-slide-page">
                                        @foreach($slideGroup as $pkg)
                                        <a href="#layanan" class="hero-slide-card group">
                                            <img src="{{ asset($pkg['img']) }}"
                                                 alt="{{ $pkg['name'] }} LKClean"
                                                 width="{{ $pkg['w'] }}" height="{{ $pkg['h'] }}"
                                                 @if($sIdx === 0) fetchpriority="high" @else loading="lazy" @endif
                                                 decoding="async">
                                            <div class="hero-slide-scrim"></div>

                                            {{-- Badge Kiri Atas & Promo Kanan Atas --}}
                                            @if($pkg['badge'])
                                            <span class="hero-slide-badge absolute top-2 left-2 sm:top-2.5 sm:left-2.5 z-10 font-extrabold uppercase tracking-wider rounded-full shadow"
                                                  style="{{ $pkg['featured'] ? 'background-color: #22d3ee; color: #002255;' : 'background-color: #003b8e; color: #ffffff;' }}">
                                                {{ $pkg['badge'] }}
                                            </span>
                                            @endif
                                            <span class="hero-slide-badge absolute top-2 right-2 sm:top-2.5 sm:right-2.5 z-10 font-extrabold uppercase rounded-full shadow"
                                                  style="background-color: #fde047; color: #0f172a;">
                                                Hemat 10rb
                                            </span>

                                            {{-- Info di Atas Gambar --}}
                                            <div class="hero-slide-info">
                                                <h3 class="font-montserrat font-black text-white leading-tight text-xs sm:text-base">
                                                    {{ $pkg['name'] }}
                                                </h3>
                                                <div class="flex flex-wrap items-baseline gap-1.5 mt-0.5">
                                                    <span class="line-through font-semibold" style="color: #93c5fd; font-size: 10px;">
                                                        {{ $pkg['original_price'] }}
                                                    </span>
                                                    <span class="font-montserrat font-black text-sm sm:text-lg leading-none" style="color: #67e8f9;">
                                                        {{ $pkg['price'] }}
                                                    </span>
                                                    <span style="color: #cbd5e1; font-size: 10px;">/ psg</span>
                                                </div>
                                                <p class="hero-slide-desc mt-1">
                                                    {{ $pkg['desc'] }}
                                                </p>
                                            </div>
                                        </a>
                                        @endforeach
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Dot Indicators --}}
                            <div class="flex items-center justify-center gap-1.5 mt-2.5">
                                @foreach($packageSlides as $sIdx => $slideGroup)
                                <button type="button"
                                        @click="activeSlide = {{ $sIdx }}"
                                        aria-label="Slide {{ $sIdx + 1 }}"
                                        class="h-1.5 rounded-full transition-all duration-300 cursor-pointer"
                                        :style="activeSlide === {{ $sIdx }} ? 'width: 24px; background-color: #22d3ee;' : 'width: 8px; background-color: rgba(255,255,255,0.3);'"></button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Logo LKClean disembunyikan sementara atas permintaan user --}}
                        @if(false)
                        <div class="hero-logo-stage">
                            <div class="relative logo-float bg-white rounded-3xl p-3 shadow-2xl flex items-center justify-center logo-box-lk">
                                <img src="{{ asset('images/lkclean/logo-lkclean.webp') }}"
                                     alt="Logo LKClean Shoes Laundry Be Happy"
                                     width="460" height="460"
                                     fetchpriority="high"
                                     class="w-full h-full object-contain">
                                <div class="badge-hero-red absolute font-extrabold px-3 py-1 rounded-full shadow-lg flex items-center gap-1 whitespace-nowrap"
                                     style="top: -13px; left: -10px; z-index: 20; font-size: 11px;">
                                    <i class='bx bxs-star'></i> Kinclong Seperti Baru!
                                </div>
                                <div class="badge-hero-green absolute font-extrabold px-3 py-1 rounded-full shadow-lg flex items-center gap-1 whitespace-nowrap"
                                     style="bottom: -13px; left: -10px; z-index: 20; font-size: 11px;">
                                    <i class='bx bx-cycling'></i> Gratis Jemput &lt; 2 km
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    {{-- Kanan: Banner Motivasi di Atas Foto Lari (Desktop) & Mini Banner di Mobile --}}
                    <div class="hero-runner-copy">
                        <div class="inline-flex items-center gap-2 mb-3">
                            <span class="w-9 h-9 rounded-full bg-white p-1 shadow-lg flex items-center justify-center shrink-0">
                                <img src="{{ asset('images/lkclean/logo-lkclean-sm.webp') }}"
                                     alt="LKClean"
                                     width="36" height="36"
                                     class="w-full h-full object-contain rounded-full">
                            </span>
                            <span class="font-montserrat font-black text-white text-2xl tracking-tight"
                                  style="text-shadow: 0 2px 10px rgba(0,15,42,0.75);">
                                LKClean
                            </span>
                        </div>
                        <h2 class="font-montserrat font-black text-white text-2xl xl:text-3xl leading-tight mb-2"
                            style="text-shadow: 0 3px 14px rgba(0,15,42,0.85);">
                            Lari Lebih Jauh,<br>
                            <span style="color: #a5f3fc;">Sepatu Tetap Bersih!</span>
                        </h2>
                        <p class="text-sm font-semibold" style="color: #e0f2fe; text-shadow: 0 2px 8px rgba(0,15,42,0.85);">
                            Kembali Bersih Seperti Baru
                        </p>
                    </div>

                    {{-- Mobile Mini Runner Banner (< 1024px) --}}
                    <div class="hero-runner-mobile-card">
                        <img src="{{ asset('images/lkclean/hero-runners.webp') }}"
                             alt=""
                             aria-hidden="true"
                             loading="lazy"
                             decoding="async"
                             class="absolute right-0 top-0 bottom-0 h-full w-1/2 object-cover opacity-40 pointer-events-none"
                             style="-webkit-mask-image: linear-gradient(90deg, transparent 0%, black 60%); mask-image: linear-gradient(90deg, transparent 0%, black 60%);">
                        <div class="relative z-10 flex items-center gap-3 w-full">
                            <span class="w-9 h-9 rounded-full bg-white p-1 shadow flex items-center justify-center shrink-0">
                                <img src="{{ asset('images/lkclean/logo-lkclean-sm.webp') }}"
                                     alt="LKClean"
                                     width="36" height="36"
                                     class="w-full h-full object-contain rounded-full">
                            </span>
                            <div class="min-w-0">
                                <p class="font-montserrat font-black text-white text-xs sm:text-sm leading-tight">
                                    Lari Lebih Jauh, Sepatu Tetap Bersih!
                                </p>
                                <p class="font-medium" style="font-size: 11px; color: #a5f3fc;">
                                    LKClean &bull; Kembali Bersih Seperti Baru
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Floating Scrolling Ticker di Atas Background Hero --}}
            <div class="ticker-floating-wrap">
                <div class="container-lk px-4 sm:px-6 lg:px-8">
                    <div class="ticker-lkclean py-2 sm:py-2.5 overflow-hidden">
                        <div class="ticker-inner inline-block font-bold text-xs sm:text-sm tracking-wide">
                            <span class="mx-6">👟 Promo Easy Clean Rp 30.000</span>
                            <span class="mx-6">✨ Basic Clean Rp 35.000</span>
                            <span class="mx-6">🔥 Deep Clean Rp 50.000 (Favorit!)</span>
                            <span class="mx-6">💎 Premium Clean Rp 60.000</span>
                            <span class="mx-6">⚡ Express 1 Hari +Rp 15.000</span>
                            <span class="mx-6">🧴 Lem Sepatu Rp 10.000 – Rp 20.000</span>
                            <span class="mx-6">👞 Leather &amp; Suede Treatment +Rp 15.000</span>
                            <span class="mx-6">🛵 Gratis Pickup &amp; Delivery &lt; 2 km (Tanah Sereal, Bogor)</span>
                            {{-- Duplicate for seamless marquee --}}
                            <span class="mx-6">👟 Promo Easy Clean Rp 30.000</span>
                            <span class="mx-6">✨ Basic Clean Rp 35.000</span>
                            <span class="mx-6">🔥 Deep Clean Rp 50.000 (Favorit!)</span>
                            <span class="mx-6">💎 Premium Clean Rp 60.000</span>
                            <span class="mx-6">⚡ Express 1 Hari +Rp 15.000</span>
                            <span class="mx-6">🧴 Lem Sepatu Rp 10.000 – Rp 20.000</span>
                            <span class="mx-6">👞 Leather &amp; Suede Treatment +Rp 15.000</span>
                            <span class="mx-6">🛵 Gratis Pickup &amp; Delivery &lt; 2 km (Tanah Sereal, Bogor)</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bottom Wave --}}
            <div class="absolute bottom-0 left-0 right-0 leading-none pointer-events-none" style="z-index: 15;">
                <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                    <path d="M0 60L60 50C120 40 240 20 360 15C480 10 600 20 720 28C840 36 960 40 1080 38C1200 36 1320 28 1380 24L1440 20V60H0Z" fill="#ffffff"/>
                </svg>
            </div>
        </section>

        {{-- ─── LAYANAN & DAFTAR HARGA ─── --}}
        <section id="layanan" class="bg-white layanan-section-tight border-b border-gray-100">
            <div class="container-lk px-4 sm:px-6 lg:px-8">
                <div class="reveal-item text-center mb-5 sm:mb-6">
                    <h2 class="font-montserrat text-2xl sm:text-4xl font-black text-gray-900 mb-1.5 tracking-tight">
                        Pilih Perawatan Sepatumu
                    </h2>
                    <p class="layanan-subtitle-1line text-gray-500 text-xs sm:text-sm mx-auto">
                        Harga promo spesial transparan sejak awal. Belum yakin pilih layanan mana? Kirim foto sepatumu via WhatsApp, kami bantu pilihkan yang paling pas.
                    </p>
                </div>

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

                            <div class="pkg-cta-2col">
                                <a href="https://wa.me/628567354046?text={{ urlencode('Halo LKClean LKTech, saya ingin pilih layanan ' . $pkg['name'] . ' (Harga Promo ' . $pkg['price'] . '/pasang).') }}"
                                   target="_blank" rel="noopener"
                                   class="pkg-cta-btn shadow-sm hover:opacity-95"
                                   style="background-color: #10b981; color: #ffffff;">
                                    <i class='bx bxl-whatsapp text-base'></i> WhatsApp
                                </a>
                                <button type="button"
                                        @click="window.dispatchEvent(new CustomEvent('lkclean-open-checkout', { detail: { name: '{{ $pkg['name'] }}', price: {{ (int) preg_replace('/[^0-9]/', '', $pkg['price']) }} } }))"
                                        class="pkg-cta-btn shadow-sm {{ $pkg['featured'] ? 'btn-pkg-featured' : 'btn-pkg-normal' }}">
                                    <i class='bx bx-qr-scan text-base'></i> Pembayaran
                                </button>
                            </div>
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

                {{-- Kotak Informasi: Barangmu, Tanggung Jawab Kami (4 Kolom) --}}
                <div class="reveal-item mt-10">
                    <div class="w-full rounded-3xl p-5 sm:p-7 shadow-xl"
                         style="background: linear-gradient(135deg, #001f4d 0%, #003b8e 55%, #0369a1 100%); border: 1px solid rgba(103, 232, 249, 0.3);">
                        <div class="text-center max-w-3xl mx-auto mb-5 sm:mb-6">
                            <h3 class="hero-policy-title font-montserrat font-black text-base sm:text-xl text-white uppercase tracking-tight leading-tight mb-1.5">
                                Barangmu, Tanggung Jawab Kami
                            </h3>
                            <p class="leading-relaxed text-xs sm:text-sm" style="color: #dbeafe;">
                                LKClean merupakan layanan perawatan dan cuci sepatu profesional dari LKTech yang dirancang untuk memberikan kemudahan, kenyamanan, dan hasil yang maksimal.
                            </p>
                        </div>

                        <div class="policy-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                            {{-- 1. Garansi Cuci Ulang --}}
                            <div class="policy-card rounded-2xl p-4 text-center flex flex-col items-center"
                                 style="background-color: rgba(255, 255, 255, 0.09); border: 1px solid rgba(255, 255, 255, 0.16);">
                                <div class="policy-icon w-10 h-10 rounded-full flex items-center justify-center text-lg mb-2.5 shadow"
                                     style="background-color: #f59e0b; color: #111827;">
                                    <i class='bx bx-check-shield'></i>
                                </div>
                                <div class="policy-content">
                                    <h4 class="font-montserrat font-extrabold text-white uppercase tracking-wide mb-1 text-xs">
                                        Garansi Cuci Ulang
                                    </h4>
                                    <p class="leading-snug" style="color: #e2e8f0; font-size: 11px;">
                                        Jika hasilnya kurang memuaskan, kami tangani kembali tanpa biaya tambahan. *S&amp;K berlaku
                                    </p>
                                </div>
                            </div>

                            {{-- 2. Konsultasi Gratis --}}
                            <div class="policy-card rounded-2xl p-4 text-center flex flex-col items-center"
                                 style="background-color: rgba(255, 255, 255, 0.09); border: 1px solid rgba(255, 255, 255, 0.16);">
                                <div class="policy-icon w-10 h-10 rounded-full flex items-center justify-center text-lg mb-2.5 shadow"
                                     style="background-color: #f59e0b; color: #111827;">
                                    <i class='bx bx-support'></i>
                                </div>
                                <div class="policy-content">
                                    <h4 class="font-montserrat font-extrabold text-white uppercase tracking-wide mb-1 text-xs">
                                        Konsultasi Gratis
                                    </h4>
                                    <p class="leading-snug" style="color: #e2e8f0; font-size: 11px;">
                                        Dapatkan rekomendasi terbaik dari tim kami agar sepatu dirawat dengan metode paling tepat &amp; aman.
                                    </p>
                                </div>
                            </div>

                            {{-- 3. Gratis Jemput & Antar (< 2 KM) --}}
                            <div class="policy-card rounded-2xl p-4 text-center flex flex-col items-center"
                                 style="background-color: rgba(255, 255, 255, 0.09); border: 1px solid rgba(255, 255, 255, 0.16);">
                                <div class="policy-icon w-10 h-10 rounded-full flex items-center justify-center text-lg mb-2.5 shadow"
                                     style="background-color: #f59e0b; color: #111827;">
                                    <i class='bx bx-cycling'></i>
                                </div>
                                <div class="policy-content">
                                    <h4 class="font-montserrat font-extrabold text-white uppercase tracking-wide mb-1 text-xs">
                                        Gratis Jemput &amp; Antar
                                    </h4>
                                    <p class="leading-snug" style="color: #e2e8f0; font-size: 11px;">
                                        Layanan antar jemput gratis hingga radius 2 KM dari workshop LKTech Tanah Sereal, Bogor.
                                    </p>
                                </div>
                            </div>

                            {{-- 4. Jaminan Garansi Layanan --}}
                            <div class="policy-card rounded-2xl p-4 text-center flex flex-col items-center"
                                 style="background-color: rgba(255, 255, 255, 0.09); border: 1px solid rgba(255, 255, 255, 0.16);">
                                <div class="policy-icon w-10 h-10 rounded-full flex items-center justify-center text-lg mb-2.5 shadow"
                                     style="background-color: #f59e0b; color: #111827;">
                                    <i class='bx bx-badge-check'></i>
                                </div>
                                <div class="policy-content">
                                    <h4 class="font-montserrat font-extrabold text-white uppercase tracking-wide mb-1 text-xs">
                                        Jaminan Garansi Layanan
                                    </h4>
                                    <p class="leading-snug" style="color: #e2e8f0; font-size: 11px;">
                                        Dikerjakan profesional per bahan dengan standar kualitas LKClean &amp; invoice resmi LKTech.
                                    </p>
                                </div>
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

                    {{-- Kalkulator Estimasi & Order Cepat (Mendukung Multi-Paket untuk Bahan Berbeda) --}}
                    <div @lkclean-open-checkout.window="quickOpenCheckout($event.detail)"
                         x-data="{
                            items: [{ pkgName: 'Deep Clean', pkgPrice: 50000, qty: 1, express: false, leather: false }],
                            activeIdx: 0,
                            delivery: 'Antar Sendiri ke Workshop (Gratis)',
                            deliveryKm: 2,
                            showCheckoutModal: false,
                            isSubmitting: false,
                            checkoutError: '',
                            customerName: '',
                            customerPhone: '',
                            customerEmail: '',
                            customerAddress: '',
                            customerNotes: '',
                            quickOpenCheckout(detail) {
                                if (detail && detail.name && detail.price) {
                                    this.items = [{ pkgName: detail.name, pkgPrice: Number(detail.price), qty: 1, express: false, leather: false }];
                                    this.activeIdx = 0;
                                }
                                this.checkoutError = '';
                                this.showCheckoutModal = true;
                            },
                            get activeItem() {
                                return this.items[this.activeIdx] || this.items[0];
                            },
                            get isPaidDelivery() {
                                return this.delivery.includes('> 2 km');
                            },
                            get deliveryFee() {
                                return this.isPaidDelivery ? (Math.max(0, Number(this.deliveryKm || 1) - 1) * 10000) : 0;
                            },
                            selectPkg(name, price) {
                                this.activeItem.pkgName = name;
                                this.activeItem.pkgPrice = price;
                            },
                            addAnotherItem() {
                                this.items.push({ pkgName: 'Basic Clean', pkgPrice: 35000, qty: 1, express: false, leather: false });
                                this.activeIdx = this.items.length - 1;
                            },
                            removeItem(idx) {
                                if (this.items.length <= 1) return;
                                this.items.splice(idx, 1);
                                if (this.activeIdx >= this.items.length) {
                                    this.activeIdx = this.items.length - 1;
                                }
                            },
                            itemSubtotal(it) {
                                return (it.pkgPrice + (it.express ? 15000 : 0) + (it.leather ? 15000 : 0)) * it.qty;
                            },
                            get totalPairs() {
                                return this.items.reduce((sum, it) => sum + Number(it.qty || 1), 0);
                            },
                            get servicesSubtotal() {
                                return this.items.reduce((sum, it) => sum + this.itemSubtotal(it), 0);
                            },
                            get total() {
                                return this.servicesSubtotal + this.deliveryFee;
                            },
                            get savings() {
                                return 10000 * this.totalPairs;
                            },
                            formatRp(val) {
                                return 'Rp ' + val.toLocaleString('id-ID');
                            },
                            get deliverySummaryText() {
                                return this.isPaidDelivery
                                    ? ('Pickup & Delivery > 2 km (' + this.deliveryKm + ' km = ' + this.formatRp(this.deliveryFee) + ')')
                                    : this.delivery;
                            },
                            get waUrl() {
                                let lines = this.items.map((it, idx) => {
                                    let addons = [];
                                    if (it.express) addons.push('Express 1 Hari');
                                    if (it.leather) addons.push('Leather & Suede');
                                    let addonText = addons.length ? ' + ' + addons.join(' & ') : '';
                                    return (idx + 1) + '. ' + it.pkgName + ' (' + it.qty + ' psg' + addonText + ') = ' + this.formatRp(this.itemSubtotal(it));
                                });
                                let msg = 'Halo LKClean LKTech, saya ingin order laundry sepatu:\n'
                                    + lines.join('\n') + '\n'
                                    + '• Total Sepatu: ' + this.totalPairs + ' pasang\n'
                                    + '• Pengantaran: ' + this.deliverySummaryText + '\n'
                                    + '• Total Biaya: ' + this.formatRp(this.total);
                                return 'https://wa.me/628567354046?text=' + encodeURIComponent(msg);
                            },
                            async submitCheckout() {
                                this.checkoutError = '';
                                if (!this.customerName.trim() || !this.customerPhone.trim()) {
                                    this.checkoutError = 'Nama lengkap dan Nomor WhatsApp wajib diisi.';
                                    return;
                                }
                                this.isSubmitting = true;
                                try {
                                    const token = document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '';
                                    const res = await fetch('{{ route('lkclean.checkout.process') }}', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json',
                                            'X-CSRF-TOKEN': token
                                        },
                                        body: JSON.stringify({
                                            customer_name: this.customerName,
                                            customer_phone: this.customerPhone,
                                            customer_email: this.customerEmail || null,
                                            customer_address: this.customerAddress || null,
                                            items: this.items.map(it => ({
                                                package_name: it.pkgName,
                                                quantity: it.qty,
                                                express_addon: !!it.express,
                                                leather_addon: !!it.leather
                                            })),
                                            delivery_option: this.delivery,
                                            delivery_distance_km: this.isPaidDelivery ? Math.max(1, Number(this.deliveryKm || 1)) : 0,
                                            notes: this.customerNotes || null
                                        })
                                    });
                                    const data = await res.json();
                                    if (!res.ok) {
                                        this.checkoutError = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Gagal memproses pesanan.');
                                        return;
                                    }
                                    window.location.href = data.redirect_url;
                                } catch (e) {
                                    this.checkoutError = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
                                } finally {
                                    this.isSubmitting = false;
                                }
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

                        {{-- Daftar Paket Dipilih (muncul saat pilih > 1 jenis paket/sepatu berbeda) --}}
                        <div x-show="items.length > 1" x-cloak class="mb-4 bg-sky-soft border border-blue-100 rounded-2xl p-3 space-y-1.5">
                            <div class="flex items-center justify-between text-[11px] font-extrabold text-navy-lk uppercase tracking-wider px-1 mb-1">
                                <span>Daftar Sepatu / Paket (<span x-text="items.length"></span> Grup &bull; <span x-text="totalPairs"></span> Pasang)</span>
                                <button type="button" @click="addAnotherItem()" class="text-cyan-700 hover:underline cursor-pointer">+ Tambah</button>
                            </div>
                            <template x-for="(it, idx) in items" :key="idx">
                                <div @click="activeIdx = idx"
                                     :style="activeIdx === idx ? 'background-color:#ffffff;border-color:#003b8e;box-shadow:0 2px 8px rgba(0,59,142,0.12);' : 'background-color:rgba(255,255,255,0.65);border-color:#dbeafe;'"
                                     class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl border text-xs cursor-pointer transition-all">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-bold text-gray-900 truncate">
                                            <span class="text-navy-lk" x-text="'#' + (idx + 1) + ' '"></span>
                                            <span x-text="it.pkgName"></span>
                                            <span class="text-gray-500 font-semibold" x-text="' × ' + it.qty + ' psg'"></span>
                                        </div>
                                        <div class="text-[10px] text-cyan-700 font-semibold" x-show="it.express || it.leather">
                                            <span x-show="it.express">+ Express 1 Hari</span>
                                            <span x-show="it.express && it.leather"> &bull; </span>
                                            <span x-show="it.leather">+ Leather &amp; Suede</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 shrink-0">
                                        <span class="font-extrabold text-navy-lk" x-text="formatRp(itemSubtotal(it))"></span>
                                        <button type="button" @click.stop="removeItem(idx)" title="Hapus item"
                                                class="w-6 h-6 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 flex items-center justify-center cursor-pointer">
                                            <i class='bx bx-trash text-xs'></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{-- Pilih Paket --}}
                        <div class="mb-4">
                            <div class="flex items-center justify-between mb-1.5 gap-2">
                                <label class="block font-bold text-gray-600 uppercase tracking-wider" style="font-size: 11px;">
                                    1. Pilih Paket Perawatan
                                    <span x-show="items.length > 1" class="text-navy-lk" x-text="'(Grup #' + (activeIdx + 1) + ')'"></span>
                                </label>
                                <button type="button" @click="addAnotherItem()"
                                        class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-700 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 border border-blue-200 px-2.5 py-1 rounded-lg transition-colors cursor-pointer whitespace-nowrap">
                                    <i class='bx bx-plus-circle text-sm'></i> Tambah Paket Lain
                                </button>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" @click="selectPkg('Easy Clean', 30000)"
                                        :style="activeItem.pkgName === 'Easy Clean' ? 'background-color:#003b8e;color:#ffffff;border-color:#003b8e;' : 'background-color:#f8fafc;color:#1f2937;border-color:#e2e8f0;'"
                                        class="px-3 py-2 rounded-xl border text-left transition-all cursor-pointer">
                                    <span class="block text-xs font-bold">Easy Clean</span>
                                    <span class="block line-through opacity-60" style="font-size: 10px;">Rp 40.000</span>
                                    <span class="block font-bold" style="font-size: 11px;">Rp 30.000 / psg</span>
                                </button>
                                <button type="button" @click="selectPkg('Basic Clean', 35000)"
                                        :style="activeItem.pkgName === 'Basic Clean' ? 'background-color:#003b8e;color:#ffffff;border-color:#003b8e;' : 'background-color:#f8fafc;color:#1f2937;border-color:#e2e8f0;'"
                                        class="px-3 py-2 rounded-xl border text-left transition-all cursor-pointer">
                                    <span class="block text-xs font-bold">Basic Clean</span>
                                    <span class="block line-through opacity-60" style="font-size: 10px;">Rp 45.000</span>
                                    <span class="block font-bold" style="font-size: 11px;">Rp 35.000 / psg</span>
                                </button>
                                <button type="button" @click="selectPkg('Deep Clean', 50000)"
                                        :style="activeItem.pkgName === 'Deep Clean' ? 'background-color:#003b8e;color:#ffffff;border-color:#003b8e;' : 'background-color:#f8fafc;color:#1f2937;border-color:#e2e8f0;'"
                                        class="px-3 py-2 rounded-xl border text-left transition-all cursor-pointer">
                                    <span class="block text-xs font-bold">Deep Clean ★</span>
                                    <span class="block line-through opacity-60" style="font-size: 10px;">Rp 60.000</span>
                                    <span class="block font-bold" style="font-size: 11px;">Rp 50.000 / psg</span>
                                </button>
                                <button type="button" @click="selectPkg('Premium Clean', 60000)"
                                        :style="activeItem.pkgName === 'Premium Clean' ? 'background-color:#003b8e;color:#ffffff;border-color:#003b8e;' : 'background-color:#f8fafc;color:#1f2937;border-color:#e2e8f0;'"
                                        class="px-3 py-2 rounded-xl border text-left transition-all cursor-pointer">
                                    <span class="block text-xs font-bold">Premium Clean</span>
                                    <span class="block line-through opacity-60" style="font-size: 10px;">Rp 70.000</span>
                                    <span class="block font-bold" style="font-size: 11px;">Rp 60.000 / psg</span>
                                </button>
                            </div>
                        </div>

                        {{-- Jumlah & Tambahan --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                            <div>
                                <label class="block font-bold text-gray-600 uppercase tracking-wider mb-1.5" style="font-size: 11px;">
                                    2. Jumlah Pasang <span x-show="items.length > 1" x-text="'(#' + (activeIdx + 1) + ')'"></span>
                                </label>
                                <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden bg-gray-50 w-full">
                                    <button type="button" @click="if(activeItem.qty > 1) activeItem.qty--" class="px-4 py-2 font-black text-gray-700 hover:bg-gray-200 cursor-pointer">-</button>
                                    <span x-text="activeItem.qty + ' Pasang'" class="flex-1 text-center text-xs font-extrabold text-gray-900"></span>
                                    <button type="button" @click="activeItem.qty++" class="px-4 py-2 font-black text-gray-700 hover:bg-gray-200 cursor-pointer">+</button>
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

                        {{-- Pilih Jarak / Angka Tarif Antar jika > 2 km (Maks 4 km, 1 km = Rp 0) --}}
                        <div x-show="isPaidDelivery" x-cloak x-transition
                             class="mb-4 bg-sky-soft border border-blue-200 rounded-2xl p-3 flex flex-wrap items-center justify-between gap-2.5">
                            <div>
                                <p class="text-[11px] font-extrabold text-navy-lk uppercase tracking-wider">Pilih Tarif Transportasi (Maks. 4 km)</p>
                                <p class="text-[11px] text-gray-600">1 km = Rp 0 &bull; 2–4 km tarif Rp 10.000/km.</p>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button" @click="if(deliveryKm > 1) deliveryKm--"
                                        class="w-8 h-8 rounded-lg bg-white border border-blue-200 font-black text-navy-lk hover:bg-blue-50 cursor-pointer">-</button>
                                <select x-model.number="deliveryKm"
                                        class="px-2.5 py-1.5 rounded-lg border border-blue-200 bg-white text-xs font-extrabold text-navy-lk focus:outline-none">
                                    @for($km = 1; $km <= 4; $km++)
                                        <option value="{{ $km }}">{{ $km }} km (Rp {{ number_format(($km - 1) * 10000, 0, ',', '.') }})</option>
                                    @endfor
                                </select>
                                <button type="button" @click="if(deliveryKm < 4) deliveryKm++"
                                        class="w-8 h-8 rounded-lg bg-white border border-blue-200 font-black text-navy-lk hover:bg-blue-50 cursor-pointer">+</button>
                            </div>
                        </div>

                        {{-- Add-ons --}}
                        <div class="flex flex-wrap items-center gap-2 mb-4 text-xs">
                            <label class="inline-flex items-center gap-1.5 cursor-pointer select-none bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-200">
                                <input type="checkbox" x-model="activeItem.express" class="rounded text-blue-600">
                                <span class="font-semibold text-gray-700">Express 1 Hari (+Rp 15rb)</span>
                            </label>
                            <label class="inline-flex items-center gap-1.5 cursor-pointer select-none bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-200">
                                <input type="checkbox" x-model="activeItem.leather" class="rounded text-blue-600">
                                <span class="font-semibold text-gray-700">Leather &amp; Suede (+Rp 15rb)</span>
                            </label>
                        </div>

                        {{-- Total & Submit --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-gray-100">
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <p class="font-bold text-gray-500 uppercase" style="font-size: 10px;">
                                        Estimasi (<span x-text="totalPairs"></span> Pasang)
                                    </p>
                                    <span x-text="'Hemat ' + formatRp(savings)" class="font-extrabold px-1.5 py-0.5 rounded-full" style="font-size: 9px; background-color: #fee2e2; color: #dc2626;"></span>
                                </div>
                                <p x-text="formatRp(total)" class="font-montserrat font-black text-xl sm:text-2xl" style="color: #003b8e;"></p>
                                <p x-show="deliveryFee > 0" x-cloak class="text-[11px] font-semibold text-cyan-700"
                                   x-text="'Termasuk antar ' + formatRp(deliveryFee) + ' (' + deliveryKm + ' km)'"></p>
                            </div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <a :href="waUrl" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 px-4 py-3 text-white font-bold rounded-xl shadow-md transition-all text-xs sm:text-sm hover:opacity-95"
                                   style="background-color: #10b981;">
                                    <i class='bx bxl-whatsapp text-lg'></i> Pesan Sekarang
                                </a>
                                <button type="button" @click="showCheckoutModal = true"
                                        class="inline-flex items-center gap-1.5 px-4 py-3 text-white font-bold rounded-xl shadow-md transition-all text-xs sm:text-sm hover:opacity-95 cursor-pointer"
                                        style="background: linear-gradient(135deg, #003b8e 0%, #0284c7 100%);">
                                    <i class='bx bx-qr-scan text-lg'></i> Pembayaran
                                </button>
                            </div>
                        </div>

                        {{-- Modal Form Data Pelanggan -> Pembayaran QRIS LKTech --}}
                        <div x-show="showCheckoutModal" x-cloak @click.self="showCheckoutModal = false"
                             @keydown.escape.window="showCheckoutModal = false"
                             class="fixed inset-0 z-50 bg-black/65 backdrop-blur-sm flex items-center justify-center p-4">
                            <div class="bg-white rounded-3xl max-w-md w-full p-5 sm:p-6 shadow-2xl border border-blue-100 relative max-h-[92vh] overflow-y-auto" @click.stop>
                                <div class="flex items-start justify-between gap-3 mb-4">
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-cyan-700">Checkout QRIS LKTech</span>
                                        <h4 class="font-montserrat font-black text-lg text-navy-lk leading-tight">Data Pelanggan &amp; Invoice</h4>
                                    </div>
                                    <button type="button" @click="showCheckoutModal = false" aria-label="Tutup modal"
                                            class="w-8 h-8 rounded-full bg-gray-100 text-gray-500 hover:bg-red-50 hover:text-red-600 flex items-center justify-center shrink-0 transition-colors cursor-pointer">
                                        <i class='bx bx-x text-xl'></i>
                                    </button>
                                </div>

                                {{-- Ringkasan Multi-Paket & Kontrol Cepat Sesuai Paket --}}
                                <div class="bg-sky-soft border border-sky-soft rounded-2xl p-3.5 mb-4 text-xs space-y-2">
                                    <template x-for="(it, idx) in items" :key="idx">
                                        <div class="space-y-1.5 pb-1.5 border-b border-blue-100/70">
                                            <div class="flex items-center justify-between gap-2 text-gray-800">
                                                <div>
                                                    <span class="font-bold" x-text="it.pkgName + ' × ' + it.qty + ' psg'"></span>
                                                    <span class="text-[10px] text-cyan-700 font-semibold" x-show="it.express || it.leather">
                                                        (<span x-show="it.express">Express</span><span x-show="it.express && it.leather">, </span><span x-show="it.leather">Leather/Suede</span>)
                                                    </span>
                                                </div>
                                                <div class="flex items-center gap-1.5 shrink-0">
                                                    <button type="button" @click="if(it.qty > 1) it.qty--" class="w-5 h-5 rounded bg-white border border-blue-200 font-bold text-navy-lk cursor-pointer">-</button>
                                                    <button type="button" @click="it.qty++" class="w-5 h-5 rounded bg-white border border-blue-200 font-bold text-navy-lk cursor-pointer">+</button>
                                                    <span class="font-bold text-gray-900 ml-1" x-text="formatRp(itemSubtotal(it))"></span>
                                                </div>
                                            </div>
                                            <div class="flex flex-wrap gap-2 text-[11px]" x-show="items.length === 1">
                                                <label class="inline-flex items-center gap-1 cursor-pointer select-none">
                                                    <input type="checkbox" x-model="it.express" class="rounded text-blue-600">
                                                    <span class="font-semibold text-gray-700">Express (+15rb)</span>
                                                </label>
                                                <label class="inline-flex items-center gap-1 cursor-pointer select-none">
                                                    <input type="checkbox" x-model="it.leather" class="rounded text-blue-600">
                                                    <span class="font-semibold text-gray-700">Leather/Suede (+15rb)</span>
                                                </label>
                                            </div>
                                        </div>
                                    </template>

                                    <div class="space-y-1.5">
                                        <select x-model="delivery" class="w-full px-2.5 py-1.5 rounded-lg border border-blue-200 bg-white text-[11px] font-semibold text-gray-800 focus:outline-none">
                                            <option value="Antar Sendiri ke Workshop (Gratis)">Antar Sendiri ke Workshop (Gratis)</option>
                                            <option value="Pickup & Delivery < 2 km (Gratis)">Pickup &amp; Delivery &lt; 2 km (Gratis)</option>
                                            <option value="Pickup & Delivery > 2 km (Rp 10.000/km)">Pickup &amp; Delivery &gt; 2 km (Rp 10.000/km)</option>
                                        </select>
                                        <div x-show="isPaidDelivery" class="flex items-center justify-between gap-2">
                                            <span class="text-[11px] font-semibold text-gray-700">Jarak Antar (Maks. 4 km):</span>
                                            <select x-model.number="deliveryKm" class="px-2 py-1 rounded-lg border border-blue-200 bg-white text-[11px] font-bold text-navy-lk">
                                                @for($km = 1; $km <= 4; $km++)
                                                    <option value="{{ $km }}">{{ $km }} km (Rp {{ number_format(($km - 1) * 10000, 0, ',', '.') }})</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>

                                    <div class="flex justify-between font-black text-navy-lk border-t border-blue-100 pt-1.5 text-xs">
                                        <span>Total (<span x-text="totalPairs"></span> Pasang)</span>
                                        <span x-text="formatRp(total)"></span>
                                    </div>
                                </div>

                                <div x-show="checkoutError" class="mb-3 bg-red-50 border border-red-200 text-red-700 text-xs font-semibold px-3 py-2 rounded-xl" x-text="checkoutError"></div>

                                <form @submit.prevent="submitCheckout()" class="space-y-3">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                        <input type="text" x-model="customerName" required placeholder="Contoh: Budi Santoso"
                                               class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp <span class="text-red-500">*</span></label>
                                        <input type="text" x-model="customerPhone" required placeholder="Contoh: 085612345678"
                                               class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Email <span class="text-gray-400 font-normal">(Opsional — untuk kirim PDF Invoice)</span></label>
                                        <input type="email" x-model="customerEmail" placeholder="nama@email.com"
                                               class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Penjemputan / Domisili</label>
                                        <input type="text" x-model="customerAddress" placeholder="Contoh: Villa Mutiara 1 Blok i-18, Bogor"
                                               class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Sepatu <span class="text-gray-400 font-normal">(Opsional)</span></label>
                                        <input type="text" x-model="customerNotes" placeholder="Misal: 1 pasang putih kanvas, 1 pasang running"
                                               class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-xs sm:text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>

                                    <button type="submit" :disabled="isSubmitting"
                                            class="w-full py-3 rounded-xl text-white font-bold text-sm shadow-lg flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60"
                                            style="background: linear-gradient(135deg, #003b8e 0%, #0284c7 100%);">
                                        <i class='bx bx-loader-alt bx-spin text-lg' x-show="isSubmitting"></i>
                                        <i class='bx bx-qr-scan text-lg' x-show="!isSubmitting"></i>
                                        <span x-text="isSubmitting ? 'Membuat Pesanan...' : 'Lanjut Pembayaran QRIS LKTech'"></span>
                                    </button>
                                </form>
                            </div>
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
