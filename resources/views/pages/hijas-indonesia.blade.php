<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hijas Indonesia (PT. Hijrah Jaya Solusi) – IT Security &amp; System Integrator | Mitra LKTech</title>
    <meta name="description" content="PT. Hijrah Jaya Solusi (HIJAS Indonesia) – Mitra resmi LKTech untuk IT Security System, Mini Data Center, Virtualization, Penetration Testing (Pentest), dan IT Service Management di Bogor &amp; Jabodetabek.">
    <meta name="keywords" content="Hijas Indonesia, PT Hijrah Jaya Solusi, IT Security Bogor, Jasa Pentest Indonesia, Mini Data Center, Fortinet Indonesia, VMware Dell Server Bogor, Managed Service IT, Mitra LKTech">
    <meta name="author" content="PT. Hijrah Jaya Solusi (HIJAS) - Mitra LKTech Indonesia">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ route('hijas-indonesia') }}">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ route('hijas-indonesia') }}">
    <meta property="og:site_name" content="LKTech Indonesia">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="Hijas Indonesia – Solusi IT Security &amp; System Integrator | LKTech">
    <meta property="og:description" content="Mitra bisnis amanah dan handal dalam solusi Teknologi Informasi &amp; Komunikasi (Hardware &amp; Software): IT Security, Mini Data Center, Virtualization, Pentest &amp; Managed Service.">
    <meta property="og:image" content="{{ asset('images/logo-hijas.webp') }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Hijas Indonesia (HIJAS) – Konsultan IT &amp; System Integrator">
    <meta name="twitter:description" content="IT Security System, Mini Data Center, Virtualization, Pentest &amp; IT Service Management – PT. Hijrah Jaya Solusi.">
    <meta name="twitter:image" content="{{ asset('images/logo-hijas.webp') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/webp" href="{{ asset('images/LKtech-sm.webp') }}">

    @php
        $hijasSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'ITService',
                    '@id' => route('hijas-indonesia') . '#organization',
                    'name' => 'PT. Hijrah Jaya Solusi (Hijas Indonesia)',
                    'alternateName' => 'HIJAS Indonesia',
                    'description' => 'Konsultan Teknologi Informasi (IT) dan System Integrator yang amanah dan handal sejak 2019, menyediakan layanan IT Security System, Mini Data Center, Virtualization, Pentest, dan IT Service Management.',
                    'url' => route('hijas-indonesia'),
                    'sameAs' => ['https://www.hijasindonesia.co.id/'],
                    'telephone' => '+6281212678495',
                    'email' => 'info@hijasindonesia.co.id',
                    'foundingDate' => '2019',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Taman Cibinong Asri, Kel. Karadenan',
                        'addressLocality' => 'Kec. Cibinong, Kabupaten Bogor',
                        'addressRegion' => 'Jawa Barat',
                        'postalCode' => '16913',
                        'addressCountry' => 'ID',
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => url('/')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Hijas Indonesia', 'item' => route('hijas-indonesia')],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($hijasSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #1e293b; overflow-x: hidden; }
        .container-hj { width: 100%; max-width: 1320px; margin-left: auto; margin-right: auto; }

        .hero-hijas {
            background: linear-gradient(135deg, #07142b 0%, #0f294a 45%, #0d5c63 82%, #0f766e 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-hijas::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.035'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .hj-hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            align-items: center;
        }
        @media (min-width: 1024px) {
            .hj-hero-grid {
                grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.95fr);
                gap: 2.5rem;
            }
        }

        .hj-glass-card {
            background: rgba(7, 20, 43, 0.56);
            border: 1px solid rgba(94, 234, 212, 0.25);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            box-shadow: 0 24px 48px -12px rgba(2, 12, 27, 0.45);
        }
        .hj-value-item {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 0.9rem;
            padding: 0.85rem;
            transition: transform 0.25s ease, background-color 0.25s ease;
        }
        .hj-value-item:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.13);
        }

        .hj-service-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            padding: 1.4rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 4px 14px -4px rgba(15, 23, 42, 0.06);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, border-color 0.28s ease;
        }
        .hj-service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 34px -12px rgba(15, 118, 110, 0.16);
            border-color: #5eead4;
        }

        .hj-tech-pill {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 0.2rem 0.55rem;
            border-radius: 9999px;
            background-color: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .hj-mission-section {
            background: linear-gradient(135deg, #07142b 0%, #0f294a 55%, #0f766e 100%);
            color: #ffffff;
        }
        .hj-mission-card {
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 1.15rem;
            padding: 1.25rem;
            backdrop-filter: blur(8px);
        }

        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased flex flex-col min-h-screen" x-data="{ openFaq: 1 }">

    <x-navbar />

    <main class="flex-grow w-full pb-20 md:pb-0">

        {{-- ─── HERO SECTION ─── --}}
        <section class="hero-hijas py-10 sm:py-14 lg:py-16 relative">
            <div class="absolute top-0 right-0 w-96 h-96 rounded-full blur-3xl opacity-20 pointer-events-none" style="background-color: #14b8a6;"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 rounded-full blur-3xl opacity-20 pointer-events-none" style="background-color: #3b82f6;"></div>

            <div class="container-hj px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="hj-hero-grid">

                    {{-- Kiri: Identitas & CTA --}}
                    <div class="text-center lg:text-left">
                        <div class="inline-flex flex-wrap items-center justify-center lg:justify-start gap-2 px-3 py-1 rounded-full mb-4 text-xs font-semibold"
                             style="background-color: rgba(20, 184, 166, 0.16); border: 1px solid rgba(94, 234, 212, 0.35); color: #99f6e4;">
                            <span class="flex items-center gap-1"><i class='bx bx-shield-quarter text-sm'></i> Layanan Mitra Resmi LKTech</span>
                            <span style="color: rgba(255,255,255,0.35);">•</span>
                            <span>Sejak 2019</span>
                        </div>

                        <h1 class="font-montserrat font-black text-white leading-tight tracking-tight mb-3"
                            style="font-size: clamp(1.65rem, 2.8vw, 2.55rem);">
                            Hijas Indonesia — <br class="hidden sm:block">
                            <span style="color: #5eead4;">Solusi IT &amp; System Integrator</span>
                        </h1>

                        <p class="text-xs sm:text-sm font-bold uppercase tracking-wider mb-3" style="color: #99f6e4;">
                            PT. Hijrah Jaya Solusi (HIJAS) &bull; Amanah &amp; Handal
                        </p>

                        <p class="text-xs sm:text-sm leading-relaxed mb-6 max-w-2xl mx-auto lg:mx-0" style="color: #e2e8f0;">
                            Mitra bisnis yang amanah dan handal dalam menyediakan solusi Teknologi Informasi dan Komunikasi (TIK), baik
                            <strong>hardware</strong> maupun <strong>software</strong> — mulai dari keamanan jaringan enterprise, mini data center, virtualisasi, penetration testing, hingga managed service IT.
                        </p>

                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3">
                            <a href="https://wa.me/6281212678495?text=Halo%20Hijas%20Indonesia%20(via%20LKTech)%2C%20kami%20ingin%20konsultasi%20solusi%20IT."
                               target="_blank" rel="noopener"
                               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white shadow-lg transition-all hover:opacity-95"
                               style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                                <i class='bx bxl-whatsapp text-lg'></i> Konsultasi via WhatsApp
                            </a>
                            <a href="#solusi"
                               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl font-bold text-xs sm:text-sm text-white transition-all hover:bg-white/20"
                               style="background-color: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.3);">
                                <i class='bx bx-layer text-base'></i> Lihat 5 Solusi IT
                            </a>
                            <a href="https://www.hijasindonesia.co.id/"
                               target="_blank" rel="noopener"
                               class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl font-semibold text-xs sm:text-sm transition-all hover:underline"
                               style="color: #99f6e4;">
                                <i class='bx bx-globe text-base'></i> hijasindonesia.co.id
                            </a>
                        </div>
                    </div>

                    {{-- Kanan: Kartu Visi & Keunggulan --}}
                    <div class="hj-glass-card p-5 sm:p-6">
                        <div class="mb-4">
                            <span class="inline-block font-extrabold uppercase tracking-widest px-2.5 py-0.5 rounded-full mb-2"
                                  style="font-size: 10px; background-color: rgba(94, 234, 212, 0.18); color: #5eead4;">
                                Visi PT. Hijrah Jaya Solusi
                            </span>
                            <h2 class="font-montserrat font-black text-white text-base sm:text-lg leading-snug">
                                "Menjadi mitra bisnis yang Amanah dan Handal dalam memberikan solusi Teknologi Informasi."
                            </h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="hj-value-item">
                                <div class="flex items-center gap-2 mb-1">
                                    <i class='bx bx-check-shield text-lg' style="color: #5eead4;"></i>
                                    <h3 class="font-bold text-white text-xs uppercase tracking-wide">IT Security Enterprise</h3>
                                </div>
                                <p class="text-xs leading-relaxed" style="color: #cbd5e1; font-size: 11px;">
                                    Dukungan teknologi keamanan terdepan (Fortinet, PANW, Check Point, Sophos, Cisco).
                                </p>
                            </div>
                            <div class="hj-value-item">
                                <div class="flex items-center gap-2 mb-1">
                                    <i class='bx bx-server text-lg' style="color: #5eead4;"></i>
                                    <h3 class="font-bold text-white text-xs uppercase tracking-wide">Data Center &amp; Cloud</h3>
                                </div>
                                <p class="text-xs leading-relaxed" style="color: #cbd5e1; font-size: 11px;">
                                    Implementasi Mini Data Center, Dell Server, VMware, Cloud, hingga NAS Storage.
                                </p>
                            </div>
                            <div class="hj-value-item">
                                <div class="flex items-center gap-2 mb-1">
                                    <i class='bx bx-bug text-lg' style="color: #5eead4;"></i>
                                    <h3 class="font-bold text-white text-xs uppercase tracking-wide">Pentest &amp; Audit</h3>
                                </div>
                                <p class="text-xs leading-relaxed" style="color: #cbd5e1; font-size: 11px;">
                                    Uji penetrasi keamanan aplikasi Web, Mobile, dan Network Security Assessment.
                                </p>
                            </div>
                            <div class="hj-value-item">
                                <div class="flex items-center gap-2 mb-1">
                                    <i class='bx bx-support text-lg' style="color: #5eead4;"></i>
                                    <h3 class="font-bold text-white text-xs uppercase tracking-wide">Managed Service</h3>
                                </div>
                                <p class="text-xs leading-relaxed" style="color: #cbd5e1; font-size: 11px;">
                                    Konsultan jaringan &amp; keamanan, dukungan operasional, serta ticketing software.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- ─── 5 PILAR LAYANAN & SOLUSI TEKNOLOGI ─── --}}
        <section id="solusi" class="py-12 sm:py-16 bg-white border-b border-gray-100">
            <div class="container-hj px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-10">
                    <span class="inline-block font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-2"
                          style="font-size: 10px; background-color: #f0fdfa; color: #0f766e; border: 1px solid #99f6e4;">
                        Layanan &amp; Solusi Teknologi
                    </span>
                    <h2 class="font-montserrat font-black text-2xl sm:text-3xl text-gray-900 tracking-tight mb-2">
                        Solusi Terintegrasi untuk Bisnis Anda
                    </h2>
                    <p class="text-xs sm:text-sm text-gray-500">
                        Didukung perangkat keras dan lunak berstandar enterprise untuk menjaga keandalan, keamanan, dan skalabilitas operasional perusahaan Anda.
                    </p>
                </div>

                @php
                    $solutions = [
                        [
                            'title' => 'IT Security System',
                            'icon' => 'bx-shield-alt-2',
                            'bg' => '#eff6ff',
                            'color' => '#1d4ed8',
                            'desc' => 'Proteksi jaringan, firewall generasi terbaru, filter email, serta perlindungan endpoint bisnis dari ancaman siber.',
                            'brands' => ['Fortinet', 'Palo Alto (PANW)', 'Check Point', 'Juniper Network', 'SonicWall', 'Barracuda', 'Cisco IronPort', 'Sophos', 'Malwarebytes'],
                        ],
                        [
                            'title' => 'Mini Data Center',
                            'icon' => 'bx-hdd',
                            'bg' => '#f0fdfa',
                            'color' => '#0f766e',
                            'desc' => 'Pembangunan ruang server &amp; mini data center terstruktur yang rapi, terpantau, dan dilengkapi sistem keselamatan ruang.',
                            'brands' => ['Kabel Belden', 'CCTV Hikvision', 'CCTV Ubiquiti', 'UniFi Network', 'APAR & Safety'],
                        ],
                        [
                            'title' => 'Virtualization & Storage',
                            'icon' => 'bx-cloud-upload',
                            'bg' => '#f5f3ff',
                            'color' => '#6d28d9',
                            'desc' => 'Konsolidasi server fisik, efisiensi sumber daya komputasi, manajemen backup terpusat, dan solusi cloud perusahaan.',
                            'brands' => ['Dell Server', 'VMware', 'Cloud Infrastructure', 'NAS Storage'],
                        ],
                        [
                            'title' => 'Pentest (Penetration Testing)',
                            'icon' => 'bx-search-alt',
                            'bg' => '#fff1f2',
                            'color' => '#be123c',
                            'desc' => 'Pengujian celah keamanan secara sistematis untuk menemukan kerentanan sebelum dieksploitasi pihak tidak bertanggung jawab.',
                            'brands' => ['Web Pentest', 'Mobile Pentest', 'Network Assessment'],
                        ],
                        [
                            'title' => 'IT Service Management',
                            'icon' => 'bx-cog',
                            'bg' => '#ecfdf5',
                            'color' => '#047857',
                            'desc' => 'Pendampingan menyeluruh mulai dari perencanaan arsitektur jaringan, dukungan harian terkelola, hingga sistem tiket.',
                            'brands' => ['IT Network & Security Consultant', 'Managed Service Support', 'Ticketing Software'],
                        ],
                    ];
                @endphp

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($solutions as $sol)
                    <article class="hj-service-card">
                        <div>
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center text-2xl shrink-0"
                                     style="background-color: {{ $sol['bg'] }}; color: {{ $sol['color'] }};">
                                    <i class='bx {{ $sol['icon'] }}'></i>
                                </div>
                                <h3 class="font-montserrat font-extrabold text-base text-gray-900 leading-snug">
                                    {{ $sol['title'] }}
                                </h3>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4">
                                {!! $sol['desc'] !!}
                            </p>
                            <div class="flex flex-wrap gap-1.5 mb-5">
                                @foreach($sol['brands'] as $brand)
                                <span class="hj-tech-pill">{{ $brand }}</span>
                                @endforeach
                            </div>
                        </div>

                        <a href="https://wa.me/6281212678495?text={{ urlencode('Halo Hijas Indonesia (via LKTech), saya ingin konsultasi mengenai layanan ' . $sol['title'] . '.') }}"
                           target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center gap-1.5 w-full py-2.5 px-4 rounded-xl font-bold text-xs transition-colors"
                           style="background-color: #f0fdfa; color: #0f766e; border: 1px solid #99f6e4;">
                            <i class='bx bxl-whatsapp text-base'></i> Konsultasi {{ $sol['title'] }}
                        </a>
                    </article>
                    @endforeach

                    {{-- Card ke-6: Sinergi LKTech + Hijas --}}
                    <article class="hj-service-card" style="background: linear-gradient(155deg, #07142b 0%, #0f294a 60%, #0f766e 100%); border-color: #14b8a6;">
                        <div>
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center text-2xl shrink-0"
                                     style="background-color: rgba(94, 234, 212, 0.18); color: #5eead4;">
                                    <i class='bx bx-buildings'></i>
                                </div>
                                <h3 class="font-montserrat font-extrabold text-base text-white leading-snug">
                                    Pengadaan &amp; Integrasi Korporat
                                </h3>
                            </div>
                            <p class="text-xs sm:text-sm leading-relaxed mb-4" style="color: #cbd5e1;">
                                Butuh pengadaan laptop/PC bisnis bersama infrastruktur jaringan, server, dan keamanannya sekaligus? Sinergi LKTech &amp; Hijas Indonesia siap menangani dari A sampai Z.
                            </p>
                        </div>
                        <a href="https://wa.me/6281212678495?text=Halo%20Hijas%20Indonesia%20%26%20LKTech%2C%20kami%20ingin%20diskusi%20kebutuhan%20pengadaan%20dan%20integrasi%20IT%20perusahaan."
                           target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center gap-1.5 w-full py-2.5 px-4 rounded-xl font-bold text-xs text-slate-900 shadow transition-opacity hover:opacity-95"
                           style="background-color: #5eead4;">
                            <i class='bx bx-send text-base'></i> Ajukan Penawaran / RFP
                        </a>
                    </article>
                </div>
            </div>
        </section>

        {{-- ─── MISI & PRINSIP KERJA ─── --}}
        <section class="hj-mission-section py-12 sm:py-14">
            <div class="container-hj px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-2xl mx-auto mb-8">
                    <span class="inline-block font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-2"
                          style="font-size: 10px; background-color: rgba(255,255,255,0.12); color: #99f6e4;">
                        Misi Perusahaan
                    </span>
                    <h2 class="font-montserrat font-black text-2xl sm:text-3xl text-white tracking-tight">
                        Komitmen Pelayanan PT. Hijrah Jaya Solusi
                    </h2>
                </div>

                @php
                    $missions = [
                        ['no' => '01', 'title' => 'Amanah Berasaskan Tauhid', 'desc' => 'Amanah dalam menjalankan setiap tugas dan tanggung jawab proyek dengan integritas penuh.'],
                        ['no' => '02', 'title' => 'Kepercayaan & Kerjasama', 'desc' => 'Menjunjung tinggi kepercayaan mitra serta membangun kerjasama jangka panjang yang saling menguntungkan.'],
                        ['no' => '03', 'title' => 'Memberikan Hasil Terbaik', 'desc' => 'Berusaha dan memberikan kualitas implementasi terbaik pada setiap pekerjaan hardware maupun software.'],
                        ['no' => '04', 'title' => 'Perbaikan Berkelanjutan', 'desc' => 'Terus belajar mengikuti perkembangan teknologi dan berintrospeksi demi peningkatan kualitas pelayanan.'],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($missions as $m)
                    <div class="hj-mission-card">
                        <span class="inline-block font-montserrat font-black text-lg mb-2" style="color: #5eead4;">{{ $m['no'] }}</span>
                        <h3 class="font-montserrat font-bold text-white text-sm mb-1.5">{{ $m['title'] }}</h3>
                        <p class="text-xs leading-relaxed" style="color: #cbd5e1;">{{ $m['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ─── FAQ ─── --}}
        <section id="faq" class="bg-white py-12 sm:py-14 border-b border-gray-100">
            <div class="container-hj px-4 sm:px-6 lg:px-8 max-w-4xl">
                <div class="text-center mb-8">
                    <span class="inline-block font-bold uppercase tracking-widest px-3 py-1 rounded-full mb-2"
                          style="font-size: 10px; background-color: #f0fdfa; color: #0f766e; border: 1px solid #99f6e4;">
                        FAQ
                    </span>
                    <h2 class="font-montserrat font-black text-2xl sm:text-3xl text-gray-900 tracking-tight">
                        Pertanyaan yang Sering Ditanyakan
                    </h2>
                </div>

                @php
                    $faqs = [
                        ['id' => 1, 'q' => 'Apakah Hijas Indonesia melayani perusahaan skala UMKM maupun korporat?', 'a' => 'Ya. PT. Hijrah Jaya Solusi melayani kebutuhan IT untuk berbagai skala bisnis, mulai dari kantor UMKM, instansi pendidikan, hingga infrastruktur perusahaan/korporasi.'],
                        ['id' => 2, 'q' => 'Apakah perangkat dan lisensi software yang disediakan resmi?', 'a' => 'Ya, seluruh perangkat keamanan (seperti Fortinet, Sophos, Check Point, Palo Alto), server Dell, VMware, hingga perangkat jaringan Ubiquiti/Belden disediakan sesuai standar dan lisensi resmi pabrikan.'],
                        ['id' => 3, 'q' => 'Bagaimana alur konsultasi atau audit keamanan (Pentest)?', 'a' => 'Anda dapat menghubungi tim kami melalui WhatsApp atau email info@hijasindonesia.co.id untuk sesi diskusi kebutuhan awal, penentuan cakupan (scope), dan penyusunan proposal penawaran.'],
                        ['id' => 4, 'q' => 'Di mana lokasi kantor Hijas Indonesia?', 'a' => 'Kantor kami berlokasi di Taman Cibinong Asri, Kel. Karadenan, Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16913, dan melayani klien di area Bogor, Jabodetabek, hingga seluruh Indonesia.'],
                    ];
                @endphp

                <div class="space-y-3">
                    @foreach($faqs as $faq)
                    <div class="rounded-2xl overflow-hidden border border-gray-200 bg-gray-50">
                        <button type="button"
                                @click="openFaq = openFaq === {{ $faq['id'] }} ? null : {{ $faq['id'] }}"
                                class="w-full px-5 py-4 text-left flex items-center justify-between gap-4 font-bold text-gray-900 text-xs sm:text-sm cursor-pointer">
                            <span>{{ $faq['q'] }}</span>
                            <i class='bx text-xl shrink-0' style="color: #0f766e;" :class="openFaq === {{ $faq['id'] }} ? 'bx-minus' : 'bx-plus'"></i>
                        </button>
                        <div x-show="openFaq === {{ $faq['id'] }}" x-transition class="px-5 pb-4 text-xs sm:text-sm text-gray-600 leading-relaxed">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ─── KONTAK & QUICK CONSULTATION ─── --}}
        <section class="py-12 sm:py-16" style="background: linear-gradient(135deg, #07142b 0%, #0f294a 55%, #0f766e 100%); color: #ffffff;">
            <div class="container-hj px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full font-bold uppercase tracking-widest mb-4"
                              style="background-color: rgba(255,255,255,0.12); border: 1px solid rgba(94, 234, 212, 0.3); color: #99f6e4; font-size: 10px;">
                            <span class="w-2 h-2 rounded-full" style="background-color: #34d399;"></span>
                            Kontak Resmi PT. Hijrah Jaya Solusi
                        </span>
                        <h2 class="font-montserrat font-black text-2xl sm:text-3xl text-white mb-3 leading-tight">
                            Diskusikan Kebutuhan Infrastruktur IT Anda
                        </h2>
                        <p class="text-xs sm:text-sm mb-6 leading-relaxed" style="color: #cbd5e1;">
                            Hubungi tim Hijas Indonesia langsung untuk konsultasi teknis, assessment keamanan siber, maupun permintaan penawaran resmi.
                        </p>

                        <div class="space-y-3 mb-7 text-xs sm:text-sm" style="color: #f1f5f9;">
                            <div class="flex items-start gap-3">
                                <i class='bx bx-map text-xl shrink-0 mt-0.5' style="color: #5eead4;"></i>
                                <span>Taman Cibinong Asri, Kel. Karadenan, Kec. Cibinong, Kabupaten Bogor, Jawa Barat 16913</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class='bx bxl-whatsapp text-xl shrink-0' style="color: #34d399;"></i>
                                <a href="https://wa.me/6281212678495" target="_blank" rel="noopener" class="font-bold text-white hover:underline">+62 812-1267-8495</a>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class='bx bx-envelope text-xl shrink-0' style="color: #5eead4;"></i>
                                <a href="mailto:info@hijasindonesia.co.id" class="font-semibold text-white hover:underline">info@hijasindonesia.co.id</a>
                            </div>
                            <div class="flex items-center gap-3">
                                <i class='bx bx-globe text-xl shrink-0' style="color: #5eead4;"></i>
                                <a href="https://www.hijasindonesia.co.id/" target="_blank" rel="noopener" class="font-semibold text-white hover:underline">https://www.hijasindonesia.co.id</a>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="https://wa.me/6281212678495?text=Halo%20Hijas%20Indonesia%20(via%20LKTech)%2C%20saya%20ingin%20konsultasi%20solusi%20IT."
                               target="_blank" rel="noopener"
                               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl font-bold text-xs sm:text-sm text-white shadow-lg transition-opacity hover:opacity-95"
                               style="background-color: #10b981;">
                                <i class='bx bxl-whatsapp text-xl'></i> Chat WhatsApp HIJAS
                            </a>
                            <a href="https://www.hijasindonesia.co.id/"
                               target="_blank" rel="noopener"
                               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl font-bold text-xs sm:text-sm bg-white text-slate-900 shadow transition-colors hover:bg-gray-100">
                                <i class='bx bx-link-external text-lg' style="color: #0f766e;"></i> Kunjungi Website Resmi
                            </a>
                        </div>
                    </div>

                    {{-- Form Brief Konsultasi Cepat -> WhatsApp --}}
                    <div x-data="{
                            company: '',
                            topic: 'IT Security System',
                            notes: '',
                            get waUrl() {
                                let msg = 'Halo Tim Hijas Indonesia (via LKTech), kami ingin konsultasi:\n'
                                    + '• Nama / Instansi: ' + (this.company || '-') + '\n'
                                    + '• Bidang Solusi: ' + this.topic + '\n'
                                    + '• Kebutuhan: ' + (this.notes || 'Mohon informasi lebih lanjut.');
                                return 'https://wa.me/6281212678495?text=' + encodeURIComponent(msg);
                            }
                         }"
                         class="bg-white text-gray-900 rounded-3xl p-6 sm:p-7 shadow-2xl">
                        <h3 class="font-montserrat font-black text-lg sm:text-xl text-gray-900 mb-1">
                            Form Konsultasi Cepat
                        </h3>
                        <p class="text-xs text-gray-500 mb-5">
                            Lengkapi brief singkat di bawah untuk langsung terhubung ke tim Hijas Indonesia via WhatsApp.
                        </p>

                        <div class="space-y-4 text-xs sm:text-sm">
                            <div>
                                <label class="block font-bold text-gray-700 mb-1.5 text-xs uppercase tracking-wider">Nama / Perusahaan / Instansi</label>
                                <input type="text" x-model="company" placeholder="Contoh: PT Maju Bersama / Budi"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-gray-800 focus:outline-none focus:border-teal-600">
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1.5 text-xs uppercase tracking-wider">Pilih Solusi Layanan</label>
                                <select x-model="topic"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-gray-800 font-semibold focus:outline-none focus:border-teal-600">
                                    <option value="IT Security System">IT Security System (Firewall / Endpoint)</option>
                                    <option value="Mini Data Center">Mini Data Center (Server Room / CCTV / Cabling)</option>
                                    <option value="Virtualization & Storage">Virtualization &amp; Storage (Dell / VMware / NAS)</option>
                                    <option value="Pentest (Penetration Testing)">Pentest (Web / Mobile / Network Audit)</option>
                                    <option value="IT Service Management">IT Service Management &amp; Managed Support</option>
                                </select>
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 mb-1.5 text-xs uppercase tracking-wider">Ringkasan Kebutuhan</label>
                                <textarea x-model="notes" rows="3" placeholder="Ceritakan singkat kebutuhan infrastruktur atau keamanan IT Anda..."
                                          class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50 text-gray-800 focus:outline-none focus:border-teal-600"></textarea>
                            </div>

                            <a :href="waUrl" target="_blank" rel="noopener"
                               class="w-full py-3 px-5 text-white font-extrabold rounded-xl shadow-lg flex items-center justify-center gap-2 text-xs sm:text-sm transition-opacity hover:opacity-95"
                               style="background: linear-gradient(135deg, #0f766e 0%, #10b981 100%);">
                                <i class='bx bxl-whatsapp text-xl'></i> Kirim Brief via WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <x-footer />
    <x-mobile-bottom-nav />

</body>
</html>
