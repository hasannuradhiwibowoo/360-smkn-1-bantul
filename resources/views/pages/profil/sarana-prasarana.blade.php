@extends('layouts.app')

@section('title', 'Sarana & Prasarana | SMK Negeri 1 Bantul')
@section('meta_description', 'Sarana dan prasarana pendukung pembelajaran SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="Sarana & Prasarana"
                 eyebrow="Profil Sekolah"
                 subtitle="Fasilitas pendukung kegiatan belajar dan mengajar"
                 :items="['Profil Sekolah' => null, 'Sarana Prasarana' => null]" />

    <section class="bg-white py-14 lg:py-20">
        <div class="container-page">
            <x-empty-state class="mx-auto max-w-3xl" icon="building"
                          message="Data sarana dan prasarana akan ditampilkan di sini."
                          hint="Data fasilitas sekolah belum tersedia. Bagian ini siap diisi melalui kode sumber." />
        </div>
    </section>

@endsection
