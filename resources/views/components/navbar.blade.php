@props(['hasHero' => false, 'alwaysTransparent' => false])

@php
    $solid = ! $alwaysTransparent && ! $hasHero;

    /* Halaman beranda: nama sekolah disembunyikan selama navbar masih di atas
       video hero (belum di-scroll); muncul lagi begitu di-scroll. Halaman tur
       imersif tidak ikut, namanya selalu tampil. */
    $hideBrandUntilScroll = $hasHero && ! $alwaysTransparent;
@endphp

<header data-navbar class="site-navbar w-full {{ $solid ? 'is-solid' : '' }} {{ $alwaysTransparent ? 'is-always-transparent' : '' }} {{ $hideBrandUntilScroll ? 'has-hero' : '' }}">
    <div class="container-page">
        <div class="flex h-16 items-center lg:h-18">
            <a href="{{ route('beranda') }}" class="group flex min-w-0 items-center gap-2.5 rounded-lg py-1"
               aria-label="{{ $school['identity']['name'] ?? 'SMK Negeri 1 Bantul' }} — Beranda">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center transition-transform duration-300 ease-spring group-hover:scale-105 lg:h-10 lg:w-10">
                    <img src="{{ asset($school['identity']['logo'] ?? 'gambar/logo.png') }}"
                         alt="Logo {{ $school['identity']['name'] ?? 'SMK Negeri 1 Bantul' }}"
                         width="40" height="40" class="h-full w-full object-contain">
                </span>
                <span class="nav-brand-name block min-w-0 truncate text-base font-bold leading-tight tracking-tight xl:text-lg">
                    {{ $school['identity']['name'] ?? 'SMK Negeri 1 Bantul' }}
                </span>
            </a>
        </div>
    </div>
</header>
