@if (session('success') || session('error') || session('warning') || session('info'))
    <div class="pointer-events-none fixed inset-x-0 top-20 z-50 flex flex-col items-center gap-2 px-4">
        @foreach (['success' => 'check-circle', 'error' => 'x-circle', 'warning' => 'alert-triangle', 'info' => 'info'] as $type => $icon)
            @if (session($type))
                <div role="status"
                     class="pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-2xl border bg-white/95 p-4 shadow-lg backdrop-blur motion-safe:animate-fade-up
                        {{ match ($type) {
                            'success' => 'border-emerald-200',
                            'error' => 'border-red-200',
                            'warning' => 'border-amber-200',
                            default => 'border-brand-200',
                        } }}"
                     x-data="{ show: true }"
                     x-show="show"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2">
                    <span class="mt-0.5 shrink-0 {{ match ($type) {
                            'success' => 'text-emerald-600',
                            'error' => 'text-red-600',
                            'warning' => 'text-amber-600',
                            default => 'text-brand-600',
                        } }}">
                        <x-icon :name="$icon" class="h-5 w-5" />
                    </span>
                    <p class="flex-1 text-sm leading-relaxed font-medium text-ink">{{ session($type) }}</p>
                    <button type="button" @click="show = false" aria-label="Tutup"
                            class="shrink-0 rounded-lg p-1 text-ink-subtle transition hover:bg-black/5 hover:text-ink">
                        <x-icon name="x" class="h-4 w-4" />
                    </button>
                </div>
            @endif
        @endforeach
    </div>
@endif

@if (isset($errors) && $errors->any() && ! request()->routeIs('admin.*'))
    <div class="border-b border-red-200 bg-red-50">
        <div class="container-page py-4">
            <p class="text-sm font-semibold text-red-800">Periksa kembali isian Anda:</p>
            <ul class="mt-1.5 list-disc space-y-0.5 pl-5 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
