@extends('layouts.app')

@section('title', $news->meta_title ?: $news->title.' | SMK Negeri 1 Bantul')
@section('meta_description', $news->meta_description ?: Str::limit(strip_tags($news->description ?: $news->content), 155))
@section('canonical', route('informasi.show', $news))
@section('og_type', 'article')
@section('og_title', $news->meta_title ?: $news->title)
@section('og_image', $news->imageUrl('image', asset('images/og-default.svg')))

@section('dark-hero', true)

@section('content')

    <article>
        {{-- ------------------------------- HEADER ------------------------------- --}}
        <header class="bg-surface-inverted">
            <div class="container-page pb-10 pt-24 lg:pb-14 lg:pt-28">
                <x-breadcrumb :inverse="true"
                              :items="['Informasi' => route('informasi.index'), $news->category_label => null]" />

                <div class="mt-5 max-w-3xl">
                    <span class="badge bg-accent-500 text-ink">{{ $news->category_label }}</span>

                    <h1 class="mt-3 text-balance text-2xl font-bold leading-tight tracking-tight text-white sm:text-3xl lg:text-4xl">
                        {{ $news->title }}
                    </h1>

                    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-400">
                        @if($news->author)
                            <span class="flex items-center gap-1.5">
                                <x-icon name="user" class="h-3.5 w-3.5" />
                                {{ $news->author }}
                            </span>
                        @endif

                        <span class="flex items-center gap-1.5">
                            <x-icon name="calendar" class="h-3.5 w-3.5" />
                            <time datetime="{{ $news->published_at?->toIso8601String() }}">
                                {{ $news->published_at?->translatedFormat('d F Y') ?? '-' }}
                            </time>
                        </span>

                        @if($news->published_at)
                            <span class="flex items-center gap-1.5">
                                <x-icon name="clock" class="h-3.5 w-3.5" />
                                {{ $news->published_at->diffForHumans() }}
                            </span>
                        @endif

                        <span class="flex items-center gap-1.5">
                            <x-icon name="eye" class="h-3.5 w-3.5" />
                            {{ number_format($news->views) }}kali dibaca
                        </span>
                    </div>
                </div>
            </div>
        </header>

        {{-- ------------------------------- ISI ------------------------------- --}}
        <div class="bg-white py-12 lg:py-16">
            <div class="container-page">
                <div class="grid gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-8">
                        @if($news->hasImage('image'))
                            <img src="{{ $news->imageUrl('image') }}" alt="{{ $news->title }}"
                                 loading="eager" decoding="async" width="1200" height="700"
                                 class="mb-8 aspect-16/9 w-full rounded-2xl object-cover shadow-card">
                        @endif

                        @if($news->description)
                            <p class="mb-6 rounded-2xl border-l-4 border-brand-500 bg-brand-50/50 p-4 text-pretty text-base leading-relaxed font-medium text-ink">
                                {{ $news->description }}
                            </p>
                        @endif

                        @if($news->content)
                            <div class="prose-school">
                                {!! $news->content !!}
                            </div>
                        @endif

                        <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-slate-200 pt-6">
                            <a href="{{ route('informasi.index') }}" class="btn btn-outline btn-md">
                                <x-icon name="arrow-left" class="h-4 w-4" />
                                <span>Kembali ke Informasi</span>
                            </a>

                            <div class="flex items-center gap-2">
                                <span class="text-xs text-ink-subtle">Bagikan:</span>
                                <a href="https://wa.me/?text={{ rawurlencode($news->title.' '.route('informasi.show', $news)) }}"
                                   target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke WhatsApp"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-ink-muted transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                                    <x-icon name="whatsapp" class="h-4 w-4" />
                                </a>
                                <a href="https://twitter.com/intent/tweet?text={{ rawurlencode($news->title) }}&url={{ rawurlencode(route('informasi.show', $news)) }}"
                                   target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke X"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-ink-muted transition hover:border-sky-300 hover:bg-sky-50 hover:text-sky-700">
                                    <x-icon name="twitter" class="h-4 w-4" />
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode(route('informasi.show', $news)) }}"
                                   target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke Facebook"
                                   class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-ink-muted transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                    <x-icon name="facebook" class="h-4 w-4" />
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Sidebar --}}
                    <aside class="lg:col-span-4">
                        <div class="space-y-6 lg:sticky lg:top-24">
                            @if($related->isNotEmpty())
                                <x-card :hover="false" class="p-5">
                                    <h2 class="text-sm font-bold tracking-wide text-ink uppercase">Berita Terkait</h2>
                                    <div class="mt-3.5 space-y-3">
                                        @foreach($related as $item)
                                            <x-news-card :news="$item" />
                                        @endforeach
                                    </div>
                                </x-card>
                            @endif

                            <x-card :hover="false" class="p-5">
                                <h2 class="text-sm font-bold tracking-wide text-ink uppercase">Navigasi</h2>
                                <ul class="mt-3 space-y-1">
                                    @foreach([
                                        ['Semua Berita', route('informasi.index'), 'document-text'],
                                        ['Prestasi', route('informasi.prestasi'), 'trophy'],
                                        ['Download', route('informasi.download'), 'download'],
                                        ['Berkas SPMB', route('informasi.spmb'), 'upload'],
                                    ] as [$label, $href, $icon])
                                        <li>
                                            <a href="{{ $href }}" class="flex items-center gap-2.5 rounded-xl px-2 py-2 text-sm text-ink-muted transition hover:bg-brand-50 hover:text-brand-800">
                                                <x-icon :name="$icon" class="h-4 w-4 text-ink-subtle" />
                                                {{ $label }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </x-card>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </article>

@endsection
