@extends('layouts.app')

@section('title', $alumni->name.' — Lulusan Terbaik SMK Negeri 1 Bantul')
@section('meta_description', Str::limit('Profil dan perjalanan prestasi '.$alumni->name.', alumni SMK Negeri 1 Bantul'.($alumni->current_position ? ', '.$alumni->current_position : '').'.', 155))
@section('canonical', route('informasi.lulusan-terbaik.show', $alumni))
@section('og_type', 'profile')
@section('og_title', $alumni->name.' — Lulusan Terbaik SMK Negeri 1 Bantul')
@section('og_image', $alumni->imageUrl('photo', asset('images/alumni-placeholder.svg')))

@section('content')

    <article class="bg-white py-8 lg:py-12">
        <div class="container-page">
            <div class="mx-auto max-w-3xl">
                <x-back-button :href="route('informasi.lulusan-terbaik')" label="Kembali ke Lulusan Terbaik" />

                <div class="mt-4">
                    <x-breadcrumb :items="['Lulusan Terbaik' => route('informasi.lulusan-terbaik'), $alumni->name => null]" />
                </div>

                {{-- ------------------------------ PROFIL ------------------------------ --}}
                <header class="mt-6 flex flex-col items-start gap-5 sm:flex-row sm:items-center">
                    <img src="{{ $alumni->imageUrl('photo', asset('images/alumni-placeholder.svg')) }}"
                         data-fallback="{{ asset('images/alumni-placeholder.svg') }}"
                         alt="Foto {{ $alumni->name }}" loading="eager" decoding="async" width="192" height="192"
                         class="h-28 w-28 shrink-0 rounded-2xl border border-slate-200 object-cover lg:h-36 lg:w-36">

                    <div class="min-w-0">
                        <p class="text-xs font-semibold tracking-[0.14em] text-brand-700 uppercase">Lulusan SMK Negeri 1 Bantul</p>
                        <h1 class="mt-1 text-balance text-[1.625rem] leading-tight font-bold tracking-tight text-ink sm:text-[2rem]">
                            {{ $alumni->name }}
                        </h1>

                        <p class="mt-2 text-sm text-ink-muted">
                            Program Keahlian {{ $alumni->major ?? $alumni->studyProgram?->name }}@if($alumni->graduation_year)
                                • Lulus {{ $alumni->graduation_year }}@endif
                        </p>

                        @if($alumni->current_position || $alumni->current_company)
                            <p class="mt-2.5 text-base font-semibold text-ink">
                                {{ $alumni->current_position }}@if($alumni->current_company) — {{ $alumni->current_company }}@endif
                            </p>
                        @endif

                        @if(!empty($alumni->categoryList()))
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach($alumni->categoryList() as $category)
                                    <span class="inline-flex items-center rounded-md bg-brand-50 px-2.5 py-1 text-[0.6875rem] font-semibold tracking-wide text-brand-800 uppercase">
                                        {{ $category }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </header>

                @if($alumni->short_description)
                    <p class="prose-school mt-6">{{ $alumni->short_description }}</p>
                @endif

                {{-- ---------------------------- PENCAPAIAN ---------------------------- --}}
                @if($alumni->achievements->isNotEmpty())
                    <section class="mt-10" aria-labelledby="achievements-heading">
                        <h2 id="achievements-heading" class="text-lg font-bold tracking-tight text-ink">Pencapaian</h2>

                        <div class="mt-5 space-y-5">
                            @foreach($alumni->achievements as $achievement)
                                <section class="rounded-xl border border-slate-200 bg-surface p-5 transition duration-300 hover:border-brand-200 hover:shadow-card lg:p-6"
                                         aria-labelledby="achievement-{{ $achievement->id }}">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center rounded-md bg-brand-800/95 px-2.5 py-1 text-[0.6875rem] font-semibold tracking-wide text-white uppercase">
                                            {{ $achievement->category }}
                                        </span>
                                        @if($achievement->level)
                                            <span class="inline-flex items-center rounded-md border border-slate-200 bg-white px-2.5 py-1 text-[0.6875rem] font-semibold tracking-wide text-ink-muted uppercase">
                                                {{ $achievement->level }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 id="achievement-{{ $achievement->id }}" class="mt-3 text-balance text-base font-bold tracking-tight text-ink sm:text-lg">
                                        {{ $achievement->title }}
                                    </h3>

                                    @if($achievement->organization)
                                        <p class="mt-1 text-sm font-semibold text-ink-muted">{{ $achievement->organization }}</p>
                                    @endif

                                    <p class="prose-school mt-3">{{ $achievement->description }}</p>

                                    {{-- Metadata: tahun/periode, tingkat, penyelenggara, info tambahan --}}
                                    @if($achievement->year || $achievement->period || $achievement->level || $achievement->organization || $achievement->extra_info)
                                        <dl class="mt-4 grid gap-x-6 gap-y-2 border-t border-slate-200 pt-4 text-sm sm:grid-cols-2">
                                            @if($achievement->period)
                                                <div class="flex gap-2">
                                                    <dt class="shrink-0 font-semibold text-ink-muted">Periode:</dt>
                                                    <dd class="text-ink">{{ $achievement->period }}</dd>
                                                </div>
                                            @endif
                                            @if($achievement->year)
                                                <div class="flex gap-2">
                                                    <dt class="shrink-0 font-semibold text-ink-muted">Tahun:</dt>
                                                    <dd class="text-ink">{{ $achievement->year }}</dd>
                                                </div>
                                            @endif
                                            @if($achievement->level)
                                                <div class="flex gap-2">
                                                    <dt class="shrink-0 font-semibold text-ink-muted">Tingkat:</dt>
                                                    <dd class="text-ink">{{ $achievement->level }}</dd>
                                                </div>
                                            @endif
                                            @if($achievement->organization)
                                                <div class="flex gap-2">
                                                    <dt class="shrink-0 font-semibold text-ink-muted">Penyelenggara:</dt>
                                                    <dd class="text-ink">{{ $achievement->organization }}</dd>
                                                </div>
                                            @endif
                                            @if($achievement->extra_info)
                                                <div class="flex gap-2 sm:col-span-2">
                                                    <dt class="shrink-0 font-semibold text-ink-muted">Keterangan:</dt>
                                                    <dd class="text-ink">{{ $achievement->extra_info }}</dd>
                                                </div>
                                            @endif
                                        </dl>
                                    @endif
                                </section>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Penanda data contoh --}}
                <p class="mt-10 rounded-lg border border-dashed border-accent-500/60 bg-accent-50/60 px-4 py-3 text-center text-xs font-medium text-ink-muted">
                    CONTOH DATA — BUKAN DATA ALUMNI SEBENARNYA
                </p>
            </div>
        </div>
    </article>

@endsection
