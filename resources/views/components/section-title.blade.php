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
    $headingClass = 'text-2xl font-bold tracking-tight text-ink sm:text-3xl lg:text-4xl';
@endphp

<div class="reveal {{ $alignClass }} {{ $attributes->merge(['class' => $class]) }}" data-reveal>
    @if($eyebrow)
        <span class="badge bg-brand-50 text-brand-700">{{ $eyebrow }}</span>
    @endif

    @if($title)
        <{{ $level }} class="mt-2 {{ $headingClass }}">{{ $title }}</{{ $level }}>
    @endif

    @if($subtitle)
        <p class="mt-3 max-w-2xl text-pretty text-base leading-relaxed text-ink-muted {{ $align === 'center' ? 'mx-auto' : '' }}">
            {{ $subtitle }}
        </p>
    @endif

    @if(! trim($slot->isEmpty()))
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
