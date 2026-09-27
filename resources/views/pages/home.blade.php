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
    <section class="bg-white py-16 lg:py-24" aria-labelledby="sambutan-kepala-sekolah">
        <div class="container-page">
            <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
                <div class="reveal" data-reveal>
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <div class="absolute -inset-3 rounded-[2rem] bg-gradient-to-br from-brand-100 to-accent-100" aria-hidden="true"></div>
                        <div class="relative overflow-hidden rounded-[1.75rem] bg-slate-100 shadow-card">
                            <img src="{{ asset($greeting['photo']) }}"
                                 data-fallback="{{ asset('images/placeholder.svg') }}"
                                 alt="{{ $greeting['name'] }}"
                                 loading="lazy" decoding="async" width="600" height="700"
                                 class="aspect-4/5 w-full object-cover">
                        </div>
                    </div>
                </div>

                <div class="reveal" data-reveal>
                    <span class="badge bg-brand-50 text-brand-700">
                        <x-icon name="user" class="h-3.5 w-3.5" />
                        Sambutan Kepala Sekolah
                    </span>

                    <h2 id="sambutan-kepala-sekolah" class="mt-3 text-balance text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                        {{ $greeting['name'] }}
                    </h2>
                    <p class="mt-1 text-sm font-medium text-ink-subtle">
                        {{ $greeting['position'] }}
                    </p>

                    <div class="prose-school mt-5 space-y-4">
                        @foreach($greeting['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================ BERITA TERBARU ================================ --}}
    <section class="bg-surface-muted py-16 lg:py-24" aria-labelledby="berita-terbaru">
        <div class="container-page">
            <div class="flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-end">
                <x-section-title eyebrow="Informasi" title="BERITA TERBARU" id="berita-terbaru"
                               subtitle="Kabar terbaru kegiatan, program, dan informasi sekolah." />
                <x-button href="{{ route('informasi.index') }}" variant="outline" size="md" icon="arrow-right" class="shrink-0">
                    SHOW MORE
                </x-button>
            </div>

            @if($featuredNews->isNotEmpty())
                <div class="mt-10 grid gap-5 lg:grid-cols-3 lg:gap-6">
                    <div class="reveal lg:col-span-2" data-reveal>
                        <x-news-card :news="$featuredNews->first()" variant="feature" />
                    </div>

                    <div class="space-y-3.5">
                        @foreach($sideNews as $item)
                            <div class="reveal" data-reveal>
                                <x-news-card :news="$item" />
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <x-empty-state class="mt-10" icon="document-text"
                              message="Belum ada berita yang dipublikasikan."
                              hint="Berita akan tampil di sini setelah ditambahkan melalui admin." />
            @endif
        </div>
    </section>

    {{-- ==================================== KERJA SAMA ==================================== --}}
    <section class="bg-surface-muted py-16 lg:py-24" aria-labelledby="kerja-sama">
        <div class="container-page">
            <x-section-title eyebrow="Mitra" title="KERJA SAMA" id="kerja-sama" align="center"
                           subtitle="Kemitraan sekolah dengan industri dan institusi untuk pengalaman belajar peserta didik." />

            @if(count($partners) > 0)
                <div class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-6 lg:gap-4">
                    @foreach($partners as $partner)
                        <div class="reveal" data-reveal>
                            <div class="flex h-24 flex-col items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white p-3 text-center transition-all duration-300 ease-out-expo hover:-translate-y-1 hover:border-brand-200 hover:shadow-card">
                                <img src="{{ $partner['url'] }}" alt="{{ $partner['name'] }}"
                                     loading="lazy" decoding="async"
                                     data-fallback="{{ asset('images/placeholder.svg') }}"
                                     class="h-14 w-full object-contain">
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state class="mt-10" icon="globe"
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

                <div class="mt-12 border-t border-slate-200 pt-8">
                    <p class="text-center text-xs font-semibold tracking-widest text-ink-subtle uppercase">
                        Media Sosial Resmi
                    </p>
                    <div class="mt-6 flex flex-wrap items-start justify-center gap-6 sm:gap-8">
                        @foreach($homeSocials as $social)
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                               aria-label="{{ $social['name'] }} — {{ $social['handle'] }}"
                               title="{{ $social['name'] }} — {{ $social['handle'] }}"
                               class="group flex w-28 flex-col items-center gap-3">
                                @if($social['logo'] ?? null)
                                    <span class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-3xl bg-white shadow-card ring-1 ring-slate-200/70 transition-transform duration-200 ease-out-expo group-hover:-translate-y-1 group-hover:shadow-card-hover">
                                        <img src="{{ asset($social['logo']) }}" alt="{{ $social['name'] }}"
                                             loading="lazy" decoding="async" width="96" height="96"
                                             style="transform: scale({{ $social['zoom'] ?? 1 }});"
                                             class="h-full w-full object-contain">
                                    </span>
                                @else
                                    <span class="flex h-24 w-24 items-center justify-center rounded-3xl bg-[#25D366] text-white shadow-card transition-transform duration-200 ease-out-expo group-hover:-translate-y-1 group-hover:shadow-card-hover">
                                        <x-icon :name="$social['icon']" class="h-11 w-11" />
                                    </span>
                                @endif
                                <span class="text-center text-sm font-semibold text-ink-muted transition-colors group-hover:text-ink">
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
