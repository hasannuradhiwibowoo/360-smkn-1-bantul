<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="site-scaled scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $title ?? config('app.name'))</title>

    <meta name="description" content="@yield('meta_description', $metaDescription ?? 'SMK Negeri 1 Bantul | Sekolah Menengah Kejuruan')">
    <meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large, max-snippet:-1')">
    <meta name="keywords" content="@yield('meta_keywords', 'SMK Negeri 1 Bantul, SMK Bantul, sekolah kejuruan, SMK 1 Bantul')">
    <meta name="author" content="SMK Negeri 1 Bantul">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    @if($googleVerification = config('school.seo.google_verification'))
        <meta name="google-site-verification" content="{{ $googleVerification }}">
    @endif
    @if($bingVerification = config('school.seo.bing_verification'))
        <meta name="msvalidate.01" content="{{ $bingVerification }}">
    @endif

    {{-- Open Graph --}}
    <meta property="og:site_name" content="SMK Negeri 1 Bantul">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', $title ?? 'SMK Negeri 1 Bantul')">
    <meta property="og:description" content="@yield('meta_description', 'SMK Negeri 1 Bantul | Sekolah Menengah Kejuruan')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta property="og:locale" content="id_ID">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.svg'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', $title ?? 'SMK Negeri 1 Bantul')">
    <meta name="twitter:description" content="@yield('meta_description', 'SMK Negeri 1 Bantul | Sekolah Menengah Kejuruan')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-default.svg'))">

    <meta name="theme-color" content="#1d4ed8">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @php
        /* Structured data site-wide supaya Google memahami situs ini sebagai
           sekolah (EducationalOrganization) dan bukan sekadar halaman acak. */
        $identity = config('school.identity', []);
        $contact = config('school.contact', []);
        $seo = config('school.seo', []);
        $socialUrls = collect(config('school.socials', []))->pluck('url')->filter()->values()->all();

        $organization = [
            '@type' => 'EducationalOrganization',
            'name' => $identity['name'] ?? config('app.name'),
            'url' => url('/'),
            'logo' => asset($identity['logo'] ?? 'images/logo.png'),
            'description' => $seo['description'] ?? null,
            'telephone' => $contact['phone'] ?? null,
            'email' => $contact['email'] ?? null,
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $contact['address'] ?? null,
                'addressLocality' => 'Bantul',
                'addressRegion' => 'Daerah Istimewa Yogyakarta',
                'postalCode' => '55715',
                'addressCountry' => 'ID',
            ], fn ($value): bool => $value !== null),
            'sameAs' => $socialUrls,
        ];
        $organization = array_filter($organization, fn ($value) => $value !== null && $value !== []);

        $structuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                $organization,
                [
                    '@type' => 'WebSite',
                    'name' => $identity['name'] ?? config('app.name'),
                    'url' => url('/'),
                    'inLanguage' => 'id-ID',
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="min-h-screen bg-surface font-sans text-ink antialiased">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-brand-700 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Lewati ke konten utama
    </a>

    @php
        /* Halaman yang diawali hero gelap: navbar transparan lalu putih blur saat scroll. */
        $hasDarkHero = View::hasSection('dark-hero');

        /* Halaman imersif (mis. School Map): navbar tetap transparan. */
        $alwaysTransparentNavbar = View::hasSection('navbar-transparent');
    @endphp

    <x-navbar :has-hero="$hasDarkHero" :always-transparent="$alwaysTransparentNavbar" />

    <main id="main-content" class="{{ $hasDarkHero ? 'site-main-overlay' : '' }}">
        @yield('content')
    </main>

    @unless(View::hasSection('no-footer'))
        <x-footer />
    @endunless

    @stack('scripts')
</body>
</html>
