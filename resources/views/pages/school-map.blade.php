@extends('layouts.app')

@section('title', 'School Map | SMK Negeri 1 Bantul')
@section('meta_description', 'Peta sekolah SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="School Map"
                 eyebrow="Navigasi"
                 subtitle="Peta dan lokasi SMK Negeri 1 Bantul"
                 :items="['School Map' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">
            <x-empty-state class="mx-auto max-w-3xl" icon="map"
                          message="Halaman School Map sedang disiapkan."
                          hint="Peta dan informasi bangunan sekolah akan ditampilkan di halaman ini." />
        </div>
    </section>

@endsection
