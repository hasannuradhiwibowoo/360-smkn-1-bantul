@extends('layouts.app')

@section('title', 'Ekstrakurikuler | SMK Negeri 1 Bantul')
@section('meta_description', 'Kegiatan ekstrakurikuler SMK Negeri 1 Bantul untuk mengembangkan bakat, minat, dan keterampilan siswa di luar kelas.')

@section('content')

    <x-page-hero title="Ekstrakurikuler"
                 eyebrow="Lainnya"
                 subtitle="Wadah pengembangan bakat dan keterampilan siswa di luar pembelajaran kelas"
                 :items="['Lainnya' => null, 'Ekstrakurikuler' => null]" />

    <section class="bg-white py-14 lg:py-20">
        <div class="container-page">
            <div class="mx-auto max-w-3xl">
                <h2 class="text-xl font-bold tracking-tight text-ink sm:text-2xl">
                    Daftar Ekstrakurikuler
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                    {{ count($extracurriculars) }} kegiatan ekstrakurikuler yang tersedia di SMK Negeri 1 Bantul.
                </p>

                <ol class="mt-8 grid gap-3 sm:grid-cols-2">
                    @foreach($extracurriculars as $index => $item)
                        <li class="reveal flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-card" data-reveal>
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-sm font-bold text-brand-700 tabular-nums">
                                {{ $index + 1 }}
                            </span>
                            <span class="text-sm font-semibold text-ink sm:text-base">{{ $item }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

@endsection
