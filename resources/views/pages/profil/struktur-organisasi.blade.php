@extends('layouts.app')

@section('title', 'Struktur Organisasi | SMK Negeri 1 Bantul')
@section('meta_description', 'Struktur organisasi SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="Struktur Organisasi"
                 eyebrow="Profil Sekolah"
                 subtitle="Peta jabatan dan hubungan kerja SMK Negeri 1 Bantul"
                 :items="['Profil Sekolah' => null, 'Struktur Organisasi' => null]" />

    <section class="bg-surface-muted py-14 lg:py-20">
        <div class="container-page">
            <x-empty-state class="mx-auto max-w-3xl" icon="users"
                          message="Struktur organisasi akan ditampilkan di sini."
                          hint="Data struktur organisasi belum tersedia. Bagian ini siap diisi melalui kode sumber." />
        </div>
    </section>

@endsection
