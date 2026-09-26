@extends('layouts.app')

@section('title', 'Sejarah Sekolah | SMK Negeri 1 Bantul')
@section('meta_description', 'Sejarah berdirinya dan perkembangan SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="{{ $history['title'] }}"
                 eyebrow="Profil Sekolah"
                 :subtitle="$history['subtitle']"
                 :items="['Profil Sekolah' => null, 'Sejarah' => null]" />

    <section class="bg-white py-14 lg:py-20">
        <div class="container-page">
            <div class="prose-school reveal mx-auto max-w-3xl space-y-5" data-reveal>
                @foreach($history['paragraphs'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </section>

@endsection
