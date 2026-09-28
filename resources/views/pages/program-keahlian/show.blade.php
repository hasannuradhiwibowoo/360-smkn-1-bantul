@extends('layouts.app')

@section('title', $program['name'].' | SMK Negeri 1 Bantul')
@section('meta_description', 'Materi yang dipelajari pada program keahlian '.$program['name'].' di SMK Negeri 1 Bantul.')
@section('canonical', route('program-keahlian.show', $program['slug']))

@section('content')

    <x-page-hero :title="$program['name']"
                 eyebrow="Program Keahlian"
                 subtitle="Materi yang dipelajari"
                 :items="['Program Keahlian' => route('program-keahlian.index'), $program['name'] => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">
            <div class="mx-auto max-w-3xl">
                <div class="flex items-baseline justify-between gap-4 border-b border-slate-200 pb-3">
                    <h2 class="text-lg font-bold tracking-tight text-ink sm:text-xl">
                        Materi yang Dipelajari
                    </h2>
                    <span class="shrink-0 text-xs text-ink-subtle tabular-nums">
                        {{ count($program['materials']) }} materi
                    </span>
                </div>

                <ol class="mt-1 divide-y divide-slate-100">
                    @foreach($program['materials'] as $index => $material)
                        <li class="reveal flex items-start gap-4 py-3.5" data-reveal>
                            <span class="mt-px flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-brand-50 text-xs font-bold text-brand-800 tabular-nums">
                                {{ $index + 1 }}
                            </span>
                            <span class="text-sm leading-relaxed text-ink sm:text-[0.9375rem]">
                                {{ $material }}
                            </span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

@endsection
