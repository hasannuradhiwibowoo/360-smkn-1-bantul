@props(['video' => null, 'fallback' => null, 'title' => null, 'titleAccent' => null, 'subtitle' => null, 'class' => ''])

@php
    $fallbackImage = $fallback ?: asset('images/hero-fallback.svg');
    $videoUrl = $video ? (str_starts_with($video, 'http') ? $video : asset($video)) : null;
@endphp

<section class="relative isolate flex min-h-[28rem] items-center overflow-hidden bg-surface-inverted sm:min-h-[34rem] lg:min-h-[42rem] {{ $class }}">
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

    {{-- Overlay agar teks terbaca --}}
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-slate-950/80 via-slate-950/55 to-slate-950/85"></div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-slate-950/70 via-transparent to-slate-950/40"></div>

    <div class="container-page relative py-20 lg:py-28">
        <div class="mx-auto max-w-4xl text-center">
            <span class="inline-flex items-center gap-2 text-xs font-semibold tracking-[0.35em] text-accent-300 uppercase motion-safe:animate-fade-in">
                <span class="h-px w-8 bg-accent-400/70" aria-hidden="true"></span>
                Selamat Datang
                <span class="h-px w-8 bg-accent-400/70" aria-hidden="true"></span>
            </span>

            <h1 class="mt-5 text-balance text-3xl font-extrabold leading-[1.08] tracking-tight text-white motion-safe:animate-fade-up sm:text-5xl lg:text-6xl">
                {{ $title }}
                @if($titleAccent)
                    <span class="mt-2 block bg-gradient-to-r from-accent-200 via-accent-300 to-accent-500 bg-clip-text text-transparent">
                        {{ $titleAccent }}
                    </span>
                @endif
            </h1>

            @if($subtitle)
                <p class="mx-auto mt-6 max-w-2xl text-pretty text-sm leading-relaxed text-slate-200 motion-safe:animate-fade-up sm:text-base lg:text-lg">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>

    {{-- Scroll hint --}}
    <div class="absolute inset-x-0 bottom-6 hidden justify-center lg:flex" aria-hidden="true">
        <span class="flex h-9 w-9 items-center justify-center rounded-full border border-white/25 text-white/70">
            <x-icon name="arrow-up" class="h-4 w-4" />
        </span>
    </div>
</section>
