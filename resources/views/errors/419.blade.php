@extends('layouts.app')

@section('title', 'Sesi Kedaluwarsa (419) | SMK Negeri 1 Bantul')
@section('meta_description', 'Sesi Anda telah kedaluwarsa. Silakan muat ulang halaman.')

@section('content')

    <section class="flex min-h-[70vh] items-center bg-white py-20">
        <div class="container-page text-center">
            <p class="font-mono text-6xl font-black tracking-tight text-brand-100 sm:text-8xl">419</p>

            <h1 class="mt-4 text-balance text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                Sesi Kedaluwarsa
            </h1>
            <p class="mx-auto mt-3 max-w-md text-pretty text-sm leading-relaxed text-ink-muted">
                Halaman sudah terlalu lama terbuka. Muat ulang untuk melanjutkan.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('beranda') }}" class="btn btn-primary btn-md">
                    <x-icon name="rotate" class="h-4 w-4" />
                    <span>Muat Ulang</span>
                </a>
            </div>
        </div>
    </section>

@endsection
