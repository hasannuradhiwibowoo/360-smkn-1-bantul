@extends('layouts.app')

@section('title', 'Ekstrakurikuler | SMK Negeri 1 Bantul')
@section('meta_description', 'Kegiatan ekstrakurikuler SMK Negeri 1 Bantul untuk mengembangkan bakat, minat, dan keterampilan siswa di luar kelas.')

@section('content')

    <x-page-hero title="Ekstrakurikuler"
                 eyebrow="Lainnya"
                 subtitle="Wadah pengembangan bakat dan keterampilan siswa di luar pembelajaran kelas"
                 :items="['Lainnya' => null, 'Ekstrakurikuler' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">
            <div class="max-w-3xl">
                <div class="flex items-baseline justify-between gap-4 border-b border-slate-200 pb-3">
                    <h2 class="text-lg font-bold tracking-tight text-ink sm:text-xl">
                        Daftar Ekstrakurikuler
                    </h2>
                    <span class="shrink-0 text-xs text-ink-subtle tabular-nums">
                        {{ count($extracurriculars) }} kegiatan
                    </span>
                </div>

                <ol class="mt-1 grid divide-y divide-slate-100 sm:grid-cols-2 sm:divide-y-0 sm:gap-x-8">
                    @foreach($extracurriculars as $index => $item)
                        <li class="reveal flex items-center gap-3.5 border-b border-slate-100 py-3" data-reveal>
                            <span class="w-6 shrink-0 text-xs font-semibold text-ink-subtle tabular-nums">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="text-sm font-medium text-ink sm:text-[0.9375rem]">{{ $item }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

@endsection
