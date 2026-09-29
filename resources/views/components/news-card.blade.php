@props(['news', 'variant' => 'thumb', 'featured' => false, 'class' => ''])

@php
    $href = route('informasi.show', $news);
    $fallback = asset('images/news-placeholder.svg');
    $date = $news->display_date;
@endphp

@if($variant === 'feature')
    <article {{ $attributes->merge(['class' => 'group flex flex-col '.trim($class)]) }}>
        <a href="{{ $href }}" tabindex="-1" aria-hidden="true"
           class="relative block overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
            <img src="{{ $news->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
                 alt="{{ $news->title }}" loading="lazy" decoding="async" width="960" height="540"
                 class="aspect-16/9 w-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-[1.03]">

            @if($featured)
                <span class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-md bg-brand-700/95 px-2.5 py-1 text-[0.6875rem] font-semibold tracking-wide text-white uppercase">
                    <span class="h-1.5 w-1.5 rounded-full bg-accent-400" aria-hidden="true"></span>
                    Berita Terbaru
                </span>
            @endif
        </a>

        <h3 class="mt-4 text-balance text-lg font-bold leading-snug tracking-tight text-ink sm:text-xl">
            <a href="{{ $href }}" class="transition hover:text-brand-700">{{ $news->title }}</a>
        </h3>

        @if($news->description)
            <p class="mt-2 line-clamp-2-safe text-pretty text-sm leading-relaxed text-ink-muted">{{ $news->description }}</p>
        @endif

        <div class="mt-3 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-ink-subtle">
            @if($news->location)
                <span class="inline-flex items-center gap-1">
                    <x-icon name="map-pin" class="h-3.5 w-3.5" />
                    {{ $news->location }}
                </span>
            @endif

            @if($news->location && $date)
                <span class="h-3 w-px bg-slate-300" aria-hidden="true"></span>
            @endif

            @if($date)
                <time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('d F Y') }}</time>
            @endif

            @if($news->involved)
                <span class="h-3 w-px bg-slate-300" aria-hidden="true"></span>
                <span class="inline-flex items-center gap-1">
                    <x-icon name="user" class="h-3.5 w-3.5" />
                    {{ $news->involved }}
                </span>
            @endif
        </div>
    </article>

@elseif($variant === 'side')
    <article {{ $attributes->merge(['class' => 'group flex gap-3.5 '.trim($class)]) }}>
        <a href="{{ $href }}" tabindex="-1" aria-hidden="true"
           class="block shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-slate-100">
            <img src="{{ $news->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
                 alt="{{ $news->title }}" loading="lazy" decoding="async" width="240" height="135"
                 class="aspect-16/9 w-28 object-cover transition-transform duration-500 ease-out-expo group-hover:scale-[1.04] sm:w-36">
        </a>

        <div class="flex min-w-0 flex-1 flex-col justify-center">
            <h3 class="line-clamp-2-safe text-sm font-semibold leading-snug text-ink">
                <a href="{{ $href }}" class="transition hover:text-brand-700">{{ $news->title }}</a>
            </h3>

            <div class="mt-1.5 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs text-ink-subtle">
                @if($news->location)
                    <span class="inline-flex items-center gap-1">
                        <x-icon name="map-pin" class="h-3.5 w-3.5" />
                        {{ $news->location }}
                    </span>
                @endif

                @if($news->location && $date)
                    <span class="h-3 w-px bg-slate-300" aria-hidden="true"></span>
                @endif

                @if($date)
                    <time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('d F Y') }}</time>
                @endif
            </div>
        </div>
    </article>

@elseif($variant === 'full')
    <article {{ $attributes->merge(['class' => 'group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition-colors duration-300 hover:border-brand-300 '.trim($class)]) }}>
        <a href="{{ $href }}" tabindex="-1" aria-hidden="true"
           class="block overflow-hidden border-b border-slate-200 bg-slate-100">
            <img src="{{ $news->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
                 alt="{{ $news->title }}" loading="lazy" decoding="async" width="600" height="338"
                 class="aspect-16/9 w-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-[1.03]">
        </a>

        <div class="flex flex-1 flex-col p-4">
            <h2 class="line-clamp-2-safe text-[0.9375rem] font-bold leading-snug text-ink">
                <a href="{{ $href }}" class="transition hover:text-brand-700">{{ $news->title }}</a>
            </h2>

            @if($news->description)
                <p class="mt-1.5 line-clamp-2-safe text-sm leading-relaxed text-ink-muted">{{ $news->description }}</p>
            @endif

            <div class="mt-auto flex flex-wrap items-center gap-x-2.5 gap-y-1 pt-3 text-xs text-ink-subtle">
                @if($news->location)
                    <span class="inline-flex items-center gap-1">
                        <x-icon name="map-pin" class="h-3.5 w-3.5" />
                        {{ $news->location }}
                    </span>
                @endif

                @if($news->location && $date)
                    <span class="h-3 w-px bg-slate-300" aria-hidden="true"></span>
                @endif

                @if($date)
                    <time datetime="{{ $date->toDateString() }}">{{ $date->translatedFormat('d F Y') }}</time>
                @endif
            </div>
        </div>
    </article>

@else
    <article {{ $attributes->merge(['class' => 'group flex gap-3.5 '.trim($class)]) }}>
        <a href="{{ $href }}" tabindex="-1" aria-hidden="true" class="block shrink-0 overflow-hidden rounded-lg bg-slate-100">
            <img src="{{ $news->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
                 alt="{{ $news->title }}" loading="lazy" decoding="async" width="192" height="108"
                 class="aspect-16/9 w-24 object-cover transition-transform duration-500 ease-out-expo group-hover:scale-[1.04]">
        </a>

        <div class="flex min-w-0 flex-1 flex-col justify-center">
            <h3 class="line-clamp-2-safe text-sm font-semibold leading-snug text-ink">
                <a href="{{ $href }}" class="transition hover:text-brand-700">{{ $news->title }}</a>
            </h3>

            @if($date)
                <time datetime="{{ $date->toDateString() }}"
                      class="mt-1.5 text-xs text-ink-subtle">{{ $date->translatedFormat('d F Y') }}</time>
            @endif
        </div>
    </article>
@endif
