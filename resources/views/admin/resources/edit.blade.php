@extends('layouts.admin')

@section('title', 'Ubah '.$controller->singular().' | Admin SMK Negeri 1 Bantul')
@section('page-title', 'Ubah '.$controller->singular())
@section('page-subtitle', $controller->describe($record))

@section('content')

    @php $hasIconField = collect($controller->fields())->contains(fn ($f) => $f->isIcon()); @endphp
    @if ($hasIconField)
        {{-- Hanya formulir yang punya field ikon yang memuat stylesheet ini,
             supaya halaman admin lain tidak menanggung unduhan tambahan. --}}
        @push('head')
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
        @endpush
    @endif

    <form method="POST" action="{{ route($controller->indexRoute().'.update', [$record->getRouteKey(), ...$controller->extraRouteParameters()]) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="card overflow-hidden">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="flex items-center gap-2 text-sm font-bold text-ink">
                    <x-icon name="document-text" class="h-4 w-4 text-brand-600" />
                    <span>Informasi {{ $controller->singular() }}</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 lg:grid-cols-12">
                @foreach ($controller->fields() as $field)
                    <x-resource-field :field="$field" :form="$form" :record="$record" :options="$controller->optionsFor($field)" />
                @endforeach
            </div>
        </div>

        <x-form-actions
            :back-url="route($controller->indexRoute().'.index', $controller->extraRouteParameters())"
            submit-label="Perbarui {{ $controller->singular() }}"
            :options="$controller->submitOptions()" />
    </form>
@endsection
