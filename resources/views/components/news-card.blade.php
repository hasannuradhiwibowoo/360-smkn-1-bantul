@props(['news', 'variant' => 'thumb', 'class' => ''])

@php
    $href = route('informasi.show', $news);
    $fallback = asset('images/news-placeholder.svg');
@endphp

@if($variant === 'feature')
    <article {{ $attributes->merge(['class' => 'group relative overflow-hidden rounded-2xl bg-slate-900 '.trim($class)]) }}>
        <a href="{{ $href }}" tabindex="-1" aria-hidden="true" class="block">
            <img src="{{ $news->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
                 alt="{{ $news->title }}" loading="lazy" decoding="async" width="800" height="500"
                 class="h-64 w-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-105 sm:h-80 lg:h-[26rem]">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/50 to-transparent"></div>
        </a>

        <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6">
            <span class="badge bg-accent-500 text-ink">{{ $news->category_label }}</span>
            <h3 class="mt-3 text-balance text-lg font-bold leading-snug tracking-tight text-white sm:text-xl lg:text-2xl">
                <a href="{{ $href }}" class="transition hover:text-accent-300">{{ $news->title }}</a>
            </h3>
            @if($news->description)
                <p class="mt-2 line-clamp-2-safe text-sm leading-relaxed text-slate-300">{{ $news->description }}</p>
            @endif
            <div class="mt-3.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-400">
                <time datetime="{{ $news->published_at?->toIso8601String() }}">{{ $news->published_at?->translatedFormat('d M Y') ?? '-' }}</time>
                @if($news->published_at)
                    <span aria-hidden="true">·</span>
                    <span>{{ $news->published_at->diffForHumans() }}</span>
                @endif
            </div>
        </div>
    </article>

@elseif($variant === 'full')
    <article {{ $attributes->merge(['class' => 'group card card-hover flex flex-col overflow-hidden '.trim($class)]) }}>
        <a href="{{ $href }}" tabindex="-1" aria-hidden="true" class="block overflow-hidden bg-slate-100">
            <img src="{{ $news->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
                 alt="{{ $news->title }}" loading="lazy" decoding="async" width="600" height="400"
                 class="aspect-3/2 w-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-105">
        </a>

        <div class="flex flex-1 flex-col p-5">
            <span class="badge self-start bg-brand-50 text-brand-700">{{ $news->category_label }}</span>

            <h2 class="mt-2.5 line-clamp-3-safe text-base font-bold leading-snug text-ink">
                <a href="{{ $href }}" class="transition hover:text-brand-700">{{ $news->title }}</a>
            </h2>

            @if($news->description)
                <p class="mt-2 line-clamp-3-safe text-sm leading-relaxed text-ink-muted">{{ $news->description }}</p>
            @endif

            <div class="mt-auto flex flex-wrap items-center gap-x-3 gap-y-1 pt-4 text-xs text-ink-subtle">
                <time datetime="{{ $news->published_at?->toIso8601String() }}">{{ $news->published_at?->translatedFormat('d M Y') ?? '-' }}</time>
                @if($news->published_at)
                    <span aria-hidden="true">·</span>
                    <span>{{ $news->published_at->diffForHumans() }}</span>
                @endif
            </div>
        </div>
    </article>

@else
    <article {{ $attributes->merge(['class' => 'group card card-hover flex gap-3.5 p-3 '.trim($class)]) }}>
        <a href="{{ $href }}" tabindex="-1" aria-hidden="true" class="shrink-0">
            <img src="{{ $news->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
                 alt="{{ $news->title }}" loading="lazy" decoding="async" width="160" height="120"
                 class="h-24 w-24 rounded-xl object-cover transition-transform duration-500 ease-out-expo group-hover:scale-105 sm:h-28 sm:w-32">
        </a>

        <div class="flex min-w-0 flex-1 flex-col justify-between py-0.5">
            <div class="min-w-0">
                <span class="badge bg-brand-50 text-brand-700">{{ $news->category_label }}</span>
                <h3 class="mt-1.5 line-clamp-2-safe text-sm font-semibold leading-snug text-ink sm:text-[0.9375rem]">
                    <a href="{{ $href }}" class="transition hover:text-brand-700">{{ $news->title }}</a>
                </h3>
            </div>

            <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[0.6875rem] text-ink-subtle">
                <time datetime="{{ $news->published_at?->toIso8601String() }}">{{ $news->published_at?->translatedFormat('d M Y') ?? '-' }}</time>
                @if($news->published_at)
                    <span aria-hidden="true">·</span>
                    <span>{{ $news->published_at->diffForHumans() }}</span>
                @endif
            </div>
        </div>
    </article>
@endif
