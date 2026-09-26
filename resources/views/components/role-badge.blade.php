@props(['role' => null])

@php
    $labels = [
        \App\Models\User::ROLE_ADMIN => 'Administrator',
        \App\Models\User::ROLE_EDITOR => 'Editor',
        \App\Models\User::ROLE_STAFF => 'Staf',
    ];
@endphp

<span @class([
    'badge',
    'bg-brand-100 text-brand-700' => $role === \App\Models\User::ROLE_ADMIN,
    'bg-sky-100 text-sky-700' => $role === \App\Models\User::ROLE_EDITOR,
    'bg-slate-100 text-slate-600' => $role === \App\Models\User::ROLE_STAFF,
    'bg-slate-100 text-slate-600' => ! in_array($role, array_keys($labels), true),
])>{{ $labels[$role] ?? ucfirst((string) $role) }}</span>
