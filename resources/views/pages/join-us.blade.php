@extends('layouts.app')

@section('title', 'Join Us | SMK Negeri 1 Bantul')
@section('meta_description', $joinUs['subtitle'] ?? 'Informasi penerimaan peserta didik baru SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero :title="$joinUs['title']"
                 eyebrow="Join Us"
                 :subtitle="$joinUs['subtitle']"
                 :items="['Join Us' => null]" />

    <section class="bg-white py-14 lg:py-20">
        <div class="container-page">
            <div class="mx-auto max-w-3xl">
                <h2 class="text-xl font-bold tracking-tight text-ink sm:text-2xl">
                    Alur Pendaftaran PPDB
                </h2>

                <ol class="mt-8 space-y-5">
                    @foreach($joinUs['steps'] as $index => $step)
                        <li class="reveal flex items-start gap-4" data-reveal>
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-700 text-sm font-bold text-white">
                                {{ $index + 1 }}
                            </span>
                            <div class="pt-1">
                                <h3 class="text-base font-bold leading-snug text-ink">{{ $step['title'] }}</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">{{ $step['body'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <div class="reveal mt-10 rounded-2xl border border-brand-100 bg-brand-50/70 p-6" data-reveal>
                    <h3 class="text-base font-bold text-ink">Butuh informasi lebih lanjut?</h3>
                    <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">
                        Berkas dan dokumen pendaftaran dapat diunduh melalui halaman Berkas SPMB. Untuk pertanyaan lain,
                        silakan hubungi sekolah melalui halaman kontak.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <x-button href="{{ route('informasi.spmb') }}" variant="primary" size="md" icon="download">
                            Lihat Berkas SPMB
                        </x-button>
                        <x-button href="{{ route('kontak') }}" variant="outline" size="md" icon="phone">
                            Hubungi Kami
                        </x-button>
                    </div>
                </div>

                <div class="reveal mt-12" data-reveal>
                    <h2 class="text-xl font-bold tracking-tight text-ink sm:text-2xl">
                        Program Keahlian
                    </h2>
                    <ul class="mt-5 grid gap-2.5 sm:grid-cols-2">
                        @foreach($programs as $program)
                            <li>
                                <a href="{{ route('program-keahlian.show', $program['slug']) }}"
                                   class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-ink transition hover:border-brand-200 hover:text-brand-800 hover:shadow-card">
                                    <span class="h-2.5 w-2.5 shrink-0 rounded-full"
                                          style="background-color: {{ $program['accent_color'] }}"></span>
                                    {{ $program['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

@endsection
