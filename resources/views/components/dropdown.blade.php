@props(['label', 'active' => false, 'icon' => null, 'align' => 'left'])

<li class="relative" data-dropdown>
    <button type="button" data-dropdown-trigger
            aria-expanded="false" aria-haspopup="true"
            @if($active) aria-current="page" @endif
            {{ $attributes->merge(['class' => 'nav-link '.($active ? 'nav-link-active' : '')]) }}>
        @if($icon)<x-icon :name="$icon" class="h-4 w-4" />@endif
        <span>{{ $label }}</span>
        <x-icon name="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200 [.is-open_&]:rotate-180" />
    </button>

    <div data-dropdown-panel aria-hidden="true"
         class="invisible absolute top-full z-50 mt-1 w-64 translate-y-1 rounded-2xl border border-slate-200/80 bg-white p-2 opacity-0 shadow-nav transition-all duration-200 ease-out-expo
                {{ $align === 'right' ? 'right-0' : 'left-0' }}">
        <ul class="space-y-0.5">
            {{ $slot }}
        </ul>
    </div>
</li>
