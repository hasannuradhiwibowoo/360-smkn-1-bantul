@props(['achievement', 'class' => ''])

@php
    $fallback = asset('images/achievement-placeholder.svg');
    $href = route('informasi.prestasi.show', $achievement);
@endphp

<article {{ $attributes->merge(['class' => 'group flex flex-col '.trim($class)]) }}>
    <a href="{{ $href }}" tabindex="-1" aria-hidden="true" class="relative block overflow-hidden rounded-xl bg-slate-100">
        <img src="{{ $achievement->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
             alt="{{ $achievement->student_name }} — {{ $achievement->competition_name }}"
             loading="lazy" decoding="async" width="640" height="360"
             class="aspect-16/9 w-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-[1.03]">

        @if($achievement->level)
            <span class="absolute top-2.5 left-2.5 inline-flex items-center rounded bg-brand-800/95 px-2 py-0.5 text-[0.6875rem] font-semibold tracking-wide text-white uppercase">
                {{ $achievement->level }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col pt-3.5">
        <h3 class="line-clamp-2-safe text-[0.9375rem] font-bold leading-snug text-ink">
            <a href="{{ $href }}" class="transition hover:text-brand-700">{{ $achievement->competition_name }}</a>
        </h3>

        <p class="mt-1.5 line-clamp-2-safe text-sm leading-relaxed text-ink-muted">
            <span class="font-semibold text-ink">{{ $achievement->student_name }}</span>
            @if($achievement->description)
                {{ $achievement->description }}
            @endif
        </p>

        <div class="mt-auto flex flex-wrap items-center gap-x-2.5 gap-y-1 pt-3 text-xs text-ink-subtle">
            @if($achievement->location)
                <span class="inline-flex items-center gap-1">
                    <x-icon name="map-pin" class="h-3.5 w-3.5" />
                    {{ $achievement->location }}
                </span>
            @endif

            @if($achievement->location && $achievement->date)
                <span class="h-3 w-px bg-slate-300" aria-hidden="true"></span>
            @endif

            @if($achievement->date)
                <time datetime="{{ $achievement->date->toDateString() }}">{{ $achievement->date->translatedFormat('d F Y') }}</time>
            @endif
        </div>
    </div>
</article>
