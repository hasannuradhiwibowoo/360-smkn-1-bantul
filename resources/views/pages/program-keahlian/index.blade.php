@extends('layouts.app')

@section('title', 'Program Keahlian | SMK Negeri 1 Bantul')
@section('meta_description', 'Delapan program keahlian di SMK Negeri 1 Bantul: Akuntansi, Layanan Perbankan Syariah, Manajemen Perkantoran, Bisnis Digital, Bisnis Ritel, Rekayasa Perangkat Lunak, Teknik Komputer dan Jaringan, dan Desain Komunikasi Visual.')

@section('content')

    <x-page-hero title="Program Keahlian"
                 eyebrow="Program Studi"
                 subtitle="Delapan program keahlian untuk menentukan masa depan karier siswa"
                 :items="['Program Keahlian' => null]" />

    <section class="bg-surface-muted py-14 lg:py-20">
        <div class="container-page">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($programs as $program)
                    <article class="reveal group card card-hover relative flex flex-col overflow-hidden" data-reveal>
                        <span class="absolute inset-x-0 top-0 h-1"
                              style="background-color: {{ $program['accent_color'] }}"
                              aria-hidden="true"></span>

                        <div class="flex flex-1 flex-col p-6">
                            <span class="flex h-14 w-14 items-center justify-center rounded-xl text-lg font-black text-white"
                                  style="background-color: {{ $program['accent_color'] }}">
                                {{ $program['short_name'] }}
                            </span>

                            <h2 class="mt-4 text-balance text-base font-bold leading-snug text-ink sm:text-lg">
                                <a href="{{ route('program-keahlian.show', $program['slug']) }}"
                                   class="transition after:absolute after:inset-0 hover:text-brand-700">
                                    {{ $program['name'] }}
                                </a>
                            </h2>

                            <p class="mt-2.5 text-sm leading-relaxed text-ink-muted">
                                {{ count($program['materials']) }} materi utama yang dipelajari
                            </p>

                            <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 transition group-hover:gap-2.5">
                                Lihat materi
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

@endsection
