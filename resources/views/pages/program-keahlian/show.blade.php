@extends('layouts.app')

@section('title', $program['name'].' | SMK Negeri 1 Bantul')
@section('meta_description', 'Materi yang dipelajari pada program keahlian '.$program['name'].' di SMK Negeri 1 Bantul.')
@section('canonical', route('program-keahlian.show', $program['slug']))

@section('content')

    <x-page-hero :title="$program['name']"
                 eyebrow="Program Keahlian"
                 subtitle="Materi yang dipelajari"
                 :items="['Program Keahlian' => route('program-keahlian.index'), $program['name'] => null]" />

    <section class="bg-white py-14 lg:py-20">
        <div class="container-page">
            <div class="mx-auto max-w-3xl">
                <h2 class="text-xl font-bold tracking-tight text-ink sm:text-2xl">
                    Materi yang Dipelajari
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                    Tujuh materi utama pada program keahlian {{ $program['name'] }}.
                </p>

                <ol class="mt-8 space-y-3">
                    @foreach($program['materials'] as $index => $material)
                        <li class="reveal flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-card" data-reveal>
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-sm font-bold text-white"
                                  style="background-color: {{ $program['accent_color'] }}">
                                {{ $index + 1 }}
                            </span>
                            <span class="pt-1 text-sm leading-relaxed font-medium text-ink sm:text-base">
                                {{ $material }}
                            </span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

@endsection
