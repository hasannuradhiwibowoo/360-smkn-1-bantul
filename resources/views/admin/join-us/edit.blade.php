@extends('layouts.admin')

@section('title', 'Konten Join Us | Admin SMK Negeri 1 Bantul')
@section('page-title', 'Konten Join Us')
@section('page-subtitle', 'Ubah teks yang tampil di halaman publik Join Us (PPDB).')

@section('content')

    <form method="POST" action="{{ route('admin.join-us.update', \App\Http\Controllers\Admin\JoinUsController::RECORD_ID) }}" class="space-y-6">
        @csrf
        @method('PUT')

        @foreach ($groups as $groupKey => $group)
            @php
                $repeat = $group['repeatable'] ?? null;
                $repeatRows = $repeat ? ($repeatables[$repeat] ?? null) : null;
            @endphp

            <div class="card overflow-hidden">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="flex items-center gap-2 text-sm font-bold text-ink">
                        <x-icon name="pencil" class="h-4 w-4 text-brand-600" />
                        <span>{{ $group['title'] }}</span>
                    </h2>
                </div>

                @if (count($group['fields']))
                    <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2">
                        @foreach ($group['fields'] as $field)
                            @include('admin.join-us.partials.field', [
                                'field' => $field,
                                'value' => $values[$field] ?? '',
                                'label' => $labels[$field] ?? $field,
                                'longFields' => $longFields,
                                'urlFields' => $urlFields,
                            ])
                        @endforeach
                    </div>
                @endif

                {{--
                    Field berulang (kartu keunggulan, langkah alur, tanya jawab).
                    Setiap baris memakai key berindeks, mis. benefit_0_title,
                    sehingga controller menyimpannya sebagai satu baris setting
                    sendiri tanpa perlu penanganan khusus.
                --}}
                @if ($repeatRows)
                    <div class="space-y-5 border-t border-slate-100 p-5">
                        @for ($index = 0; $index < $repeatRows['count']; $index++)
                            <fieldset class="rounded-xl border border-slate-200 p-4">
                                <legend class="px-1.5 text-xs font-bold uppercase tracking-wide text-ink-muted">
                                    {{ $repeatRows['label'] }} {{ $index + 1 }}
                                </legend>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    @foreach ($repeatRows['fields'] as $field => $fieldLabel)
                                        @php $key = "{$repeat}_{$index}_{$field}"; @endphp

                                        @include('admin.join-us.partials.field', [
                                            'field' => $key,
                                            'value' => $values[$key] ?? '',
                                            'label' => $fieldLabel,
                                            'longFields' => $longFields,
                                            'urlFields' => $urlFields,
                                        ])
                                    @endforeach
                                </div>
                            </fieldset>
                        @endfor
                    </div>
                @endif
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
