@extends('layouts.app')

@section('title', 'Program Keahlian | SMK Negeri 1 Bantul')
@section('meta_description', 'Delapan program keahlian di SMK Negeri 1 Bantul: Akuntansi, Layanan Perbankan Syariah, Manajemen Perkantoran, Bisnis Digital, Bisnis Ritel, Rekayasa Perangkat Lunak, Teknik Komputer dan Jaringan, dan Desain Komunikasi Visual.')

@section('content')

    <x-page-hero title="Program Keahlian"
                 eyebrow="Program Studi"
                 subtitle="Delapan program keahlian untuk menentukan masa depan karier siswa"
                 :items="['Program Keahlian' => null]" />

    <section class="bg-surface-muted py-10 lg:py-14">
        <div class="container-page">
            <div class="grid gap-px overflow-hidden rounded-xl border border-slate-200 bg-slate-200 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($programs as $program)
                    <article class="reveal group relative flex flex-col bg-white p-5 transition-colors duration-300 hover:bg-brand-50/40" data-reveal>
                        <div class="flex items-center justify-between gap-3">
                            <span class="inline-flex items-center rounded-md bg-brand-50 px-2 py-1 text-xs font-bold tracking-wide text-brand-800">
                                {{ $program['short_name'] }}
                            </span>
                            <span class="text-xs text-ink-subtle tabular-nums">
                                {{ count($program['materials']) }} materi
                            </span>
                        </div>

                        <h2 class="mt-3 text-[0.9375rem] font-semibold leading-snug text-ink">
                            <a href="{{ route('program-keahlian.show', $program['slug']) }}"
                               class="transition after:absolute after:inset-0 hover:text-brand-700">
                                {{ $program['name'] }}
                            </a>
                        </h2>

                        <span class="mt-auto inline-flex items-center gap-1.5 pt-4 text-xs font-semibold text-brand-700 transition-all group-hover:gap-2.5">
                            Lihat materi
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

@endsection
