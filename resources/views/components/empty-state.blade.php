@props([
    'message' => 'Belum ada data.',
    'hint' => null,
    'icon' => 'document-text',
    'action' => null,
    'actionLabel' => null,
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center '.trim($class)]) }}>
    <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-slate-100 text-slate-400">
        <x-icon :name="$icon" class="h-5.5 w-5.5" />
    </span>

    <p class="mt-3.5 text-sm font-semibold text-ink">{{ $message }}</p>

    @if($hint)
        <p class="mt-1 max-w-sm text-pretty text-sm leading-relaxed text-ink-subtle">{{ $hint }}</p>
    @endif

    @if($action && $actionLabel)
        <x-button :href="$action" variant="outline" size="sm" class="mt-4" icon="plus">{{ $actionLabel }}</x-button>
    @endif
</div>
