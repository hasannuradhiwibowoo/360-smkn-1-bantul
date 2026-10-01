@extends('layouts.app')

@section('title', 'Lulusan Terbaik | SMK Negeri 1 Bantul')
@section('meta_description', 'Hall of Achievement alumni SMK Negeri 1 Bantul: jejak prestasi dan pencapaian profesional lulusan di dunia kerja, kompetisi, wirausaha, hingga penghargaan nasional dan internasional.')

@section('content')

    <x-page-hero title="Lulusan Terbaik"
                 eyebrow="Informasi"
                 subtitle="Jejak prestasi dan profesional alumni SMK Negeri 1 Bantul — kontribusi dan pencapaian setelah menyelesaikan pendidikan, mulai dari karier, kompetisi, wirausaha, hingga penghargaan."
                 :items="['Informasi' => route('informasi.index'), 'Lulusan Terbaik' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">

            {{-- ------------------------------ FILTER KATEGORI ------------------------------ --}}
            <nav aria-label="Filter kategori pencapaian" class="flex flex-wrap gap-2 border-b border-slate-200 pb-5">
                <a href="{{ route('informasi.lulusan-terbaik') }}"
                   class="rounded-full border px-4 py-1.5 text-sm font-medium transition @if($activeCategory === '') border-brand-700 bg-brand-700 text-white @else border-slate-200 bg-white text-ink-muted hover:border-brand-300 hover:text-brand-700 @endif"
                   @if($activeCategory === '') aria-current="true" @endif>
                    Semua
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('informasi.lulusan-terbaik', ['kategori' => $category]) }}"
                       class="rounded-full border px-4 py-1.5 text-sm font-medium transition @if($activeCategory === $category) border-brand-700 bg-brand-700 text-white @else border-slate-200 bg-white text-ink-muted hover:border-brand-300 hover:text-brand-700 @endif"
                       @if($activeCategory === $category) aria-current="true" @endif>
                        {{ $category }}
                    </a>
                @endforeach
            </nav>

            @if($alumni->isNotEmpty())
                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach($alumni as $item)
                        <div class="reveal" data-reveal>
                            <x-alumni-card :alumni="$item" class="h-full" />
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="award"
                              message="Belum ada data alumni."
                              hint="Profil lulusan terbaik akan tampil di sini setelah ditambahkan melalui admin." />
            @endif

            {{-- Penanda data contoh agar tidak dianggap data alumni sebenarnya --}}
            @if($alumni->isNotEmpty())
                <p class="mt-10 rounded-lg border border-dashed border-accent-500/60 bg-accent-50/60 px-4 py-3 text-center text-xs font-medium text-ink-muted">
                    CONTOH DATA — BUKAN DATA ALUMNI SEBENARNYA
                </p>
            @endif
        </div>
    </section>

@endsection
