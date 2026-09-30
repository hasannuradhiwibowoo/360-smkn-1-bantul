@extends('layouts.admin')

@section('title', 'Konten Join Us | Admin SMK Negeri 1 Bantul')
@section('page-title', 'Konten Join Us')
@section('page-subtitle', 'Ubah teks yang tampil di halaman publik Join Us (PPDB).')

@section('content')

    @push('head')
        {{-- Dipakai dropdown ikon pada kartu keunggulan: pratinjaunya perlu
             stylesheet Font Awesome, yang tidak dimuat layout admin. --}}
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    @endpush

    {{--
        Bilah lompatan antar bagian.

        Formulir ini merender 85 isian dalam 9 bagian pada satu halaman
        panjang, jadi tanpa ini staf harus menggulir sambil menebak di mana
        sebuah bagian berada. Dipakai anchor biasa, bukan tab: tab akan
        menyembunyikan 8 dari 9 bagian dari halaman, padahal seluruh field
        harus tetap ter-render (lihat AdminJoinUsTest, yang memastikan setiap
        key yang disimpan controller punya inputnya di halaman ini).

        `sticky top-16` menempel tepat di bawah topbar yang juga sticky dan
        setinggi h-16. Tiap bagian diberi `scroll-mt-32` — lebih besar daripada
        tinggi topbar saja, karena bilah ini ikut menutupi bagian atas layar
        saat menggulir.
    --}}
    <nav class="sticky top-16 z-20 -mx-1 mb-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white/95 px-2 py-2 backdrop-blur"
         aria-label="Lompat ke bagian">
        <ul class="flex items-center gap-1">
            @foreach ($groups as $groupKey => $group)
                <li>
                    <a href="#grup-{{ $groupKey }}"
                       class="inline-flex whitespace-nowrap rounded-lg px-3 py-1.5 text-xs font-medium text-ink-muted transition-colors hover:bg-brand-50 hover:text-brand-800">
                        {{ $group['title'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    <form method="POST" action="{{ route('admin.join-us.update', \App\Http\Controllers\Admin\JoinUsController::RECORD_ID) }}" class="space-y-6">
        @csrf
        @method('PUT')

        @foreach ($groups as $groupKey => $group)
            @php
                $repeat = $group['repeatable'] ?? null;
                $repeatRows = $repeat ? ($repeatables[$repeat] ?? null) : null;
            @endphp

            <div class="card overflow-hidden scroll-mt-32" id="grup-{{ $groupKey }}">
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
                                'help' => $help[$field] ?? '',
                                'isIcon' => false,
                                'overridden' => $overridden,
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
                                            'help' => $repeatHelp[$field] ?? '',
                                            'isIcon' => $field === 'icon',
                                            'overridden' => $overridden,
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

        {{--
            Bilah simpan menempel di dasar layar selama formulir digulir.
            Formulir ini punya 85 isian, jadi tanpa ini staf harus menggulir
            belasan layar ke bawah hanya untuk menyimpan satu perubahan di
            bagian "Hero". Komponen yang sama sudah dipakai formulir
            Jurusan/Guru/Organisasi supaya perilakunya seragam.
        --}}
        <x-form-actions
            :back-url="route('admin.dashboard')"
            submit-label="Simpan Perubahan" />
    </form>

    {{--
        Formulir "kembalikan ke bawaan", satu per field yang sudah diubah.

        Diletakkan DI LUAR formulir utama karena HTML tidak mengizinkan <form>
        bersarang: form di dalam form membuat browser menutup form luar lebih
        awal, dan tombolnya berubah menjadi tombol simpan seluruh halaman.
        Tombol di dalam formulir utama mengait ke sini lewat atribut
        form="reset-{key}". Hanya field yang sudah diubah yang dibuatkan
        formulirnya, jadi halaman yang belum pernah disunting tidak menambah
        satu pun elemen.
    --}}
    @foreach ($overridden as $key)
        <form id="reset-{{ $key }}" method="POST" class="hidden"
              action="{{ route('admin.join-us.reset-field', [\App\Http\Controllers\Admin\JoinUsController::RECORD_ID, $key]) }}"
              data-confirm
              data-confirm-title="Kembalikan ke nilai bawaan?"
              data-confirm-message="Isian ini kembali ke teks bawaan. Perubahan pada isian lain tidak terpengaruh."
              data-confirm-label="Ya, Kembalikan">
            @csrf
            @method('DELETE')
        </form>
    @endforeach

@endsection
