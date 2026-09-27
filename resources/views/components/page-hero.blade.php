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
             class="absolute inset-0 h-full w-full object-cover opacity-25">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/80 to-slate-950/40"></div>
    @else
        <div class="absolute inset-0 opacity-[0.07]"
             style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>
    @endif

    <div class="container-page relative pb-12 pt-24 lg:pb-16 lg:pt-28">
        @include('components.breadcrumb', ['inverse' => true, 'items' => $items])

        <div class="mt-4 max-w-3xl">
            @if($eyebrow)
                <span class="badge bg-white/10 text-accent-300 ring-1 ring-white/15 ring-inset">{{ $eyebrow }}</span>
            @endif

            <h1 class="mt-2.5 text-balance text-2xl font-bold tracking-tight text-white sm:text-3xl lg:text-4xl">
                {{ $title }}
            </h1>

            @if($subtitle)
                <p class="mt-3 text-pretty text-sm leading-relaxed text-slate-300 sm:text-base">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>
</header>
