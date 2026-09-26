@props(['label' => null, 'href' => '#', 'icon' => null, 'active' => false])

<li>
    <a href="{{ $href }}" @if($active) aria-current="page" @endif
       {{ $attributes->merge(['class' => 'flex items-start gap-2.5 rounded-xl px-3 py-2 text-sm transition-colors duration-200 '.($active ? 'bg-brand-50 font-semibold text-brand-800' : 'text-ink-muted hover:bg-brand-50/60 hover:text-brand-800')]) }}>
        @if($icon)
            <x-icon :name="$icon" class="mt-0.5 h-4 w-4 shrink-0 {{ $active ? 'text-brand-600' : 'text-ink-subtle' }}" />
        @endif
        <span class="min-w-0 flex-1">{{ $label }}</span>
    </a>
</li>
