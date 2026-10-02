@props(['transparent' => true, 'hasHero' => false, 'alwaysTransparent' => false])

@php
    $routeName = request()->route()?->getName() ?? '';
    $isProfile = str_starts_with($routeName, 'profil.');
    $isInfo = str_starts_with($routeName, 'informasi.');
    $isProgram = str_starts_with($routeName, 'program-keahlian');
    $isLainnya = str_starts_with($routeName, 'lainnya.');

    /* Halaman detail ikut menandai menu Berita/Prestasi tetap aktif. */
    $isBerita = in_array($routeName, ['informasi.index', 'informasi.show'], true);
    $isPrestasi = in_array($routeName, ['informasi.prestasi', 'informasi.prestasi.show'], true);
    $isLulusan = str_starts_with($routeName, 'informasi.lulusan-terbaik');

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
                    <x-nav-link label="Join Us" href="{{ route('join-us') }}" :active="$routeName === 'join-us'" />
                    <x-nav-link label="School Map" href="{{ route('school-map') }}" :active="$routeName === 'school-map'" />
                    <x-nav-link label="BLUD" href="{{ route('blud') }}" :active="$routeName === 'blud'" />

                    <x-dropdown label="Profil Sekolah" :active="$isProfile">
                        <x-dropdown-item label="Sejarah" href="{{ route('profil.sejarah') }}" icon="book"
                                        :active="$routeName === 'profil.sejarah'" />
                        <x-dropdown-item label="Visi dan Misi" href="{{ route('profil.visi-misi') }}" icon="academic-cap"
                                        :active="$routeName === 'profil.visi-misi'" />
                        <x-dropdown-item label="Struktur Organisasi" href="{{ route('profil.struktur-organisasi') }}" icon="users"
                                        :active="$routeName === 'profil.struktur-organisasi'" />
                        <x-dropdown-item label="Sarana Prasarana" href="{{ route('profil.sarana-prasarana') }}" icon="building"
                                        :active="$routeName === 'profil.sarana-prasarana'" />
                        <x-dropdown-item label="Teaching Factory" href="{{ route('profil.teaching-factory') }}" icon="sparkles"
                                        :active="$routeName === 'profil.teaching-factory'" />
                        <x-dropdown-item label="Kerjasama" href="{{ route('profil.kerja-sama') }}" icon="building"
                                        :active="in_array($routeName, ['profil.kerja-sama', 'profil.kerja-sama.show'], true)" />
                    </x-dropdown>

                    <x-dropdown label="Informasi" :active="$isInfo">
                        <x-dropdown-item label="Berita" href="{{ route('informasi.index') }}" icon="document-text"
                                        :active="$isBerita" />
                        <x-dropdown-item label="Prestasi" href="{{ route('informasi.prestasi') }}" icon="trophy"
                                        :active="$isPrestasi" />
                        <x-dropdown-item label="Lulusan Terbaik" href="{{ route('informasi.lulusan-terbaik') }}" icon="award"
                                        :active="$isLulusan" />
                        <x-dropdown-item label="Download" href="{{ route('informasi.download') }}" icon="download"
                                        :active="$routeName === 'informasi.download'" />
                        <x-dropdown-item label="Berkas SPMB" href="{{ route('informasi.spmb') }}" icon="upload"
                                        :active="$routeName === 'informasi.spmb'" />
                    </x-dropdown>

                    <x-dropdown label="Program Keahlian" :active="$isProgram" align="right">
                        @foreach($navPrograms as $program)
                            <x-dropdown-item :label="$program['name']" :href="route('program-keahlian.show', $program['slug'])" icon="book" />
                        @endforeach
                    </x-dropdown>

                    <x-dropdown label="Lainnya" :active="$isLainnya" align="right">
                        <x-dropdown-item label="Ekstrakurikuler" href="{{ route('lainnya.ekstrakurikuler') }}" icon="sparkles"
                                        :active="$routeName === 'lainnya.ekstrakurikuler'" />
                        <x-dropdown-item label="Organisasi Siswa" href="{{ route('lainnya.organisasi') }}" icon="users"
                                        :active="$routeName === 'lainnya.organisasi'" />
                        <x-dropdown-item label="PKL Terpercaya" href="{{ route('lainnya.pkl-terpercaya') }}" icon="briefcase"
                                        :active="$routeName === 'lainnya.pkl-terpercaya'" />
                    </x-dropdown>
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

    <nav class="scrollbar-thin flex-1 overflow-y-auto overscroll-contain px-3 py-3" aria-label="Navigasi mobile">
        <ul class="space-y-0.5">
            <x-nav-link label="Beranda" href="{{ route('beranda') }}" :active="$routeName === 'beranda'" class="w-full justify-start" />
            <x-nav-link label="Join Us" href="{{ route('join-us') }}" :active="$routeName === 'join-us'" class="w-full justify-start" />
            <x-nav-link label="School Map" href="{{ route('school-map') }}" :active="$routeName === 'school-map'" class="w-full justify-start" />
            <x-nav-link label="BLUD" href="{{ route('blud') }}" :active="$routeName === 'blud'" class="w-full justify-start" />

            <li class="pt-1">
                <button type="button" data-accordion-trigger aria-expanded="false"
                        class="flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-sm font-medium text-ink-muted transition hover:text-brand-800">
                    <span>Profil Sekolah</span>
                    <x-icon data-accordion-icon name="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" />
                </button>
                <ul class="mt-0.5 hidden space-y-0.5 pl-2">
                    <x-dropdown-item label="Sejarah" href="{{ route('profil.sejarah') }}" icon="book" />
                    <x-dropdown-item label="Visi dan Misi" href="{{ route('profil.visi-misi') }}" icon="academic-cap" />
                    <x-dropdown-item label="Struktur Organisasi" href="{{ route('profil.struktur-organisasi') }}" icon="users" />
                    <x-dropdown-item label="Sarana Prasarana" href="{{ route('profil.sarana-prasarana') }}" icon="building" />
                    <x-dropdown-item label="Teaching Factory" href="{{ route('profil.teaching-factory') }}" icon="sparkles" />
                    <x-dropdown-item label="Kerjasama" href="{{ route('profil.kerja-sama') }}" icon="building" />
                </ul>
            </li>

            <li class="pt-1">
                <button type="button" data-accordion-trigger aria-expanded="false"
                        class="flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-sm font-medium text-ink-muted transition hover:text-brand-800">
                    <span>Informasi</span>
                    <x-icon data-accordion-icon name="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" />
                </button>
                <ul class="mt-0.5 hidden space-y-0.5 pl-2">
                    <x-dropdown-item label="Berita" href="{{ route('informasi.index') }}" icon="document-text" />
                    <x-dropdown-item label="Prestasi" href="{{ route('informasi.prestasi') }}" icon="trophy" />
                    <x-dropdown-item label="Lulusan Terbaik" href="{{ route('informasi.lulusan-terbaik') }}" icon="award" />
                    <x-dropdown-item label="Download" href="{{ route('informasi.download') }}" icon="download" />
                    <x-dropdown-item label="Berkas SPMB" href="{{ route('informasi.spmb') }}" icon="upload" />
                </ul>
            </li>

            <li class="pt-1">
                <button type="button" data-accordion-trigger aria-expanded="false"
                        class="flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-sm font-medium text-ink-muted transition hover:text-brand-800">
                    <span>Program Keahlian</span>
                    <x-icon data-accordion-icon name="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" />
                </button>
                <ul class="mt-0.5 hidden space-y-0.5 pl-2">
                    @foreach($navPrograms as $program)
                        <x-dropdown-item :label="$program['name']" :href="route('program-keahlian.show', $program['slug'])" icon="book" />
                    @endforeach
                </ul>
            </li>

            <li class="pt-1">
                <button type="button" data-accordion-trigger aria-expanded="false"
                        class="flex w-full items-center justify-between rounded-md px-3 py-2 text-left text-sm font-medium text-ink-muted transition hover:text-brand-800">
                    <span>Lainnya</span>
                    <x-icon data-accordion-icon name="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" />
                </button>
                <ul class="mt-0.5 hidden space-y-0.5 pl-2">
                    <x-dropdown-item label="Ekstrakurikuler" href="{{ route('lainnya.ekstrakurikuler') }}" icon="sparkles" />
                    <x-dropdown-item label="Organisasi Siswa" href="{{ route('lainnya.organisasi') }}" icon="users" />
                    <x-dropdown-item label="PKL Terpercaya" href="{{ route('lainnya.pkl-terpercaya') }}" icon="briefcase" />
                </ul>
            </li>
        </ul>
    </nav>
</div>
