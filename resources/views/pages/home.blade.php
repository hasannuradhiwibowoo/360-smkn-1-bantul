@extends('layouts.app')

@section('title', 'SMK Negeri 1 Bantul | Sekolah Menengah Kejuruan')
@section('meta_description', 'SMK Negeri 1 Bantul — Sekolah Menengah Kejuruan dengan 8 program keahlian, Teaching Factory, dan kemitraan industri. Temukan profil sekolah, berita, prestasi, dan informasi SPMB.')
@section('og_title', 'SMK Negeri 1 Bantul')
@section('og_type', 'website')

@section('content')

    <x-hero-video :video="$hero['video'] ?? null"
                  :fallback="asset($hero['fallback'] ?? 'images/hero-fallback.svg')"
                  :title="$hero['title'] ?? 'SELAMAT DATANG DI'"
                  :title-accent="$hero['title_accent'] ?? 'SMK NEGERI 1 BANTUL'"
                  :subtitle="$hero['subtitle'] ?? null" />

    {{-- ============================ SAMBUTAN KEPALA SEKOLAH ============================ --}}
    <section class="bg-white py-12 lg:py-16" aria-labelledby="sambutan-kepala-sekolah">
        <div class="container-page">
            <div class="grid gap-8 lg:grid-cols-12 lg:gap-10">
                {{-- Foto --}}
                <div class="reveal lg:col-span-4" data-reveal>
                    <div class="relative overflow-hidden rounded-xl bg-slate-100">
                        <img src="{{ asset($greeting['photo']) }}"
                             data-fallback="{{ asset('images/placeholder.svg') }}"
                             alt="{{ $greeting['name'] }}"
                             loading="lazy" decoding="async" width="600" height="700"
                             class="aspect-4/5 w-full object-cover">
                    </div>
                </div>

                {{-- Informasi + isi sambutan --}}
                <div class="reveal lg:col-span-8" data-reveal>
                    <p class="text-xs font-semibold tracking-[0.14em] text-brand-700 uppercase">
                        Sambutan Kepala Sekolah
                    </p>

                    <h2 id="sambutan-kepala-sekolah" class="mt-1.5 text-xl font-bold tracking-tight text-ink sm:text-2xl">
                        {{ $greeting['name'] }}
                    </h2>
                    <p class="mt-0.5 text-sm font-medium text-ink-subtle">
                        {{ $greeting['position'] }}
                    </p>

                    <div class="mt-4 h-px w-12 bg-accent-400" aria-hidden="true"></div>

                    <div class="prose-school mt-4 space-y-3.5">
                        @foreach($greeting['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ======================================= SPONSOR ======================================= --}}
    <section class="border-t border-slate-200 bg-slate-50 py-10 lg:py-12" aria-labelledby="sponsor">
        <div class="container-page">
            <x-section-title eyebrow="Mitra" title="Sponsor" id="sponsor"
                           subtitle="Terima kasih atas dukungan untuk kegiatan dan program sekolah." />

            @php
                $sponsors = [
                    ['name' => 'JHIC 2.0', 'file' => '1. LOGO JHIC 2.0 (1).png'],
                    ['name' => 'Jagoan Hosting', 'file' => '2. Logo Jagoan Hosting (1).png'],
                    ['name' => 'KOMDIGI', 'file' => '3. KOMDIGI.png'],
                    ['name' => 'Garuda Spark', 'file' => '4. Garuda Spark Full Color.png'],
                    ['name' => 'Ngalup', 'file' => '5. LOGO NGALUP (1).png'],
                ];
            @endphp

            <ul class="mt-6 flex flex-wrap items-center justify-center gap-x-8 gap-y-8 sm:gap-x-20 sm:gap-y-10 lg:gap-x-24">
                @foreach($sponsors as $sponsor)
                    <li class="flex h-20 w-32 items-center justify-center sm:w-36 lg:w-40">
                        <img src="{{ asset('logo-WAJIB/'.rawurlencode($sponsor['file'])) }}"
                             alt="Logo {{ $sponsor['name'] }}"
                             loading="lazy"
                             decoding="async"
                             class="max-h-16 max-w-full object-contain">
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ================================ BERITA TERBARU ================================ --}}
    <section class="border-t border-slate-200 bg-white py-12 lg:py-16" aria-labelledby="berita-terbaru">
        <div class="container-page">
            <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                <x-section-title eyebrow="Informasi" title="Berita Terbaru" id="berita-terbaru"
                               subtitle="Kabar terbaru kegiatan, program, dan informasi sekolah." />
                <x-button href="{{ route('informasi.index') }}" variant="outline" size="sm" iconRight="arrow-right" class="shrink-0">
                    Lihat semua berita
                </x-button>
            </div>

            @if($featuredNews)
                <div class="mt-7 grid gap-6 lg:grid-cols-12 lg:gap-7">
                    <div class="reveal lg:col-span-7" data-reveal>
                        <x-news-card :news="$featuredNews" variant="feature" :featured="true" />
                    </div>

                    @if($sideNews->isNotEmpty())
                        <div class="lg:col-span-5">
                            <div class="flex h-full flex-col divide-y divide-slate-200 border-y border-slate-200 lg:border-t-0">
                                @foreach($sideNews as $item)
                                    <div class="reveal flex flex-1 items-center py-4 first:pt-0 last:pb-0 lg:py-5" data-reveal>
                                        <x-news-card :news="$item" variant="side" class="w-full" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <x-empty-state class="mt-7" icon="document-text"
                              message="Belum ada berita."
                              hint="Berita akan tampil di sini setelah ditambahkan melalui admin." />
            @endif
        </div>
    </section>

    {{-- ================================ PRESTASI TERBARU ================================ --}}
    <section class="border-t border-slate-200 bg-white py-12 lg:py-16" aria-labelledby="prestasi-terbaru">
        <div class="container-page">
            <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                <x-section-title eyebrow="Informasi" title="Prestasi Terbaru" id="prestasi-terbaru"
                               subtitle="Jejak prestasi siswa dan guru di berbagai kompetisi." />
                <x-button href="{{ route('informasi.prestasi') }}" variant="outline" size="sm" iconRight="arrow-right" class="shrink-0">
                    Lihat semua prestasi
                </x-button>
            </div>

            @if($achievements->isNotEmpty())
                <div class="mt-7 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($achievements as $achievement)
                        <div class="reveal" data-reveal>
                            <x-achievement-card :achievement="$achievement" class="h-full" />
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state class="mt-7" icon="trophy"
                              message="Belum ada prestasi."
                              hint="Prestasi akan tampil di sini setelah ditambahkan melalui admin." />
            @endif
        </div>
    </section>

    {{-- ==================================== KERJA SAMA ==================================== --}}
    <section class="border-t border-slate-200 bg-white py-12 lg:py-16" aria-labelledby="kerja-sama">
        <div class="container-page">
            <x-section-title eyebrow="Mitra" title="Kerja Sama" id="kerja-sama"
                           subtitle="Kemitraan sekolah dengan industri dan institusi untuk pengalaman belajar peserta didik." />

            @if(count($partners) > 0)
                <ul class="mt-7 grid grid-cols-4 gap-x-5 gap-y-7 sm:gap-x-7 lg:grid-cols-6">
                    @foreach($partners as $partner)
                        <li class="reveal flex h-14 items-center justify-center sm:h-16" data-reveal data-reveal-once>
                            <img src="{{ $partner['url'] }}" alt="{{ $partner['name'] }}"
                                 loading="lazy" decoding="async"
                                 data-fallback="{{ asset('images/placeholder.svg') }}"
                                 class="max-h-12 w-full object-contain transition-transform duration-300 ease-out-expo hover:-translate-y-0.5 sm:max-h-14">
                        </li>
                    @endforeach
                </ul>
            @else
                <x-empty-state class="mt-7" icon="globe"
                              message="Belum ada data mitra kerja sama."
                              hint="Tambahkan logo mitra pada folder public/gambar/kerjasama." />
            @endif

            {{-- Media Sosial --}}
            @if($socials)
                @php
                    /* Urutan tampilan beranda: TikTok, Instagram, Twitter/X, YouTube. */
                    $homeOrder = ['tiktok', 'instagram', 'twitter', 'youtube'];
                    $homeSocials = collect($socials)
                        ->sortBy(fn (array $social): int => array_search($social['icon'], $homeOrder, true))
                        ->values();
                @endphp

                <div class="mt-10 border-t border-slate-200 pt-7">
                    <p class="text-xs font-semibold tracking-[0.14em] text-ink-subtle uppercase">
                        Media Sosial Resmi
                    </p>
                    <div class="mt-5 flex flex-wrap items-start gap-5 sm:gap-7">
                        @foreach($homeSocials as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                               aria-label="{{ $social['name'] }} — {{ $social['handle'] }}"
                               title="{{ $social['name'] }} — {{ $social['handle'] }}"
                               class="group flex w-20 flex-col items-center gap-2">
                                @if($social['logo'] ?? null)
                                    <span class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white transition-colors duration-200 group-hover:border-brand-300">
                                        <img src="{{ asset($social['logo']) }}" alt="{{ $social['name'] }}"
                                             loading="lazy" decoding="async" width="64" height="64"
                                             style="transform: scale({{ $social['zoom'] ?? 1 }});"
                                             class="h-full w-full object-contain">
                                    </span>
                                @else
                                    <span class="flex h-16 w-16 items-center justify-center rounded-xl bg-[#25D366] text-white">
                                        <x-icon :name="$social['icon']" class="h-8 w-8" />
                                    </span>
                                @endif
                                <span class="text-center text-xs font-medium text-ink-muted transition-colors group-hover:text-ink">
                                    {{ $social['name'] }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

@endsection
