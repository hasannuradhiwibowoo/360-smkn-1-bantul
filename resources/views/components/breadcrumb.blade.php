@props(['items' => [], 'inverse' => false])

@if(! empty($items))
    <nav aria-label="Breadcrumb">
        <ol class="flex flex-wrap items-center gap-1 text-xs {{ $inverse ? 'text-slate-400' : 'text-ink-subtle' }}">
            <li>
                <a href="{{ route('beranda') }}"
                   class="rounded transition hover:underline {{ $inverse ? 'hover:text-white' : 'hover:text-brand-700' }}">Beranda</a>
            </li>

            @foreach($items as $label => $href)
                <li class="flex items-center gap-1">
                    <x-icon name="chevron-right" class="h-3 w-3 opacity-60" />
                    @if($href && ! $loop->last)
                        <a href="{{ $href }}"
                           class="rounded transition hover:underline {{ $inverse ? 'hover:text-white' : 'hover:text-brand-700' }}">{{ $label }}</a>
                    @else
                        <span class="font-medium {{ $inverse ? 'text-white' : 'text-ink' }}" aria-current="page">{{ $label }}</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
