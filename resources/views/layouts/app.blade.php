<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="site-scaled scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $title ?? config('app.name'))</title>

    <meta name="description" content="@yield('meta_description', $metaDescription ?? 'SMK Negeri 1 Bantul | Sekolah Menengah Kejuruan')">
    <meta name="keywords" content="@yield('meta_keywords', 'SMK Negeri 1 Bantul, SMK Bantul, sekolah kejuruan, SMK 1 Bantul')">
    <meta name="author" content="SMK Negeri 1 Bantul">
    <link rel="canonical" href="@yield('canonical', url()->current())">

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

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="min-h-screen bg-surface font-sans text-ink antialiased">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-brand-700 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Lewati ke konten utama
    </a>

    {{-- Logo sekolah mengambang di kanan atas (pengganti navbar). --}}
    <a href="{{ route('beranda') }}" aria-label="Beranda {{ $school['identity']['name'] ?? 'SMK Negeri 1 Bantul' }}"
       class="fixed top-4 right-4 z-30 flex h-12 w-12 items-center justify-center rounded-full bg-white/90 shadow-lg ring-1 ring-black/5 backdrop-blur transition hover:bg-white lg:top-5 lg:right-6">
        <img src="{{ asset($school['identity']['logo'] ?? 'gambar/logo.png') }}"
             alt="Logo {{ $school['identity']['name'] ?? 'SMK Negeri 1 Bantul' }}"
             width="40" height="40" class="h-9 w-9 object-contain">
    </a>

    <main id="main-content">
        @include('partials.flash')
        @yield('content')
    </main>

    @unless(View::hasSection('no-footer'))
        <x-footer />
    @endunless

    @stack('scripts')
</body>
</html>
