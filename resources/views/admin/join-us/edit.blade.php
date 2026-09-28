@extends('layouts.admin')

@section('title', 'Konten Join Us | Admin SMK Negeri 1 Bantul')
@section('page-title', 'Konten Join Us')
@section('page-subtitle', 'Ubah teks yang tampil di halaman publik Join Us (PPDB).')

@section('content')

    <form method="POST" action="{{ route('admin.join-us.update', \App\Http\Controllers\Admin\JoinUsController::RECORD_ID) }}" class="space-y-6">
        @csrf
        @method('PUT')

        @foreach ($groups as $groupKey => $group)
            <div class="card overflow-hidden">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-ink">
                        <x-icon name="pencil" class="h-4 w-4 text-brand-600" />
                        <span>{{ $group['title'] }}</span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2">
                    @foreach ($group['fields'] as $field)
                        @php
                            $value = $values[$field] ?? '';
                            $isLong = in_array($field, $longFields, true);
                            $isUrl = in_array($field, $urlFields, true);
                            $inputId = 'field-'.$field;
                        @endphp

                        <div class="{{ $isLong ? 'sm:col-span-2' : '' }}">
                            <label for="{{ $inputId }}" class="mb-1.5 block text-sm font-semibold text-ink">
                                {{ $labels[$field] ?? $field }}
                            </label>

                            @if ($isLong)
                                <textarea id="{{ $inputId }}" name="{{ $field }}" rows="3"
                                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-ink focus:border-brand-500 focus:ring-2 focus:ring-brand-200">{{ old($field, $value) }}</textarea>
                            @else
                                <input id="{{ $inputId }}" type="{{ $isUrl ? 'url' : 'text' }}" name="{{ $field }}"
                                       value="{{ old($field, $value) }}"
                                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-ink focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                            @endif

                            @error($field)
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.dashboard') }}"
               class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-ink-muted transition-colors hover:bg-slate-50">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-brand-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-800">
                Simpan Perubahan
            </button>
        </div>
    </form>

@endsection
