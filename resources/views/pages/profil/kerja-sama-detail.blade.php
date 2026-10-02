@extends('layouts.app')

@section('title', $partner['name'].' — Kerja Sama SMK Negeri 1 Bantul')
@section('meta_description', 'Informasi mengenai '.$partner['name'].' dan layanan utama mitra kerja sama SMK Negeri 1 Bantul.')
@section('canonical', route('profil.kerja-sama.show', $partner['slug']))
@section('og_title', $partner['name'].' — Kerja Sama SMK Negeri 1 Bantul')

@section('content')

    <article class="bg-white py-8 lg:py-12">
        <div class="container-page">
            <div class="mx-auto max-w-3xl">
                <x-back-button :href="route('profil.kerja-sama')" label="Kembali ke Kerja Sama" />

                <div class="mt-4">
                    <x-breadcrumb :items="['Profil Sekolah' => null, 'Kerja Sama' => route('profil.kerja-sama'), $partner['name'] => null]" />
                </div>

                {{-- ------------------------- IDENTITAS MITRA ------------------------- --}}
                <header class="mt-5 flex flex-col items-start gap-5 rounded-xl border border-slate-200 bg-surface-muted p-5 sm:flex-row sm:items-center sm:p-6">
                    <span class="flex h-24 w-24 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-white p-3 sm:h-28 sm:w-28">
                        <img src="{{ $partner['image'] }}" data-fallback="{{ asset('images/placeholder.svg') }}"
                             alt="Logo {{ $partner['name'] }}{{ filled($partner['fullName']) ? ' — '.$partner['fullName'] : '' }}"
                             loading="eager" decoding="async" width="112" height="112"
                             class="max-h-full w-full object-contain">
                    </span>

                    <div class="min-w-0">
                        <span class="badge bg-brand-50 text-brand-800">{{ $partner['category'] }}</span>

                        <h1 class="mt-2 text-balance text-[1.625rem] leading-tight font-bold tracking-tight text-ink sm:text-[2rem]">
                            {{ $partner['name'] }}
                        </h1>

                        <p class="mt-1.5 text-pretty text-sm leading-relaxed text-ink-muted sm:text-[0.9375rem]">
                            {{ $partner['fullName'] }}
                        </p>
                    </div>
                </header>

                {{-- --------------------------- LAYANAN UTAMA --------------------------- --}}
                <section class="mt-7" aria-labelledby="layanan-utama">
                    <h2 id="layanan-utama" class="text-xs font-semibold tracking-[0.14em] text-ink-subtle uppercase">
                        Layanan Utama
                    </h2>
                    <p class="prose-school mt-2.5">{{ $partner['mainService'] }}</p>
                </section>

                {{-- ------------------------- BENTUK KERJA SAMA ------------------------- --}}
                {{-- Hanya dirender bila datanya tersedia; tidak ada informasi buatan. --}}
                @if(filled($partner['partnershipDescription']))
                    <section class="mt-7 border-t border-slate-200 pt-5" aria-labelledby="bentuk-kerja-sama">
                        <h2 id="bentuk-kerja-sama" class="text-xs font-semibold tracking-[0.14em] text-ink-subtle uppercase">
                            Bentuk Kerja Sama
                        </h2>
                        <p class="prose-school mt-2.5">{{ $partner['partnershipDescription'] }}</p>
                    </section>
                @endif

                {{-- ------------------------- INFORMASI TAMBAHAN ------------------------- --}}
                @if(filled($partner['note']) || filled($partner['website']))
                    <section class="mt-7 border-t border-slate-200 pt-5" aria-labelledby="informasi-tambahan">
                        <h2 id="informasi-tambahan" class="text-xs font-semibold tracking-[0.14em] text-ink-subtle uppercase">
                            Informasi Tambahan
                        </h2>

                        <dl class="mt-3 space-y-3 text-sm">
                            @if(filled($partner['note']))
                                <div class="flex flex-col gap-0.5 sm:flex-row sm:gap-3">
                                    <dt class="w-28 shrink-0 font-semibold text-ink">Catatan</dt>
                                    <dd class="text-ink-muted">{{ $partner['note'] }}</dd>
                                </div>
                            @endif

                            @if(filled($partner['website']))
                                <div class="flex flex-col gap-0.5 sm:flex-row sm:gap-3">
                                    <dt class="w-28 shrink-0 font-semibold text-ink">Situs Web</dt>
                                    <dd>
                                        <a href="{{ $partner['website'] }}" target="_blank" rel="noopener noreferrer"
                                           class="inline-flex items-center gap-1 font-medium text-brand-700 transition hover:text-brand-800 hover:underline">
                                            {{ $partner['website'] }}
                                            <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                                        </a>
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </section>
                @endif

                {{-- ------------------------- NAVIGASI ANTAR MITRA ------------------------- --}}
                <nav class="mt-8 flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 pt-5" aria-label="Navigasi antar mitra">
                    <a href="{{ route('profil.kerja-sama') }}"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 transition hover:text-brand-800">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Lihat semua mitra</span>
                    </a>
                    <span class="text-xs text-ink-subtle">Mitra Kerja Sama SMK Negeri 1 Bantul</span>
                </nav>
            </div>
        </div>
    </article>

@endsection
