@props(['class' => '', 'hover' => true, 'as' => 'div'])

@php $classes = trim('card '.($hover ? 'card-hover ' : '').$class); @endphp

<{{ $as }} {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</{{ $as }}>
