<div x-data="confirmDialog()" x-cloak>
    <div class="fixed inset-0 z-[60] flex items-center justify-center p-4"
         x-show="open"
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         role="dialog" aria-modal="true" aria-labelledby="confirm-title">

        <div class="absolute inset-0 bg-ink/60 backdrop-blur-sm" @click="cancel()"></div>

        <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-card-hover"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            <div class="flex items-start gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-100">
                    <x-icon name="alert-triangle" class="h-6 w-6 text-red-600" />
                </span>
                <div class="min-w-0">
                    <h2 id="confirm-title" class="text-base font-bold text-ink" x-text="title"></h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-ink-muted" x-text="message"></p>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" @click="cancel()" class="btn btn-outline btn-sm">
                    Batal
                </button>
                <button type="button" @click="confirm()" class="btn btn-danger btn-sm" x-text="confirmLabel"></button>
            </div>
        </div>
    </div>
</div>
