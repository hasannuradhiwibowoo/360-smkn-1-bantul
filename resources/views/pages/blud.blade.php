@extends('layouts.app')

@section('title', 'BLUD | SMK Negeri 1 Bantul')
@section('meta_description', 'Informasi BLUD SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="BLUD"
                 eyebrow="Informasi"
                 :items="['BLUD' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">
            <div class="max-w-3xl">
                <h2 class="text-xl font-bold tracking-tight text-ink">Unit BLUD yang Diajukan</h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                    BLUD (Badan Layanan Umum Daerah) adalah pola pengelolaan layanan milik pemerintah daerah yang memberi fleksibilitas agar pelayanan kepada masyarakat dapat berjalan lebih baik, dengan pengelolaan yang sehat dan berorientasi pada peningkatan layanan.
                </p>
                <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                    Di sekolah, pola ini dapat mendukung pengelolaan unit usaha dan layanan produktif sebagai ruang praktik nyata bagi siswa sekaligus layanan bagi masyarakat. BLUD SMKN 1 Bantul direncanakan mulai berjalan pada 2028.
                </p>
                <p class="mt-4 rounded-lg border border-brand-200 bg-brand-50 p-4 text-sm leading-relaxed text-ink">
                    <strong>Catatan:</strong> Unit-unit di bawah ini merupakan usulan yang diajukan untuk BLUD SMKN 1 Bantul, bukan daftar unit BLUD yang sudah berjalan.
                </p>
            </div>

            <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($businessUnits as $unit)
                    <article class="flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:border-brand-200 hover:shadow-sm">
                        <div class="aspect-16/9 overflow-hidden bg-slate-100">
                            <img src="{{ asset($unit['image']) }}"
                                 alt="{{ $unit['image_alt'] }}"
                                 loading="lazy"
                                 class="h-full w-full object-cover">
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <h2 class="text-lg font-semibold leading-snug text-ink">{{ $unit['name'] }}</h2>
                            @if($unit['program'])
                                <p class="mt-2 text-xs font-semibold text-brand-800">Dikelola oleh {{ $unit['program'] }}</p>
                            @endif
                            <p class="mt-3 text-sm leading-relaxed text-ink-muted">{{ $unit['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

@endsection
