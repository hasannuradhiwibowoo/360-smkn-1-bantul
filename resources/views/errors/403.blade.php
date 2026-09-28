@extends('layouts.app')

@section('title', 'Akses Ditolak (403) | SMK Negeri 1 Bantul')
@section('meta_description', 'Anda tidak memiliki izin untuk mengakses halaman ini.')

@section('content')

    <section class="flex min-h-[60vh] items-center bg-white py-16">
        <div class="container-page text-center">
            <p class="text-5xl font-bold tracking-tight text-brand-200 sm:text-7xl">403</p>

            <h1 class="mt-3 text-balance text-xl font-bold tracking-tight text-ink sm:text-2xl">
                Akses Ditolak
            </h1>
            <p class="mx-auto mt-2 max-w-md text-pretty text-sm leading-relaxed text-ink-muted">
                Anda tidak memiliki izin untuk membuka halaman ini.
            </p>

            <div class="mt-6 flex flex-wrap justify-center gap-2.5">
                <a href="{{ route('beranda') }}" class="btn btn-primary btn-md">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </section>

@endsection
