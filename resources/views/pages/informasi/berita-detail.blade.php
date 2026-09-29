@extends('layouts.app')

@php
    $date = $news->display_date;
@endphp

@section('title', $news->title.' | SMK Negeri 1 Bantul')
@section('meta_description', Str::limit(strip_tags($news->description ?: $news->content), 155))
@section('canonical', route('informasi.show', $news))
@section('og_type', 'article')
@section('og_title', $news->title)
@section('og_image', $news->imageUrl('image', asset('images/og-default.svg')))

@section('content')

    <article class="bg-white py-8 lg:py-12">
        <div class="container-page">
            <div class="mx-auto max-w-3xl">
                <x-back-button :href="route('informasi.index')" label="Kembali ke Berita" />

                <div class="mt-4">
                    <x-breadcrumb :items="['Berita' => route('informasi.index'), Str::limit($news->title, 42) => null]" />
                </div>

                {{-- ------------------------------- GAMBAR UTAMA ------------------------------- --}}
                <figure class="mt-5 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                    <img src="{{ $news->imageUrl('image', asset('images/news-placeholder.svg')) }}"
                         data-fallback="{{ asset('images/news-placeholder.svg') }}"
                         alt="{{ $news->title }}"
                         loading="eager" decoding="async" width="1200" height="675"
                         class="aspect-16/9 w-full object-cover">
                </figure>

                {{-- ------------------------------- JUDUL ------------------------------- --}}
                <h1 class="mt-6 text-balance text-[1.625rem] leading-tight font-bold tracking-tight text-ink sm:text-[2rem] lg:text-[2.25rem]">
                    {{ $news->title }}
                </h1>

                {{-- --------------------------- LOKASI & TANGGAL --------------------------- --}}
                @if($news->location || $date)
                    <div class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-sm text-ink-subtle">
                        @if($news->location)
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="map-pin" class="h-4 w-4" />
                                {{ $news->location }}
                            </span>
                        @endif

                        @if($news->location && $date)
                            <span class="h-3.5 w-px bg-slate-300" aria-hidden="true"></span>
                        @endif

                        @if($date)
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="calendar" class="h-4 w-4" />
                                <time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('d F Y') }}</time>
                            </span>
                        @endif
                    </div>
                @endif

                {{-- ----------------------------- RINGKASAN / KENAPA ----------------------------- --}}
                @if($news->description)
                    <p class="mt-6 border-l-2 border-brand-600 bg-brand-50/50 py-3.5 pr-4 pl-4 text-pretty text-[0.9375rem] leading-relaxed font-medium text-ink">
                        {{ $news->description }}
                    </p>
                @endif

                {{-- ------------------------------- ISI BERITA ------------------------------- --}}
                @if($news->content)
                    <div class="mt-7 border-t border-slate-200 pt-5">
                        <h2 class="text-xs font-semibold tracking-[0.14em] text-ink-subtle uppercase">Isi Berita</h2>
                        <div class="prose-school mt-2.5">
                            {!! $news->content !!}
                        </div>
                    </div>
                @endif

                {{-- --------------------------- SIAPA YANG TERLIBAT --------------------------- --}}
                @if($news->involved)
                    <div class="mt-8 rounded-xl border border-slate-200 bg-surface-muted px-4 py-3.5">
                        <p class="text-xs font-semibold tracking-[0.14em] text-ink-subtle uppercase">Yang Terlibat</p>
                        <p class="mt-1.5 text-sm leading-relaxed text-ink">{{ $news->involved }}</p>
                    </div>
                @endif
            </div>
        </div>
    </article>

@endsection
