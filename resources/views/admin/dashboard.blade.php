@extends('layouts.admin')

@section('title', 'Dashboard | Admin SMK Negeri 1 Bantul')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan konten yang dikelola melalui admin')

@section('content')

    {{-- Kartu statistik --}}
    <div class="grid grid-cols-3 gap-4">
        @foreach ($counts as $stat)
            <a href="{{ route($stat['route']) }}"
               class="card card-hover group p-4 sm:p-5">
                <div class="flex items-start justify-between gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl
                                 {{ match ($stat['tone']) {
                                     'brand' => 'bg-brand-50 text-brand-700',
                                     'amber' => 'bg-amber-50 text-amber-600',
                                     'emerald' => 'bg-emerald-50 text-emerald-600',
                                     'violet' => 'bg-violet-50 text-violet-600',
                                     'sky' => 'bg-sky-50 text-sky-600',
                                     default => 'bg-slate-100 text-slate-600',
                                 } }}">
                        <x-icon :name="$stat['icon']" class="h-5 w-5" />
                    </span>
                    <x-icon name="arrow-up-right"
                             class="h-4 w-4 shrink-0 text-ink-subtle opacity-0 transition-opacity group-hover:opacity-100" />
                </div>

                <p class="mt-4 font-mono text-2xl font-black tracking-tight text-ink tabular-nums sm:text-3xl">
                    {{ number_format($stat['value']) }}
                </p>
                <p class="mt-1 text-xs leading-relaxed text-ink-muted">{{ $stat['label'] }}</p>
            </a>
        @endforeach
    </div>

    {{--
        Pintasan isi halaman Join Us.

        Dashboard adalah halaman pertama yang dibuka staf, dan sebelumnya tidak
        ada satu pun jalan dari sini menuju konten Join Us — padahal itu bagian
        yang paling sering diubah menjelang masa pendaftaran.
    --}}
    <div class="mt-6">
        <h2 class="mb-3 flex items-center gap-2 text-sm font-bold text-ink">
            <x-icon name="user" class="h-4 w-4 text-brand-600" />
            <span>Kelola Halaman Join Us</span>
        </h2>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($joinUsShortcuts as $shortcut)
                <a href="{{ route($shortcut['route']) }}"
                   class="card card-hover group flex items-start gap-3 p-4 sm:p-5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                        <x-icon :name="$shortcut['icon']" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="flex items-center gap-1.5 text-sm font-semibold text-ink">
                            {{ $shortcut['label'] }}
                            <x-icon name="arrow-up-right"
                                     class="h-3.5 w-3.5 shrink-0 text-ink-subtle opacity-0 transition-opacity group-hover:opacity-100" />
                        </span>
                        <span class="mt-1 block text-xs leading-relaxed text-ink-muted">{{ $shortcut['description'] }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">

        {{-- Berita terbaru --}}
        <div class="lg:col-span-2">
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-ink">
                        <x-icon name="document-text" class="h-4 w-4 text-brand-600" />
                        <span>Berita Terbaru</span>
                    </h2>
                    <a href="{{ route('admin.news.index') }}" class="text-xs font-semibold text-brand-700 transition hover:text-brand-800">
                        Kelola
                    </a>
                </div>

                @if ($latestNews->isEmpty())
                    <div class="px-5 py-12 text-center">
                        <x-icon name="document-text" class="mx-auto h-10 w-10 text-ink-subtle/40" />
                        <p class="mt-3 text-sm text-ink-muted">Belum ada berita.</p>
                        <a href="{{ route('admin.news.create') }}" class="btn btn-primary btn-sm mt-4">
                            <x-icon name="plus" class="h-4 w-4" />
                            <span>Tambah Berita</span>
                        </a>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($latestNews as $item)
                            <li class="flex items-center gap-4 px-5 py-3.5 transition-colors hover:bg-slate-50/60">
                                <div class="min-w-0 flex-1">
                                    <a href="{{ route('admin.news.edit', $item->id) }}"
                                       class="block truncate text-sm font-semibold text-ink transition hover:text-brand-800">
                                        {{ $item->title }}
                                    </a>
                                    <p class="mt-0.5 truncate text-xs text-ink-subtle">
                                        @if ($item->location)
                                            {{ $item->location }} &middot;
                                        @endif
                                        {{ $item->created_at->translatedFormat('d M Y') }}
                                    </p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        {{-- Sidebar kanan --}}
        <div class="space-y-6">

            {{-- Prestasi terbaru --}}
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-ink">
                        <x-icon name="trophy" class="h-4 w-4 text-amber-500" />
                        <span>Prestasi Terbaru</span>
                    </h2>
                    <a href="{{ route('admin.achievements.index') }}" class="text-xs font-semibold text-brand-700 transition hover:text-brand-800">
                        Kelola
                    </a>
                </div>

                @if ($latestAchievements->isEmpty())
                    <p class="px-5 py-8 text-center text-sm text-ink-subtle">Belum ada prestasi.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($latestAchievements as $item)
                            <li class="px-5 py-3">
                                <a href="{{ route('admin.achievements.edit', $item->id) }}"
                                   class="block truncate text-sm font-medium text-ink transition hover:text-brand-800">
                                    {{ $item->competition_name }}
                                </a>
                                <p class="mt-0.5 truncate text-xs text-ink-subtle">
                                    {{ $item->student_name }} &middot; {{ $item->level }}
                                    &middot; {{ $item->date?->translatedFormat('d M Y') }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Berkas terbaru --}}
            <div class="card overflow-hidden">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-ink">
                        <x-icon name="download" class="h-4 w-4 text-emerald-600" />
                        <span>Berkas Terbaru</span>
                    </h2>
                    <a href="{{ route('admin.downloads.index') }}" class="text-xs font-semibold text-brand-700 transition hover:text-brand-800">
                        Kelola
                    </a>
                </div>

                @if ($latestDownloads->isEmpty())
                    <p class="px-5 py-8 text-center text-sm text-ink-subtle">Belum ada berkas.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($latestDownloads as $item)
                            <li class="px-5 py-3">
                                <a href="{{ route('admin.downloads.edit', $item->id) }}"
                                   class="block truncate text-sm font-medium text-ink transition hover:text-brand-800">
                                    {{ $item->title }}
                                </a>
                                <p class="mt-0.5 truncate text-xs text-ink-subtle">
                                    {{ $item->category ?? 'Tanpa kategori' }}
                                    @if ($item->uploaded_at)
                                        &middot; {{ $item->uploaded_at->translatedFormat('d M Y') }}
                                    @endif
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Aktivitas login --}}
            <div class="card overflow-hidden">
                <div class="flex items-center gap-2 border-b border-slate-100 px-5 py-4">
                    <x-icon name="users" class="h-4 w-4 text-brand-600" />
                    <h2 class="text-sm font-bold text-ink">Aktivitas Pengguna</h2>
                </div>

                <ul class="divide-y divide-slate-100">
                    @foreach ($recentUsers as $item)
                        <li class="flex items-center gap-3 px-5 py-3">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-ink">{{ $item->name }}</p>
                                <p class="truncate text-xs text-ink-subtle">
                                    {{ $item->email }}
                                </p>
                            </div>
                            <div class="shrink-0 text-right">
                                <x-role-badge :role="$item->role" />
                                <p class="mt-0.5 text-[0.6875rem] text-ink-subtle">
                                    {{ $item->last_login_at?->diffForHumans() ?? 'Belum pernah' }}
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection
