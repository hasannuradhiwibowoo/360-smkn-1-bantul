@extends('layouts.app')

@section('title', 'Sejarah Sekolah | SMK Negeri 1 Bantul')
@section('meta_description', 'Sejarah berdirinya dan perkembangan SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="{{ $history['title'] }}"
                 eyebrow="Profil Sekolah"
                 :subtitle="$history['subtitle']"
                 :items="['Profil Sekolah' => null, 'Sejarah' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">
            <article class="reveal mx-auto max-w-3xl" data-reveal>
                <div class="space-y-5 border-l-2 border-brand-100 pl-5 sm:pl-6">
                    @foreach($history['paragraphs'] as $index => $paragraph)
                        <p class="text-[0.9375rem] leading-[1.75] text-ink-muted {{ $index === 0 ? 'text-ink' : '' }}">
                            {{ $paragraph }}
                        </p>
                    @endforeach
                </div>
            </article>
        </div>
    </section>

@endsection
