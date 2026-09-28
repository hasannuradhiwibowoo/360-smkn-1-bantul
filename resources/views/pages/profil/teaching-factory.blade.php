@extends('layouts.app')

@section('title', 'Teaching Factory | SMK Negeri 1 Bantul')
@section('meta_description', 'Teaching Factory SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="Teaching Factory"
                 eyebrow="Profil Sekolah"
                 subtitle="Pembelajaran praktik bersama mitra industri"
                 :items="['Profil Sekolah' => null, 'Teaching Factory' => null]" />

    <section class="bg-surface-muted py-10 lg:py-14">
        <div class="container-page">
            <x-empty-state class="mx-auto max-w-3xl" icon="sparkles"
                          message="Data Teaching Factory akan ditampilkan di sini."
                          hint="Data kemitraan Teaching Factory belum tersedia. Bagian ini siap diisi melalui kode sumber." />
        </div>
    </section>

@endsection
