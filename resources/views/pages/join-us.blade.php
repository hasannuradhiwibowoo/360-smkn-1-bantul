@extends('layouts.app')

@section('title', (($content['hero_title'] ?? null) ?? 'Join Us').' | SMK Negeri 1 Bantul')
@section('meta_description', ($content['hero_subtitle'] ?? null) ?? 'Informasi penerimaan peserta didik baru SMK Negeri 1 Bantul.')

@section('content')

    {{-- 1. HERO ------------------------------------------------------------ --}}
    <section class="join-hero">
        <div class="container-page">
            <span class="join-hero-badge">
                <x-icon name="sparkles" class="h-4 w-4" />
                {{ ($content['hero_badge'] ?? null) }}
            </span>

            <h1 class="join-hero-title">{{ ($content['hero_title'] ?? null) }}</h1>

            <p class="join-hero-subtitle">{{ ($content['hero_subtitle'] ?? null) }}</p>

            <div class="join-hero-actions">
                <x-button href="{{ ($content['hero_cta_primary_url'] ?? null) }}" variant="accent" size="lg" icon="arrow-right">
                    {{ ($content['hero_cta_primary_label'] ?? null) }}
                </x-button>
                <x-button href="{{ ($content['hero_cta_secondary_url'] ?? null) }}" variant="outline-light" size="lg" icon="download">
                    {{ ($content['hero_cta_secondary_label'] ?? null) }}
                </x-button>
                <x-button href="{{ ($content['hero_cta_tertiary_url'] ?? null) }}" variant="ghost-light" size="lg" icon="phone">
                    {{ ($content['hero_cta_tertiary_label'] ?? null) }}
                </x-button>
            </div>

            <dl class="join-hero-stats">
                @foreach($stats as $stat)
                    <div class="join-stat-card">
                        <div class="flex items-center gap-2">
                            <x-icon :name="$stat['icon']" class="h-5 w-5 text-accent-300" />
                            <dd class="join-stat-value">{{ $stat['value'] }}</dd>
                        </div>
                        <dt class="join-stat-label">{{ $stat['label'] }}</dt>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- 2. KEUNGGULAN ------------------------------------------------------ --}}
    <section class="join-section">
        <div class="container-page">
            <div class="join-section-head">
                <p class="join-section-eyebrow">Keunggulan</p>
                <h2 class="join-section-title">Alasan Bergabung dengan SKANSABA</h2>
                <p class="join-section-subtitle">
                    Enam keunggulan utama yang membuat lulusan SMK Negeri 1 Bantul siap kerja dan siap kuliah.
                </p>
            </div>

            <div class="benefit-grid">
                @foreach($benefits as $benefit)
                    <article class="benefit-card reveal" data-reveal>
                        <span class="benefit-icon">
                            <x-icon :name="$benefit['icon']" class="h-6 w-6" />
                        </span>
                        <h3 class="benefit-title">{{ $benefit['title'] }}</h3>
                        <p class="benefit-desc">{{ $benefit['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. PROGRAM KEAHLIAN ------------------------------------------------ --}}
    <section class="join-section join-section-alt">
        <div class="container-page">
            <div class="join-section-head">
                <p class="join-section-eyebrow">Program Keahlian</p>
                <h2 class="join-section-title">Delapan Jurusan, Satu Tujuan</h2>
                <p class="join-section-subtitle">
                    Setiap jurusan dilengkapi materi pembelajaran dan prospek karier yang jelas.
                </p>
            </div>

            <div class="jurusan-grid">
                @foreach($programs as $program)
                    <article class="jurusan-detail-card reveal" data-reveal>
                        <div class="jurusan-detail-head">
                            <span class="jurusan-code">{{ $program['short_name'] }}</span>
                            <div>
                                <h3 class="jurusan-name">{{ $program['name'] }}</h3>
                                @if(! empty($program['short_label']))
                                    <p class="jurusan-short">{{ $program['short_label'] }}</p>
                                @endif
                            </div>
                        </div>

                        <p class="jurusan-desc">{{ $program['description'] ?? '' }}</p>

                        @if(! empty($program['materials']))
                            <p class="jurusan-block-title">Materi Utama</p>
                            <ul class="jurusan-materials">
                                @foreach($program['materials'] as $material)
                                    <li class="jurusan-material">{{ $material }}</li>
                                @endforeach
                            </ul>
                        @endif

                        @if(! empty($program['career_prospects']))
                            <p class="jurusan-block-title">Prospek Karier</p>
                            <div class="jurusan-careers">
                                @foreach($program['career_prospects'] as $career)
                                    <span class="jurusan-career-tag">{{ $career }}</span>
                                @endforeach
                            </div>
                        @endif

                        @if(! empty($program['teacher']))
                            <div class="jurusan-teacher">
                                <x-icon name="academic-cap" class="h-5 w-5 shrink-0 text-brand-600" />
                                <div class="jurusan-teacher-meta">
                                    <p class="jurusan-teacher-label">Guru Pendamping</p>
                                    <p class="jurusan-teacher-name">{{ $program['teacher'] }}</p>
                                </div>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. ORGANISASI ------------------------------------------------------ --}}
    <section class="join-section">
        <div class="container-page">
            <div class="join-section-head">
                <p class="join-section-eyebrow">Organisasi</p>
                <h2 class="join-section-title">Wadah Pengembangan Diri</h2>
                <p class="join-section-subtitle">
                    Tujuh organisasi siswa untuk melatih kepemimpinan, kedisiplinan, dan kerja sama.
                </p>
            </div>

            <div class="org-grid">
                @foreach($organizations as $organization)
                    <article class="org-card reveal" data-reveal>
                        <span class="org-icon">
                            <x-icon :name="$organization['icon']" class="h-6 w-6" />
                        </span>
                        <h3 class="org-name">{{ $organization['name'] }}</h3>
                        @if(! empty($organization['abbreviation']))
                            <span class="org-badge">{{ $organization['abbreviation'] }}</span>
                        @endif
                        <p class="org-desc">{{ $organization['description'] }}</p>

                        @if(! empty($organization['points']))
                            <ul class="org-points">
                                @foreach($organization['points'] as $point)
                                    <li class="org-point">{{ $point }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. GURU NORMADA ---------------------------------------------------- --}}
    <section class="join-section join-section-alt" data-teacher-filter>
        <div class="container-page">
            <div class="join-section-head">
                <p class="join-section-eyebrow">Guru Normada</p>
                <h2 class="join-section-title">Kenali Guru Mapel Umum</h2>
                <p class="join-section-subtitle">
                    Sepuluh guru mata pelajaran normada yang mendampingi siswa selama belajar di SKANSABA.
                </p>
            </div>

            <div class="normada-toolbar">
                <div class="normada-search">
                    <x-icon name="search" class="normada-search-icon h-5 w-5" />
                    <label for="normada-search" class="sr-only">Cari guru</label>
                    <input type="search"
                           id="normada-search"
                           class="normada-search-input"
                           placeholder="Cari nama guru atau mata pelajaran…"
                           data-teacher-search
                           autocomplete="off">
                </div>

                <div class="normada-chips" role="group" aria-label="Filter mata pelajaran">
                    <button type="button" class="normada-chip is-active" data-teacher-chip="all" aria-pressed="true">
                        Semua
                    </button>
                    @foreach($subjects as $subject)
                        <button type="button"
                                class="normada-chip"
                                data-teacher-chip="{{ $subject->id }}"
                                aria-pressed="false">
                            {{ $subject->name }}
                        </button>
                    @endforeach
                </div>

                <p class="normada-count" data-teacher-count aria-live="polite">
                    Menampilkan {{ $teachers->count() }} guru
                </p>
            </div>

            <div class="normada-grid" data-teacher-grid>
                @foreach($teachers as $teacher)
                    <article class="normada-card reveal"
                             data-reveal
                             data-teacher-card
                             data-teacher-name="{{ Str::lower($teacher->name) }}"
                             data-teacher-subject="{{ $teacher->subject_id }}">
                        <div class="normada-photo">
                            @if($teacher->hasPhoto())
                                <img src="{{ asset('storage/'.$teacher->photo) }}" alt="Foto {{ $teacher->name }}">
                            @else
                                <span aria-hidden="true">{{ $teacher->initials }}</span>
                            @endif
                        </div>

                        <h3 class="normada-name">{{ $teacher->name }}</h3>

                        @if($teacher->subject)
                            <p class="normada-subject">{{ $teacher->subject->name }}</p>
                        @endif

                        @if(! empty($teacher->education))
                            <p class="normada-education">{{ $teacher->education }}</p>
                        @endif

                        @if(! empty($teacher->description))
                            <p class="normada-desc">{{ $teacher->description }}</p>
                        @endif
                    </article>
                @endforeach
            </div>

            <div class="normada-empty is-hidden" data-teacher-empty>
                <p class="normada-empty-title">Guru tidak ditemukan</p>
                <p class="normada-empty-desc">Coba kata kunci lain atau pilih mata pelajaran yang berbeda.</p>
            </div>
        </div>
    </section>

    {{-- 6. CTA ------------------------------------------------------------- --}}
    <section class="join-section">
        <div class="container-page">
            <div class="join-cta">
                <h2 class="join-cta-title">{{ ($content['cta_title'] ?? null) }}</h2>
                <p class="join-cta-desc">{{ ($content['cta_subtitle'] ?? null) }}</p>
                <div class="join-cta-actions">
                    <x-button href="{{ ($content['cta_primary_url'] ?? null) }}" variant="accent" size="lg" icon="arrow-right">
                        {{ ($content['cta_primary_label'] ?? null) }}
                    </x-button>
                    <x-button href="{{ ($content['cta_secondary_url'] ?? null) }}" variant="outline-light" size="lg" icon="whatsapp">
                        {{ ($content['cta_secondary_label'] ?? null) }}
                    </x-button>
                </div>
            </div>
        </div>
    </section>

@endsection
