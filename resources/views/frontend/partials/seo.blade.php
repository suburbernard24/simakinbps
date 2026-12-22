@php
    $seoTitle = $seoTitle ?? ($brandName ?? 'NATAS BPS MANGGARAI') . ' - ' . ($headerNama ?? 'BPS Kabupaten Manggarai');
    $seoDesc  = $seoDesc ?? ($brandTagline ?? 'Satu Ruang, Beragam Layanan Statistik.') . ' Portal Pelayanan Statistik Terpadu (PST), Katalog Publikasi, Tabel Dinamis, dan Konsultasi Statistik Resmi BPS Kabupaten Manggarai.';
    $seoUrl   = $seoUrl ?? url()->current();
    $seoImage = $seoImage ?? ($logoNatas ?? asset('images/LogoFE_natas.webp'));
    $seoType  = $seoType ?? 'website';
    $seoKeys  = $seoKeys ?? 'NATAS BPS Manggarai, BPS Kabupaten Manggarai, SIMAKIN BPS, Pelayanan Statistik Terpadu, Data Statistik Manggarai, Katalog Publikasi BPS, Tabel Dinamis Manggarai, Konsultasi Statistik, Ruteng, NTT';
    $isHome   = request()->is('/');
@endphp

<link rel="canonical" href="{{ $seoUrl }}">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta name="keywords" content="{{ $seoKeys }}">
<meta name="author" content="{{ $headerNama ?? 'BPS Kabupaten Manggarai' }}">

<!-- Open Graph / Facebook / WhatsApp -->
<meta property="og:type" content="{{ $seoType }}">
<meta property="og:locale" content="id_ID">
<meta property="og:site_name" content="{{ $brandName ?? 'NATAS BPS MANGGARAI' }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDesc }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:image" content="{{ $seoImage }}">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
<meta name="twitter:image" content="{{ $seoImage }}">

@if($isHome)
@php
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'GovernmentOrganization',
        'name' => $headerNama ?? 'BPS Kabupaten Manggarai',
        'alternateName' => $brandName ?? 'NATAS BPS MANGGARAI',
        'url' => url('/'),
        'logo' => $seoImage,
        'description' => $seoDesc,
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Ruteng',
            'addressRegion' => 'Nusa Tenggara Timur',
            'addressCountry' => 'ID',
        ],
    ];
    $siteSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $brandName ?? 'NATAS BPS MANGGARAI',
        'url' => url('/'),
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => route('publikasi.tabel') . '?q={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($siteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@else
@php
    $pageSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => $seoTitle,
        'description' => $seoDesc,
        'url' => $seoUrl,
        'isPartOf' => [
            '@type' => 'WebSite',
            'name' => $brandName ?? 'NATAS BPS MANGGARAI',
            'url' => url('/'),
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($pageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
