@extends('layouts.app')

@section('title', $achievement->competition_name.' | Prestasi SMK Negeri 1 Bantul')
@section('meta_description', Str::limit(trim(($achievement->student_name ?? '').' '.($achievement->description ?? '')), 155))
@section('canonical', route('informasi.prestasi.show', $achievement))
@section('og_type', 'article')
@section('og_title', $achievement->competition_name)
@section('og_image', $achievement->imageUrl('image', asset('images/og-default.svg')))

@section('content')

    <article class="bg-white py-8 lg:py-12">
        <div class="container-page">
            <div class="mx-auto max-w-3xl">
                <x-back-button :href="route('informasi.prestasi')" label="Kembali ke Prestasi" />

                <div class="mt-4">
                    <x-breadcrumb :items="['Prestasi' => route('informasi.prestasi'), Str::limit($achievement->competition_name, 42) => null]" />
                </div>

                {{-- ------------------------------- GAMBAR ------------------------------- --}}
                <figure class="mt-5 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                    <img src="{{ $achievement->imageUrl('image', asset('images/achievement-placeholder.svg')) }}"
                         data-fallback="{{ asset('images/achievement-placeholder.svg') }}"
                         alt="{{ $achievement->student_name }} — {{ $achievement->competition_name }}"
                         loading="eager" decoding="async" width="1200" height="675"
                         class="aspect-16/9 w-full object-cover">
                </figure>

                {{-- ------------------------------- TINGKAT ------------------------------- --}}
                @if($achievement->level)
                    <p class="mt-6 text-xs font-semibold tracking-[0.14em] text-brand-700 uppercase">Tingkat Lomba</p>
                    <span class="mt-2 inline-flex items-center rounded-md bg-brand-800/95 px-2.5 py-1 text-[0.6875rem] font-semibold tracking-wide text-white uppercase">
                        {{ $achievement->level }}
                    </span>
                @endif

                {{-- ------------------------------- JUDUL ------------------------------- --}}
                <h1 class="mt-3 text-balance text-[1.625rem] leading-tight font-bold tracking-tight text-ink sm:text-[2rem] lg:text-[2.25rem]">
                    {{ $achievement->competition_name }}
                </h1>

                {{-- --------------------------- NAMA PESERTA --------------------------- --}}
                @if($achievement->student_name)
                    <p class="mt-2.5 text-base font-semibold text-ink-muted">
                        {{ $achievement->student_name }}
                    </p>
                @endif

                {{-- --------------------------- LOKASI & TANGGAL --------------------------- --}}
                @if($achievement->location || $achievement->date)
                    <div class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-sm text-ink-subtle">
                        @if($achievement->location)
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="map-pin" class="h-4 w-4" />
                                {{ $achievement->location }}
                            </span>
                        @endif

                        @if($achievement->location && $achievement->date)
                            <span class="h-3.5 w-px bg-slate-300" aria-hidden="true"></span>
                        @endif

                        @if($achievement->date)
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="calendar" class="h-4 w-4" />
                                <time datetime="{{ $achievement->date->toDateString() }}">{{ $achievement->date->translatedFormat('d F Y') }}</time>
                            </span>
                        @endif
                    </div>
                @endif

                {{-- --------------------------- PENJELASAN LOMBA --------------------------- --}}
                @if($achievement->description)
                    <div class="mt-7 border-t border-slate-200 pt-5">
                        <h2 class="text-xs font-semibold tracking-[0.14em] text-ink-subtle uppercase">Penjelasan Lomba</h2>
                        <p class="prose-school mt-2.5">{{ $achievement->description }}</p>
                    </div>
                @endif
            </div>
        </div>
    </article>

@endsection
