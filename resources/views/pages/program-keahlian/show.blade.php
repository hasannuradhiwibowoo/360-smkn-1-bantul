@extends('layouts.app')

@section('title', $program->name.' | SMK Negeri 1 Bantul')
@section('meta_description', 'Deskripsi, materi yang dipelajari, prospek kerja, dan dokumentasi program keahlian '.$program->name.' di SMK Negeri 1 Bantul.')
@section('canonical', route('program-keahlian.show', $program->slug))

@php
    // Foto dokumentasi dari kolom `gallery`. Kalau jurusan belum punya galeri,
    // pakai foto kartunya supaya kolom kiri tidak kosong.
    $photos = $program->galleryUrls();

    if ($photos === [] && $program->hasImage('image')) {
        $photos = [$program->imageUrl()];
    }
@endphp

@section('content')

    <x-page-hero :title="$program->name"
                 eyebrow="Program Keahlian"
                 :subtitle="$program->description"
                 :items="['Program Keahlian' => route('program-keahlian.index'), $program->name => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">
            <div class="grid gap-8 lg:grid-cols-12 lg:gap-12">

                {{-- KIRI: dokumentasi foto --}}
                <div class="lg:col-span-7">
                    @if($photos !== [])
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                            @foreach($photos as $index => $photo)
                                <figure class="overflow-hidden rounded-xl border border-slate-200 bg-surface-muted {{ $index === 0 ? 'sm:col-span-3' : '' }}">
                                    <img src="{{ $photo }}"
                                         alt="Dokumentasi {{ $program->name }}"
                                         loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                         decoding="async"
                                         class="{{ $index === 0 ? 'aspect-16/9' : 'aspect-4/3' }} w-full object-cover">
                                </figure>
                            @endforeach
                        </div>
                    @else
                        <div class="flex aspect-16/9 items-center justify-center rounded-xl border border-slate-200 bg-surface-muted text-sm text-ink-subtle">
                            Dokumentasi belum tersedia.
                        </div>
                    @endif
                </div>

                {{-- KANAN: teks --}}
                <div class="lg:col-span-5">
                    <h2 class="text-lg font-bold tracking-tight text-ink sm:text-xl">
                        Tentang Jurusan
                    </h2>
                    @if(filled($program->description))
                        <p class="mt-2 text-sm leading-relaxed text-ink-muted sm:text-[0.9375rem]">
                            {{ $program->description }}
                        </p>
                    @endif

                    @if(! empty($program->what_is_learned))
                        <h2 class="mt-8 text-lg font-bold tracking-tight text-ink sm:text-xl">
                            Materi yang Dipelajari
                        </h2>
                        <ul class="mt-3 space-y-2">
                            @foreach($program->what_is_learned as $item)
                                <li class="flex items-start gap-2.5 text-sm leading-relaxed text-ink-muted sm:text-[0.9375rem]">
                                    <span class="mt-[0.4375rem] h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if(! empty($program->career_prospects))
                        <h2 class="mt-8 text-lg font-bold tracking-tight text-ink sm:text-xl">
                            Prospek Kerja
                        </h2>
                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach($program->career_prospects as $career)
                                <span class="inline-flex items-center rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-800">
                                    {{ $career }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

@endsection
