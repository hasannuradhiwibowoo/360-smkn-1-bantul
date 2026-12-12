@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan (404) | SMK Negeri 1 Bantul')
@section('meta_description', 'Halaman yang Anda cari tidak ditemukan di SMK Negeri 1 Bantul.')
@section('robots', 'noindex, nofollow')

@section('content')

    <section class="flex min-h-[60vh] items-center bg-white py-16">
        <div class="container-page text-center">
            <p class="text-5xl font-bold tracking-tight text-brand-200 sm:text-7xl">404</p>

            <h1 class="mt-3 text-balance text-xl font-bold tracking-tight text-ink sm:text-2xl">
                Halaman Tidak Ditemukan
            </h1>
            <p class="mx-auto mt-2 max-w-md text-pretty text-sm leading-relaxed text-ink-muted">
                Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.
            </p>

            <div class="mt-6 flex flex-wrap justify-center gap-2.5">
                <a href="{{ route('beranda') }}" class="btn btn-primary btn-md">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    <span>Kembali ke Beranda</span>
                </a>
                <a href="{{ route('school-map') }}" class="btn btn-outline btn-md">
                    <x-icon name="map-pin" class="h-4 w-4" />
                    <span>Jelajahi Tur 360°</span>
                </a>
            </div>
        </div>
    </section>

@endsection
