@props(['transparent' => true, 'hasHero' => false, 'alwaysTransparent' => false])

@php
    $routeName = request()->route()?->getName() ?? '';

    /* Transparan hanya bila halaman memiliki hero gelap di belakang navbar. */
    $solid = ! $alwaysTransparent && (! $transparent || ! $hasHero);
@endphp

<header data-navbar
        class="site-navbar w-full {{ $solid ? 'is-solid' : '' }} {{ $alwaysTransparent ? 'is-always-transparent' : '' }}">
    <div class="container-page">
        <div class="flex h-16 items-center justify-between gap-3 lg:h-18">
            {{-- Logo --}}
            <a href="{{ route('beranda') }}" class="group flex min-w-0 items-center gap-2.5 rounded-lg py-1" aria-label="SMK Negeri 1 Bantul — Beranda">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center transition-transform duration-300 ease-spring group-hover:scale-105 lg:h-10 lg:w-10">
                    <img src="{{ asset($school['identity']['logo'] ?? 'gambar/logo.png') }}"
                         alt="Logo {{ $school['identity']['name'] ?? 'SMK Negeri 1 Bantul' }}"
                         width="40" height="40" class="h-full w-full object-contain">
                </span>
                <span class="nav-brand-name block min-w-0 truncate text-base font-bold leading-tight tracking-tight xl:text-lg">
                    {{ $school['identity']['name'] ?? 'SMK Negeri 1 Bantul' }}
                </span>
            </a>

            {{-- Desktop nav --}}
            <nav class="ml-auto hidden items-center lg:flex" aria-label="Navigasi utama">
                <ul class="flex items-center gap-0.5">
                    <x-nav-link label="Beranda" href="{{ route('beranda') }}" :active="$routeName === 'beranda'" />
                    <x-nav-link label="Tur 360°" href="{{ route('school-map') }}" :active="$routeName === 'school-map'" />
                </ul>
            </nav>

            <div class="flex items-center gap-2 lg:hidden">
                <button type="button" data-nav-toggle aria-expanded="false" aria-controls="mobile-nav"
                        aria-label="Buka menu navigasi"
                        class="nav-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-ink transition hover:bg-slate-50 lg:hidden">
                    <x-icon name="menu" class="h-5 w-5" />
                </button>
            </div>
        </div>
    </div>
</header>

{{-- Mobile drawer — diletakkan di luar <header> agar position: fixed stabil --}}
<div data-nav-backdrop class="fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

<div id="mobile-nav" data-nav-drawer
     class="fixed inset-y-0 right-0 z-50 flex w-[min(20rem,85vw)] translate-x-full flex-col bg-white shadow-2xl transition-transform duration-300 ease-out-expo lg:hidden"
     role="dialog" aria-modal="true" aria-label="Menu navigasi">

    <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
        <span class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center">
                <img src="{{ asset($school['identity']['logo'] ?? 'gambar/logo.png') }}"
                     alt="Logo {{ $school['identity']['name'] ?? 'SMK Negeri 1 Bantul' }}"
                     width="32" height="32" class="h-full w-full object-contain">
            </span>
            <span class="text-sm font-bold tracking-tight text-ink">
                {{ $school['identity']['name'] ?? 'SMK Negeri 1 Bantul' }}
            </span>
        </span>
        <button type="button" data-nav-close aria-label="Tutup menu"
                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted transition hover:bg-slate-100 hover:text-ink">
            <x-icon name="x" class="h-5 w-5" />
        </button>
    </div>

    <nav class="scrollbar-thin flex-1 overflow-y-auto overscroll-contain px-3 py-3" data-lenis-prevent aria-label="Navigasi mobile">
        <ul class="space-y-0.5">
            <x-nav-link label="Beranda" href="{{ route('beranda') }}" :active="$routeName === 'beranda'" class="w-full justify-start" />
            <x-nav-link label="Tur 360°" href="{{ route('school-map') }}" :active="$routeName === 'school-map'" class="w-full justify-start" />
        </ul>
    </nav>
</div>
