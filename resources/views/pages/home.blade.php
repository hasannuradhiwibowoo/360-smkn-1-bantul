@extends('layouts.app')

@section('title', 'Tur 360° SMK Negeri 1 Bantul | Jelajahi Sekolah Secara Virtual')
@section('meta_description', 'Tur virtual 360 derajat SMK Negeri 1 Bantul. Jelajahi 60 ruangan dan 2 lantai — dari gerbang utama sampai taman sekolah — langsung dari browser, tanpa aplikasi.')
@section('og_title', 'Tur 360° SMK Negeri 1 Bantul')
@section('og_type', 'website')

@section('dark-hero', true)

@push('head')
    <style>
        /* ==================================================================
           BERANDA TUR 360 — arah "majalah cetak":
           masthead gambar, judul raksasa, garis kolom, blok warna solid.
           ================================================================== */

        .tour-hero-title {
            font-size: clamp(2.5rem, 6.6vw, 5.5rem);
            line-height: 0.95;
            letter-spacing: -0.035em;
            font-weight: 700;
            color: #fff;
            text-wrap: balance;
        }

        .tour-hero-lead {
            margin-top: 1.1rem;
            max-width: 36ch;
            font-size: clamp(1.05rem, 1.5vw, 1.3rem);
            line-height: 1.4;
            color: rgb(255 255 255 / 0.88);
            text-wrap: pretty;
        }

        /* Paragraf pembuka: ukuran lead, bukan judul. */
        .tour-lead {
            font-size: clamp(1.25rem, 2.1vw, 1.9rem);
            line-height: 1.3;
            font-weight: 400;
            letter-spacing: -0.01em;
            color: var(--color-ink);
            text-wrap: pretty;
        }

        /* Langkah menaiki tangga (how it works). */
        .tour-steps { display: grid; gap: 2.5rem; }
        .tour-step { max-width: 40ch; }
        .tour-step-line {
            font-size: clamp(1.6rem, 4.2vw, 3.5rem);
            line-height: 1.05;
            letter-spacing: -0.03em;
            font-weight: 600;
            color: var(--color-ink);
            text-wrap: pretty;
        }
        .tour-step-desc {
            margin-top: 0.6rem;
            max-width: 34ch;
            font-size: 1rem;
            line-height: 1.5;
            color: var(--color-ink-muted);
        }
        @media (min-width: 64rem) {
            .tour-step:nth-child(2) { margin-left: 12%; }
            .tour-step:nth-child(3) { margin-left: 24%; }
            .tour-step:nth-child(4) { margin-left: 36%; }
        }

        /* Angka besar yang menguasai satu layar. */
        .tour-figure {
            font-size: clamp(6rem, 23vw, 17rem);
            line-height: 0.8;
            letter-spacing: -0.04em;
            font-weight: 700;
            color: #fff;
        }
        .tour-figure-unit {
            font-size: 0.28em;
            font-weight: 600;
            vertical-align: super;
            margin-left: 0.08em;
        }

        /* FAQ sebagai teks bacaan (pertanyaan = run-in bold). */
        .tour-faq-cols { column-gap: 3.5rem; }
        @media (min-width: 64rem) { .tour-faq-cols { columns: 2; } }
        .tour-faq-item {
            break-inside: avoid;
            margin-bottom: 1.25rem;
            font-size: 1rem;
            line-height: 1.6;
            color: var(--color-ink-muted);
        }
        .tour-faq-item strong { font-weight: 600; color: var(--color-ink); }
    </style>
@endpush

@section('content')

    @php
        $heroVideo = $hero['video'] ?? null;
        $heroVideoUrl = $heroVideo ? (str_starts_with($heroVideo, 'http') ? $heroVideo : asset($heroVideo)) : null;
        $heroFallback = asset($hero['fallback'] ?? 'images/hero-fallback.svg');

        /* Ubin galeri: pratinjau panorama asli sekolah, jadi tidak ada foto stok. */
        $gallery = [
            ['file' => 'gerbang.jpg',        'name' => 'Gerbang Utama'],
            ['file' => 'lobby.jpg',          'name' => 'Lobby Utama'],
            ['file' => 'perpus1.jpg',        'name' => 'Perpustakaan'],
            ['file' => 'labipa.jpg',         'name' => 'Lab IPA'],
            ['file' => 'ruangjahit.jpg',     'name' => 'Ruang Jahit'],
            ['file' => 'tefatkj.jpg',        'name' => 'TEFA TKJ'],
            ['file' => 'aulabawah.jpg',      'name' => 'Aula Bawah'],
            ['file' => 'kopsis.jpg',         'name' => 'KOPSIS'],
            ['file' => 'bankbantul.jpg',     'name' => 'Bank Bantul'],
            ['file' => 'depankopsis.jpg',    'name' => 'Depan KOPSIS'],
            ['file' => 'tamanselatan.jpg',   'name' => 'Taman Selatan'],
            ['file' => 'lorongtimurtaman.jpg', 'name' => 'Lorong Timur Taman'],
        ];
    @endphp

    {{-- ================================ HERO ================================ --}}
    <section class="hero-full relative isolate flex items-end overflow-hidden bg-surface-inverted">
        <img src="{{ $heroFallback }}" alt="" aria-hidden="true" fetchpriority="high" decoding="async"
             class="absolute inset-0 -z-20 h-full w-full object-cover">

        @if($heroVideoUrl)
            <video data-hero-video
                   data-src="{{ $heroVideoUrl }}"
                   data-poster="{{ $heroFallback }}"
                   class="absolute inset-0 -z-10 h-full w-full object-cover opacity-0 transition-opacity duration-1000 [.can-play_&]:opacity-100"
                   autoplay muted loop playsinline preload="none" disablepictureinpicture
                   aria-hidden="true" tabindex="-1">
            </video>
        @endif

        <div class="absolute inset-0 -z-10 bg-slate-950/55"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-slate-950/75 via-slate-950/15 to-slate-950/85"></div>

        <div class="container-page relative z-10 pt-28 pb-14 lg:pb-24">
            <div class="lg:grid lg:grid-cols-12 lg:gap-8">
                <div class="lg:col-span-7 lg:col-start-6">
                    <h1 class="tour-hero-title">SMK Negeri 1 Bantul</h1>

                    <p class="tour-hero-lead">
                        Tur virtual 360°. Jelajahi 60 ruangan, 2 lantai — dari gerbang utama sampai taman sekolah.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <x-button :href="route('school-map')" size="lg" iconRight="arrow-right">Mulai Tur</x-button>
                        <x-button :href="route('school-map', ['rute' => 1])" variant="outline-light" size="lg">Cari Ruangan</x-button>
                    </div>

                    <p class="mt-5 text-sm text-white/70">
                        Tanpa aplikasi. Bisa dibuka dari HP maupun laptop.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================ INTRO ================================ --}}
    <section class="bg-white py-16 lg:py-24" aria-labelledby="tentang-tur">
        <div class="container-page">
            <h2 id="tentang-tur" class="sr-only">Tentang tur 360</h2>

            <p class="tour-lead reveal max-w-4xl" data-reveal>
                Ini tur virtual SMK Negeri 1 Bantul. Kamu berjalan sendiri di dalam sekolah lewat foto
                360 derajat — lengkap dengan denah, pencarian ruangan, dan petunjuk arah.
            </p>

            <div class="mt-14 grid gap-x-7 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
                <p class="reveal text-[0.9375rem] leading-relaxed text-ink-muted" data-reveal>
                    <strong class="font-semibold text-ink">Siapa.</strong> Untuk calon siswa dan keluarga yang
                    ingin tahu isi sekolah sebelum datang, dan untuk siapa pun yang penasaran dengan SKANSABA.
                </p>
                <p class="reveal text-[0.9375rem] leading-relaxed text-ink-muted" data-reveal>
                    <strong class="font-semibold text-ink">Apa.</strong> 60 ruangan dan area di lantai 1 dan 2:
                    lab, ruang praktik, perpustakaan, aula, kantin sampai taman sekolah.
                </p>
                <p class="reveal text-[0.9375rem] leading-relaxed text-ink-muted" data-reveal>
                    <strong class="font-semibold text-ink">Di mana.</strong> Jl. Parangtritis KM 11, Sabdodadi,
                    Bantul, Daerah Istimewa Yogyakarta.
                </p>
                <p class="reveal text-[0.9375rem] leading-relaxed text-ink-muted" data-reveal>
                    <strong class="font-semibold text-ink">Cara pakai.</strong> Geser untuk melihat sekeliling,
                    cubit untuk zoom, ketuk panah untuk berpindah ruangan. Tidak perlu memasang apa pun.
                </p>
            </div>
        </div>
    </section>

    {{-- ============================ CARA MENJELAJAH ============================ --}}
    <section class="border-t border-slate-200 bg-surface-muted py-16 lg:py-24" aria-labelledby="cara-jelajah">
        <div class="container-page">
            <h2 id="cara-jelajah" class="reveal text-sm font-semibold tracking-wide text-brand-700" data-reveal>
                Cara menjelajah
            </h2>

            <div class="tour-steps mt-10">
                <div class="tour-step reveal" data-reveal>
                    <p class="tour-step-line">Mulai dari gerbang.</p>
                    <p class="tour-step-desc">
                        Tur selalu dibuka di Gerbang Utama, seperti masuk sekolah beneran.
                    </p>
                </div>
                <div class="tour-step reveal" data-reveal>
                    <p class="tour-step-line">Geser untuk melihat sekeliling.</p>
                    <p class="tour-step-desc">
                        Tahan dan geser di HP, atau tahan klik di laptop. Cubit atau scroll untuk mendekat.
                    </p>
                </div>
                <div class="tour-step reveal" data-reveal>
                    <p class="tour-step-line">Ketuk panah untuk berpindah.</p>
                    <p class="tour-step-desc">
                        Panah di lantai menuntun ke ruangan berikutnya. Denah kecil di kanan bawah
                        menunjukkan posisimu.
                    </p>
                </div>
                <div class="tour-step reveal" data-reveal>
                    <p class="tour-step-line">Cari ruangan kalau mau langsung.</p>
                    <p class="tour-step-desc">
                        Ketik nama ruangan, pilih tujuan, lalu ikuti rute biru di denah sampai tiba.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ================================ GALERI ================================ --}}
    <section class="bg-white py-16 lg:py-24" aria-labelledby="galeri-ruang">
        <div class="container-page">
            <h2 id="galeri-ruang" class="reveal text-2xl font-bold tracking-tight text-ink sm:text-3xl" data-reveal>
                Sebagian ruang yang bisa kamu jelajahi
            </h2>
        </div>

        <div class="container-page mt-10">
            <div class="grid grid-cols-2 gap-1 sm:grid-cols-3 lg:grid-cols-4">
                @foreach($gallery as $tile)
                    <figure class="reveal" data-reveal>
                        <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                            <img src="{{ asset('panoramas/preview/'.$tile['file']) }}"
                                 alt="{{ $tile['name'] }}"
                                 loading="lazy" decoding="async"
                                 class="h-full w-full object-cover">
                        </div>
                        <figcaption class="mt-2 text-[0.8125rem] font-medium text-ink-muted">
                            {{ $tile['name'] }}
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================================= STATISTIK ================================= --}}
    <section class="bg-surface-inverted py-20 lg:py-28" aria-labelledby="angka-tur">
        <div class="container-page">
            <h2 id="angka-tur" class="text-lg font-semibold text-white/90 sm:text-xl">
                Yang bisa dijelajahi
            </h2>

            <div class="mt-16 lg:mt-28">
                <p class="tour-figure reveal" data-reveal>
                    60<span class="tour-figure-unit">ruang</span>
                </p>
                <p class="mt-6 max-w-md text-base leading-relaxed text-slate-300">
                    Ruangan dan area sekolah, dari lantai 1 sampai lantai 2. Semua bisa diputar 360°
                    dan ditelusuri lewat denah interaktif.
                </p>
            </div>
        </div>
    </section>

    {{-- ================================== FAQ ================================== --}}
    <section class="bg-white py-16 lg:py-24" aria-labelledby="faq-tur">
        <div class="container-page">
            <div class="lg:grid lg:grid-cols-12 lg:gap-8">
                <h2 id="faq-tur" class="reveal text-2xl font-bold tracking-tight text-ink lg:col-span-3" data-reveal>
                    Pertanyaan umum
                </h2>

                <div class="tour-faq-cols mt-8 lg:col-span-9 lg:mt-0">
                    <p class="tour-faq-item">
                        <strong>Butuh internet?</strong> Ya. Tur memuat foto panorama, jadi koneksi
                        diperlukan. Kalau sinyal lemah, tunggu sebentar sampai ruangan termuat.
                    </p>
                    <p class="tour-faq-item">
                        <strong>Harus pasang aplikasi?</strong> Tidak. Tur berjalan di browser HP maupun
                        laptop. Cukup buka tautannya.
                    </p>
                    <p class="tour-faq-item">
                        <strong>Berbayar?</strong> Tidak. Tur virtual ini gratis untuk siapa saja.
                    </p>
                    <p class="tour-faq-item">
                        <strong>Bisa dari rumah?</strong> Bisa. Kamu tetap bisa melihat isi sekolah dari
                        mana saja, lalu datang langsung saat open house.
                    </p>
                    <p class="tour-faq-item">
                        <strong>Bagaimana kalau tersesat di dalam tur?</strong> Buka denah, cari nama
                        ruangan, lalu pilih rute. Panah di lantai juga selalu menuntun.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- =================================== CTA =================================== --}}
    <section class="bg-brand-700 py-16 text-white lg:py-20" aria-labelledby="mulai-sekarang">
        <div class="container-page">
            <div class="max-w-2xl">
                <h2 id="mulai-sekarang" class="reveal text-2xl font-bold tracking-tight sm:text-3xl" data-reveal>
                    Siap jalan-jalan di dalam sekolah?
                </h2>
                <p class="mt-4 text-base leading-relaxed text-white/85">
                    Mulai dari gerbang, atau langsung lompat ke ruangan yang paling ingin kamu lihat.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <x-button :href="route('school-map')" variant="accent" size="lg" iconRight="arrow-right">
                        Mulai Tur
                    </x-button>
                    <a href="https://wa.me/6285122603820" target="_blank" rel="noopener noreferrer"
                       class="text-sm font-semibold text-white/90 underline underline-offset-4 hover:text-white">
                        Tanya panitia open house
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
