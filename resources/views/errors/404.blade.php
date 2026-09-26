@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan (404) | SMK Negeri 1 Bantul')
@section('meta_description', 'Halaman yang Anda cari tidak ditemukan di SMK Negeri 1 Bantul.')

@section('content')

    <section class="flex min-h-[70vh] items-center bg-white py-20">
        <div class="container-page text-center">
            <p class="font-mono text-6xl font-black tracking-tight text-brand-100 sm:text-8xl">404</p>

            <h1 class="mt-4 text-balance text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                Halaman Tidak Ditemukan
            </h1>
            <p class="mx-auto mt-3 max-w-md text-pretty text-sm leading-relaxed text-ink-muted">
                Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('beranda') }}" class="btn btn-primary btn-md">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    <span>Kembali ke Beranda</span>
                </a>
                <a href="{{ route('kontak') }}" class="btn btn-outline btn-md">
                    <x-icon name="phone" class="h-4 w-4" />
                    <span>Hubungi Kami</span>
                </a>
            </div>
        </div>
    </section>

@endsection
