@props(['video' => null, 'fallback' => null, 'title' => null, 'titleAccent' => null, 'subtitle' => null, 'class' => ''])

@php
    $fallbackImage = $fallback ?: asset('images/hero-fallback.svg');
    $videoUrl = $video ? (str_starts_with($video, 'http') ? $video : asset($video)) : null;
@endphp

@section('dark-hero', true)

<section class="hero-full relative isolate flex items-center overflow-hidden bg-surface-inverted {{ $class }}">
    {{-- Fallback background image (selalu ada, di bawah video) --}}
    <img src="{{ $fallbackImage }}" alt="" aria-hidden="true" fetchpriority="high" decoding="async"
         class="absolute inset-0 -z-20 h-full w-full object-cover">

    {{-- Video background --}}
    @if($videoUrl)
        <video data-hero-video
               data-src="{{ $videoUrl }}"
               data-poster="{{ $fallbackImage }}"
               class="absolute inset-0 -z-10 h-full w-full object-cover opacity-0 transition-opacity duration-1000 [.can-play_&]:opacity-100"
               autoplay muted loop playsinline preload="none" disablepictureinpicture
               aria-hidden="true" tabindex="-1">
        </video>
    @endif

    {{-- Overlay sinematik: gelap merata + kedalaman di tepi, video tetap terbaca --}}
    <div class="absolute inset-0 -z-10 bg-slate-950/55"></div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-slate-950/70 via-transparent to-slate-950/80"></div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-slate-950/60 via-transparent to-slate-950/30"></div>

    <div class="container-page relative py-24 lg:py-32">
        <div class="mx-auto max-w-3xl text-center">
            <h1 class="text-balance text-2xl leading-[1.1] font-semibold tracking-tight text-white motion-safe:animate-fade-up sm:text-3xl lg:text-[2.5rem]">
                {{ $title }}
                @if($titleAccent)
                    <span class="mt-0 block text-balance text-[2.75rem] leading-[1.02] font-extrabold tracking-tight text-brand-300 sm:text-[3.75rem] md:text-[4.5rem] lg:text-[5rem] xl:text-[5.25rem]">
                        {{ $titleAccent }}
                    </span>
                @endif
            </h1>

            @if($subtitle)
                <p class="mx-auto mt-5 max-w-xl text-pretty text-sm leading-relaxed text-slate-300 motion-safe:animate-fade-up sm:text-base">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>

    {{-- Scroll hint --}}
    <div class="absolute inset-x-0 bottom-5 hidden justify-center lg:flex" aria-hidden="true">
        <span class="flex h-8 w-8 items-center justify-center rounded-full border border-white/20 text-white/60">
            <x-icon name="arrow-up" class="h-3.5 w-3.5" />
        </span>
    </div>
</section>
