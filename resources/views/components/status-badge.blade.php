@props(['status' => null])

@php
    $labels = [
        'published' => 'Terbit',
        'draft' => 'Draf',
        'archived' => 'Arsip',
        'active' => 'Aktif',
        'inactive' => 'Nonaktif',
        'pending' => 'Menunggu',
        'rejected' => 'Ditolak',
        'approved' => 'Disetujui',
    ];
@endphp

@if ($status === null || $status === '')
    <span class="badge bg-slate-100 text-slate-600">—</span>
@else
    <span @class([
        'badge',
        'bg-emerald-100 text-emerald-700' => in_array($status, ['published', 'active', 'approved'], true),
        'bg-amber-100 text-amber-700' => in_array($status, ['draft', 'pending'], true),
        'bg-slate-100 text-slate-600' => in_array($status, ['archived', 'inactive'], true),
        'bg-red-100 text-red-700' => $status === 'rejected',
        'bg-brand-100 text-brand-700' => ! in_array($status, ['published', 'active', 'approved', 'draft', 'pending', 'archived', 'inactive', 'rejected'], true),
    ])>{{ $labels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}</span>
@endif
