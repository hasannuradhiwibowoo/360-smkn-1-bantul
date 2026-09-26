@props(['field', 'record' => null])

@php
    $value = $record?->getAttribute($field->name);
@endphp

@switch($field->type)
    @case('image')
        @php $url = is_string($value) && $value ? \Illuminate\Support\Facades\Storage::disk('public')->url($value) : null; @endphp
        @if ($url)
            <div class="flex items-center gap-2.5">
                <img src="{{ $url }}" alt="" loading="lazy" class="h-10 w-14 rounded-lg object-cover">
                <span class="truncate font-mono text-xs text-ink-subtle">{{ \Illuminate\Support\Str::afterLast($value, '/') }}</span>
            </div>
        @else
            <span class="text-xs text-ink-subtle">—</span>
        @endif
        @break

    @case('file')
        @php
            $fileValue = is_string($value) ? $value : null;
            $url = $fileValue ? \Illuminate\Support\Facades\Storage::disk('public')->url($fileValue) : null;
            $name = $record?->getAttribute($field->name.'_original')
                ?? ($fileValue ? \Illuminate\Support\Str::afterLast($fileValue, '/') : null);
        @endphp
        @if ($url)
            <a href="{{ $url }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 text-xs font-medium text-brand-700 transition hover:underline">
                <x-icon name="download" class="h-3.5 w-3.5" />
                <span class="max-w-32 truncate">{{ $name }}</span>
            </a>
        @else
            <span class="text-xs text-ink-subtle">—</span>
        @endif
        @break

    @case('checkbox')
        @if ($value)
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                <x-icon name="check-circle" class="h-3.5 w-3.5" />
            </span>
        @else
            <span class="text-xs text-ink-subtle">Tidak</span>
        @endif
        @break

    @case('status')
        <x-status-badge :status="$value" />
        @break

    @case('bool')
        <x-status-badge :status="$value ? 'active' : 'inactive'" />
        @break

    @case('role')
        <x-role-badge :role="$value" />
        @break

    @case('date')
        <span class="whitespace-nowrap text-ink-muted">{{ $value?->format('d M Y') ?? '—' }}</span>
        @break

    @case('datetime')
        <span class="whitespace-nowrap text-ink-muted">{{ $value?->format('d M Y H:i') ?? '—' }}</span>
        @break

    @case('number')
        <span class="font-mono tabular-nums text-ink-muted">{{ $value ?? '—' }}</span>
        @break

    @default
        @php
            $display = is_array($value)
                ? implode(', ', array_map(fn ($item): string => is_scalar($item) ? (string) $item : '', $value))
                : (is_bool($value) ? ($value ? 'Ya' : 'Tidak') : $value);
        @endphp
        <span class="line-clamp-2 max-w-72 text-ink-muted">{{ $display !== null && $display !== '' ? $display : '—' }}</span>
@endswitch
