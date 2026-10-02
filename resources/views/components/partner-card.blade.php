@props(['partner', 'class' => ''])

@php
    $href = route('profil.kerja-sama.show', $partner['slug']);
    $placeholder = asset('images/placeholder.svg');
@endphp

<article {{ $attributes->merge(['class' => 'group relative flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition-all duration-300 ease-out-expo hover:-translate-y-1 hover:border-brand-300 hover:shadow-card-hover focus-within:border-brand-300 focus-within:shadow-card-hover '.trim($class)]) }}>

    {{-- Area logo: rasio terkunci supaya logo rasio apa pun tidak merusak grid. --}}
    <div class="flex aspect-4/3 items-center justify-center overflow-hidden border-b border-slate-100 bg-surface-muted px-5">
        <img src="{{ $partner['image'] }}" data-fallback="{{ $placeholder }}"
             alt="Logo {{ $partner['name'] }}{{ filled($partner['fullName']) ? ' — '.$partner['fullName'] : '' }}"
             loading="lazy" decoding="async" width="320" height="240"
             class="max-h-full w-full object-contain transition-transform duration-300 ease-out-expo group-hover:scale-[1.04]">
    </div>

    <div class="flex flex-1 flex-col p-4">
        <span class="badge w-fit bg-brand-50 text-brand-800">{{ $partner['category'] }}</span>

        <h3 class="mt-2 text-[0.9375rem] font-bold leading-snug tracking-tight text-ink">
            {{ $partner['name'] }}
        </h3>

        <p class="mt-1 line-clamp-2-safe text-sm leading-relaxed text-ink-muted" title="{{ $partner['fullName'] }}">
            {{ $partner['fullName'] }}
        </p>

        <p class="mt-2 line-clamp-2-safe text-pretty text-sm leading-relaxed text-ink-muted">
            {{ $partner['shortDescription'] }}
        </p>

        <span class="mt-auto inline-flex items-center gap-1.5 pt-3.5 text-sm font-semibold text-brand-700 transition-colors duration-200 group-hover:text-brand-800">
            Lihat Detail
            <x-icon name="arrow-right" class="h-4 w-4 transition-transform duration-300 ease-out-expo group-hover:translate-x-1" />
        </span>
    </div>

    {{-- Seluruh kartu jadi satu area klik; heading tetap terbaca screen reader. --}}
    <a href="{{ $href }}"
       class="absolute inset-0 rounded-xl focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-brand-600">
        <span class="sr-only">Lihat detail mitra {{ $partner['name'] }}</span>
    </a>
</article>
