@extends('layouts.app')

@section('title', 'Kesalahan Server (500) | SMK Negeri 1 Bantul')
@section('meta_description', 'Terjadi kesalahan pada server. Silakan coba beberapa saat lagi.')

@section('content')

    <section class="flex min-h-[70vh] items-center bg-white py-20">
        <div class="container-page text-center">
            <p class="font-mono text-6xl font-black tracking-tight text-brand-100 sm:text-8xl">500</p>

            <h1 class="mt-4 text-balance text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                Terjadi Kesalahan
            </h1>
            <p class="mx-auto mt-3 max-w-md text-pretty text-sm leading-relaxed text-ink-muted">
                Maaf, terjadi kesalahan pada server kami. Silakan coba beberapa saat lagi.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('beranda') }}" class="btn btn-primary btn-md">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </section>

@endsection
