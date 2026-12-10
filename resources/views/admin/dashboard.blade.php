@extends('layouts.admin')

@section('title', 'Dashboard | Admin SMK Negeri 1 Bantul')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan aktivitas pengguna')

@section('content')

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
@endsection
