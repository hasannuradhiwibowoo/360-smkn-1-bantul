@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'iconRight' => null,
    'type' => 'button',
    'class' => '',
])

@php
    $base = 'btn btn-'.$size.' btn-'.$variant;
    $classes = trim($base.' '.$class);
    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }} @if($href) href="{{ $href }}" @else type="{{ $type }}" @endif
    {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)<x-icon :name="$icon" class="h-4 w-4 shrink-0" />@endif
    <span>{{ $slot }}</span>
    @if($iconRight)<x-icon :name="$iconRight" class="h-4 w-4 shrink-0" />@endif
</{{ $tag }}>
