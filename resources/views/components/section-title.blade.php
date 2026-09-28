@props([
    'title' => null,
    'subtitle' => null,
    'eyebrow' => null,
    'align' => 'left',
    'level' => 'h2',
    'class' => '',
])

@php
    $alignClass = $align === 'center' ? 'items-center text-center mx-auto' : 'items-start text-left';
    $headingClass = 'text-[1.375rem] font-bold tracking-tight text-ink sm:text-[1.625rem]';
@endphp

<div class="reveal {{ $alignClass }} {{ $attributes->merge(['class' => $class]) }}" data-reveal>
    @if($eyebrow)
        <p class="text-xs font-semibold tracking-[0.14em] text-brand-700 uppercase">{{ $eyebrow }}</p>
    @endif

    @if($title)
        <{{ $level }} class="{{ $eyebrow ? 'mt-1.5' : '' }} {{ $headingClass }}">{{ $title }}</{{ $level }}>
    @endif

    @if($subtitle)
        <p class="mt-2 max-w-xl text-pretty text-sm leading-relaxed text-ink-muted sm:text-[0.9375rem] {{ $align === 'center' ? 'mx-auto' : '' }}">
            {{ $subtitle }}
        </p>
    @endif

    @if(! trim($slot->isEmpty()))
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
