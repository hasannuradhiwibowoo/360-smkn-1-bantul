@php
    $user = auth()->user();
    $initials = collect(explode(' ', (string) $user?->name))
        ->filter()
        ->take(2)
        ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="flex h-16 items-center gap-4 px-4 sm:px-6 lg:px-8">

        <button type="button" @click="sidebar = true" class="-ml-1 lg:hidden" aria-label="Buka menu navigasi">
            <x-icon name="menu" class="h-6 w-6 text-ink" />
        </button>

        <div class="min-w-0 flex-1">
            <h1 class="truncate text-sm font-semibold tracking-tight text-ink">@yield('page-title', 'Dashboard')</h1>
            @hasSection('page-subtitle')
                <p class="truncate text-xs text-ink-subtle">@yield('page-subtitle')</p>
            @endif
        </div>

        <a href="{{ route('beranda') }}" target="_blank" rel="noopener"
           class="btn btn-ghost btn-sm hidden sm:inline-flex">
            <x-icon name="globe" class="h-4 w-4" />
            <span>Lihat Situs</span>
        </a>

        {{-- Menu user --}}
        <div x-data="{ open: false }" class="relative">
            <button type="button" @click="open = !open"
                    class="flex items-center gap-2.5 rounded-xl px-2 py-1.5 transition-colors hover:bg-slate-100"
                    aria-haspopup="menu" :aria-expanded="open">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-brand-100 text-xs font-bold text-brand-800">
                    @if ($user?->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->avatar))
                        <img src="{{ $user->avatarUrl() }}" alt="" class="h-full w-full object-cover">
                    @else
                        {{ $initials ?: 'A' }}
                    @endif
                </span>
                <span class="hidden text-left sm:block">
                    <span class="block max-w-32 truncate text-xs font-semibold text-ink">{{ $user?->name }}</span>
                    <span class="block text-[0.6875rem] font-medium tracking-wide text-ink-subtle uppercase">
                        {{ $user?->isAdmin() ? 'Administrator' : 'Editor' }}
                    </span>
                </span>
                <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-ink-subtle" />
            </button>

            <div x-show="open" @click.outside="open = false" x-collapse x-cloak
                 class="absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card-hover"
                 role="menu">
                <div class="border-b border-slate-100 px-4 py-3">
                    <p class="truncate text-sm font-semibold text-ink">{{ $user?->name }}</p>
                    <p class="truncate text-xs text-ink-subtle">{{ $user?->email }}</p>
                </div>

                <a href="{{ route('beranda') }}" target="_blank" rel="noopener"
                   class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-ink-muted transition-colors hover:bg-slate-50 hover:text-ink">
                    <x-icon name="globe" class="h-4 w-4" />
                    <span>Lihat Website</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-2.5 border-t border-slate-100 px-4 py-2.5 text-sm text-red-600 transition-colors hover:bg-red-50">
                        <x-icon name="logout" class="h-4 w-4" />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
