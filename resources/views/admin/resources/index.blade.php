@extends('layouts.admin')

@section('title', $controller->plural().' | Admin SMK Negeri 1 Bantul')
@section('page-title', $controller->plural())
@section('page-subtitle', 'Total '.number_format($items->total()).' data')

@section('content')

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route($controller->indexRoute().'.index', $controller->extraRouteParameters()) }}" class="flex flex-1 items-center gap-2 sm:max-w-md">
            @if ($sort)
                <input type="hidden" name="sort" value="{{ $sort }}">
                <input type="hidden" name="dir" value="{{ $direction }}">
            @endif

            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                    <x-icon name="search" class="h-4 w-4 text-ink-subtle" />
                </span>
                <input type="search" name="q" value="{{ $search }}"
                       placeholder="Cari {{ strtolower($controller->singular()) }}..."
                       class="form-input pl-9">
            </div>

            <button type="submit" class="btn btn-outline btn-sm">Cari</button>

            @if ($search)
                <a href="{{ route($controller->indexRoute().'.index', $controller->extraRouteParameters()) }}" class="btn btn-ghost btn-sm">Reset</a>
            @endif
        </form>

        <a href="{{ route($controller->indexRoute().'.create', $controller->extraRouteParameters()) }}" class="btn btn-primary btn-sm">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah {{ $controller->singular() }}</span>
        </a>
    </div>

    <div class="card overflow-hidden">

        @if ($items->isEmpty())
            <div class="px-6 py-20 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100">
                    <x-icon name="folder" class="h-7 w-7 text-ink-subtle/50" />
                </span>
                <p class="mt-4 text-sm font-semibold text-ink">
                    {{ $search ? 'Tidak ada hasil untuk "'.$search.'"' : 'Belum ada data' }}
                </p>
                <p class="mt-1.5 text-sm text-ink-muted">
                    {{ $search ? 'Coba kata kunci lain atau reset pencarian.' : 'Mulai dengan menambahkan '.strtolower($controller->singular()).' pertama Anda.' }}
                </p>
                @unless ($search)
                    <a href="{{ route($controller->indexRoute().'.create', $controller->extraRouteParameters()) }}" class="btn btn-primary btn-sm mt-5">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Tambah {{ $controller->singular() }}</span>
                    </a>
                @endunless
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold tracking-wide text-ink-subtle uppercase">
                        <tr>
                            <th scope="col" class="w-10 px-4 py-3">#</th>

                            @foreach ($controller->tableFields() as $field)
                                <th scope="col" class="px-4 py-3 whitespace-nowrap">{{ $field->label }}</th>
                            @endforeach

                            <th scope="col" class="px-4 py-3 text-right whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($items as $index => $item)
                            <tr class="transition-colors hover:bg-slate-50/60">
                                <td class="px-4 py-3 font-mono text-xs text-ink-subtle tabular-nums">
                                    {{ $items->firstItem() + $index }}
                                </td>

                                @foreach ($controller->tableFields() as $field)
                                    <td class="px-4 py-3 align-middle">
                                        <x-resource-cell :field="$field" :record="$item" />
                                    </td>
                                @endforeach

                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        @foreach ($controller->rowActions($item) as $action)
                                            <a href="{{ $action['url'] }}"
                                               class="inline-flex h-8 w-8 items-center justify-center rounded-lg transition-colors {{ $action['class'] }}"
                                               title="{{ $action['title'] }}"
                                               @if (($action['target'] ?? false) === 'blank') target="_blank" rel="noopener" @endif>
                                                <x-icon :name="$action['icon']" class="h-4 w-4" />
                                            </a>
                                        @endforeach

                                        <a href="{{ route($controller->indexRoute().'.edit', [$item->getRouteKey(), ...$controller->extraRouteParameters()]) }}"
                                           class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-brand-700 transition-colors hover:bg-brand-100"
                                           title="Ubah">
                                            <x-icon name="pencil" class="h-4 w-4" />
                                        </a>

                                        <form method="POST" class="inline"
                                              action="{{ route($controller->indexRoute().'.destroy', [$item->getRouteKey(), ...$controller->extraRouteParameters()]) }}"
                                              data-confirm
                                              data-confirm-title="Hapus {{ $controller->singular() }}?"
                                              data-confirm-message="Data yang dihapus tidak dapat dikembalikan. Anda tetap bisa membatalkan sebelum konfirmasi."
                                              data-confirm-label="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-600 transition-colors hover:bg-red-100"
                                                    title="Hapus">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($items->hasPages())
                <div class="border-t border-slate-100 px-4 py-3">
                    {{ $items->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
