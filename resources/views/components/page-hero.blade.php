@props([
    'title' => null,
    'eyebrow' => null,
    'subtitle' => null,
    'image' => null,
    'items' => [],
    'class' => '',
])

@section('dark-hero', true)

<header {{ $attributes->merge(['class' => 'relative overflow-hidden bg-surface-inverted '.trim($class)]) }}>
    @if($image)
        <img src="{{ $image }}" alt="" aria-hidden="true" loading="eager" decoding="async"
             class="absolute inset-0 h-full w-full object-cover opacity-20">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/85 to-slate-950/50"></div>
    @endif

    <div class="container-page relative pt-24 pb-8 lg:pt-28 lg:pb-10">
        @include('components.breadcrumb', ['inverse' => true, 'items' => $items])

        <div class="mt-3.5 max-w-2xl">
            @if($eyebrow)
                <p class="text-xs font-semibold tracking-[0.14em] text-brand-300 uppercase">{{ $eyebrow }}</p>
            @endif

            <h1 class="mt-1.5 text-balance text-[1.625rem] leading-tight font-bold tracking-tight text-white sm:text-[2rem]">
                {{ $title }}
            </h1>

            @if($subtitle)
                <p class="mt-2 text-pretty text-sm leading-relaxed text-slate-300 sm:text-[0.9375rem]">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>
</header>
