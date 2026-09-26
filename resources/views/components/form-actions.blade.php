@props(['backUrl', 'submitLabel' => 'Simpan', 'options' => []])

<div class="sticky bottom-0 -mx-4 border-t border-slate-200 bg-white/95 px-4 py-4 backdrop-blur sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2">
            @foreach ($options as $option)
                <button type="submit" name="action" value="{{ $option['value'] }}" class="btn {{ $option['class'] }} btn-sm">
                    <x-icon :name="$option['icon']" class="h-4 w-4" />
                    <span>{{ $option['label'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ $backUrl }}" class="btn btn-ghost btn-sm">Batal</a>
            <button type="submit" class="btn btn-primary btn-sm">
                <x-icon name="check-circle" class="h-4 w-4" />
                <span>{{ $submitLabel }}</span>
            </button>
        </div>
    </div>
</div>
