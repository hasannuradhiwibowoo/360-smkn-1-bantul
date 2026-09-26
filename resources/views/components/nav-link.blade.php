@props(['label', 'href' => null, 'active' => false, 'class' => ''])

@php $classes = trim('nav-link '.($active ? 'nav-link-active ' : '').$class); @endphp

<li>
    <a href="{{ $href }}" @if($active) aria-current="page" @endif
       {{ $attributes->merge(['class' => $classes]) }}>
        {{ $label }}
    </a>
</li>
