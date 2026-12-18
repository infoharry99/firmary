@php
    $metaTitle = trim($__env->yieldContent('title', 'Firmery — Business Automation Consultancy for UK Accountancy Practices'));
    $metaDescription = trim($__env->yieldContent('meta_description', 'Firmery is a specialist UK business automation consultancy for accountancy practices. Book a Practice Automation Audit (from £997) to pinpoint admin hours leakage and rank your top three automation opportunities.'));
    $metaRobots = trim($__env->yieldContent('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'));
    $canonicalUrl = trim($__env->yieldContent('canonical', url()->current()));
    $ogType = trim($__env->yieldContent('og_type', 'website'));
    $ogImage = trim($__env->yieldContent('og_image', asset('images/hero-desk.jpg')));
@endphp
<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $metaRobots }}">
    <meta name="googlebot" content="{{ $metaRobots }}">
    <meta name="bingbot" content="{{ $metaRobots }}">
    <meta name="author" content="Firmery (Azeem Automations Ltd.)">
    <meta name="theme-color" content="#141D31">
    <meta name="geo.region" content="GB">
    <meta name="geo.placename" content="United Kingdom">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="en-GB" href="{{ $canonicalUrl }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonicalUrl }}">
    <link rel="alternate" type="text/plain" title="LLMs.txt" href="{{ url('/llms.txt') }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <!-- Open Graph / Social -->
    <meta property="og:locale" content="en_GB">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="Firmery">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="800">
    <meta property="og:image:alt" content="Firmery — Business Automation Consultancy for UK Accountancy Practices">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Fonts & Assets -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/firmery.css') }}">
    <script src="{{ asset('js/firmery.js') }}" defer></script>

    <!-- Core Organization & Website Schema (GEO / AIO / SEO) -->
    @php
        $baseSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'ProfessionalService',
                    '@id' => url('/') . '#organization',
                    'name' => 'Firmery',
                    'legalName' => 'Azeem Automations Ltd.',
                    'url' => url('/'),
                    'logo' => asset('favicon.svg'),
                    'image' => asset('images/hero-desk.jpg'),
                    'description' => 'Specialist UK business automation consultancy helping accountancy practices identify administrative hours leakage and prioritise practical workflow improvements.',
                    'telephone' => '+44-20-4600-7602',
                    'email' => 'azeem@firmery.co.uk',
                    'areaServed' => [
                        '@type' => 'Country',
                        'name' => 'United Kingdom',
                    ],
                    'serviceType' => [
                        'Practice Automation Audit',
                        'Workflow Assessment',
                        'Hours-Leakage Analysis',
                        'Accountancy Automation Consulting',
                    ],
                    'priceRange' => '£897 - £1,997',
                    'openingHoursSpecification' => [
                        '@type' => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                        'opens' => '09:00',
                        'closes' => '18:00',
                    ],
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => '+44-20-4600-7602',
                        'email' => 'azeem@firmery.co.uk',
                        'contactType' => 'customer service',
                        'areaServed' => 'GB',
                        'availableLanguage' => ['English'],
                    ],
                    'knowsAbout' => [
                        'UK Accountancy Practice Automation',
                        'Practice Automation Audit',
                        'Workflow Assessment',
                        'Hours-Leakage Analysis',
                        'Client Onboarding Automation',
                        'Document Chasing Workflows',
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'url' => url('/'),
                    'name' => 'Firmery',
                    'inLanguage' => 'en-GB',
                    'publisher' => [
                        '@id' => url('/') . '#organization',
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($baseSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')
</head>
<body class="bg-surface text-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col">
        <x-header />

        <main id="top" class="flex-1">
            @yield('content')
        </main>

        <x-footer />
    </div>

    <x-whatsapp-button />
</body>
</html>
