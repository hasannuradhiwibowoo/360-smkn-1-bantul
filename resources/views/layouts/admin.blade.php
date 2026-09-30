<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin | SMK Negeri 1 Bantul')</title>

    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0f172a">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="h-full bg-slate-100 font-sans text-ink antialiased">
    <a href="#admin-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-lg focus:bg-brand-700 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Lewati ke konten utama
    </a>

    {{--
        `wide` melacak apakah layar selebar desktop (>= 1024px, titik `lg`).

        Sidebar memakai `x-show="sidebar || wide"`. Sebelumnya `x-show="sidebar
        || undefined"`: nilai `undefined` itu falsy, jadi Alpine menulis
        display:none pada sidebar di SEMUA lebar layar — termasuk desktop.
        Akibatnya menu admin tidak pernah tampil di desktop, sementara tombol
        pembukanya disembunyikan (`lg:hidden`) dan layout tetap menyisakan
        ruangnya (`lg:pl-72`). Diperiksa di 1920px: sidebar ber-display none.
    --}}
    <div x-data="{
            sidebar: false,
            wide: window.matchMedia('(min-width: 1024px)').matches,
         }"
         @resize.window.debounce.100ms="wide = window.matchMedia('(min-width: 1024px)').matches"
         class="min-h-full">

        {{-- Sidebar --}}
        @include('admin.partials.sidebar')

        {{-- Konten --}}
        <div class="lg:pl-72">

            @include('admin.partials.topbar')

            <main id="admin-content" class="px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-7xl">
                    @include('admin.partials.flash')
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <x-confirm-dialog />

    @stack('scripts')
</body>
</html>
