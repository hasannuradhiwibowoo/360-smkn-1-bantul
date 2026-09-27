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
            <div class="reveal mx-auto max-w-4xl" data-reveal>
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-3 shadow-card sm:p-5">
                    <img src="{{ asset('gambar/strukturorganisasi.png') }}"
                         alt="Struktur Organisasi SMK Negeri 1 Bantul"
                         loading="lazy" decoding="async"
                         class="mx-auto h-auto w-full object-contain">
                </div>
            </div>
        </div>
    </section>

@endsection
