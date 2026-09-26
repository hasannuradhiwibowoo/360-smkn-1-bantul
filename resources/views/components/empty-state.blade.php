@props([
    'message' => 'Belum ada data.',
    'hint' => null,
    'icon' => 'document-text',
    'action' => null,
    'actionLabel' => null,
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white/60 px-6 py-14 text-center '.trim($class)]) }}>
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
        <x-icon :name="$icon" class="h-7 w-7" />
    </span>

    <p class="mt-4 text-sm font-semibold text-ink">{{ $message }}</p>

    @if($hint)
        <p class="mt-1.5 max-w-sm text-pretty text-sm leading-relaxed text-ink-subtle">{{ $hint }}</p>
    @endif

    @if($action && $actionLabel)
        <x-button :href="$action" variant="outline" size="sm" class="mt-5" icon="plus">{{ $actionLabel }}</x-button>
    @endif
</div>
