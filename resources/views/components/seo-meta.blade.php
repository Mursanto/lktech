@props([
    'title' => 'LKTech Indonesia — Solusi IT Terpadu & Laptop Berkualitas',
    'description' => 'LKTech Indonesia – Jual laptop bekas berkualitas bergaransi software lifetime, service PC/laptop, rakit PC, sewa laptop, jasa website, dan layanan mitra terpercaya.',
    'keywords' => 'LKTech Indonesia, laptop bekas bogor, service laptop bogor, rakit pc bogor, jasa website, sewa laptop',
    'author' => 'LKTech Indonesia',
    'robots' => 'index, follow',
    'canonical' => null,
    'image' => null,
    'type' => 'website',
    'schemaType' => 'Service',
    'serviceName' => null,
    'area' => 'Kota Bogor, Jawa Barat',
    'phone' => '+628567354046',
    'breadcrumbs' => null,
    'schema' => null,
])

@php
    $canonicalUrl = $canonical ?: url()->current();
    $ogImage = $image ?: asset('images/LKtech.webp');

    if (is_array($schema)) {
        $jsonLd = $schema;
    } else {
        $entity = [
            '@type' => $schemaType,
            '@id' => $canonicalUrl . '#entity',
            'name' => $serviceName ?: $title,
            'description' => $description,
            'url' => $canonicalUrl,
            'image' => $ogImage,
        ];

        if ($schemaType === 'Service') {
            $entity['provider'] = [
                '@type' => 'Organization',
                'name' => 'LKTech Indonesia',
                'url' => url('/'),
                'telephone' => $phone,
            ];
            $entity['areaServed'] = $area;
        } elseif ($schemaType === 'LocalBusiness') {
            $entity['telephone'] = $phone;
            $entity['areaServed'] = $area;
            $entity['address'] = [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Villa Mutiara 1 Sektor 2 BLOK i-18 No. 03, Mekarwangi',
                'addressLocality' => 'Tanah Sereal, Kota Bogor',
                'addressRegion' => 'Jawa Barat',
                'postalCode' => '16168',
                'addressCountry' => 'ID',
            ];
        } else {
            $entity['publisher'] = [
                '@type' => 'Organization',
                'name' => 'LKTech Indonesia',
                'url' => url('/'),
            ];
        }

        $graph = [$entity];

        if (is_array($breadcrumbs) && count($breadcrumbs) > 0) {
            $items = [];
            foreach ($breadcrumbs as $idx => $crumb) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $idx + 1,
                    'name' => $crumb['name'],
                    'item' => $crumb['url'],
                ];
            }
            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => $items,
            ];
        }

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }
@endphp

<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $keywords }}">
<meta name="author" content="{{ $author }}">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonicalUrl }}">

<!-- Open Graph -->
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:site_name" content="LKTech Indonesia">
<meta property="og:locale" content="id_ID">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $ogImage }}">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $ogImage }}">

<!-- Structured Data JSON-LD -->
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
