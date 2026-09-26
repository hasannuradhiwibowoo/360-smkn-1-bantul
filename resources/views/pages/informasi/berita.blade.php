@extends('layouts.app')

@section('title', 'Informasi & Berita | SMK Negeri 1 Bantul')
@section('meta_description', 'Berita terbaru dan arsip informasi SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="Informasi"
                 eyebrow="Informasi"
                 subtitle="Kabar terbaru kegiatan, program, dan informasi sekolah"
                 :items="['Informasi' => null]" />

    <section class="bg-white py-12 lg:py-16">
        <div class="container-page">

            {{-- Pencarian (opsional) --}}
            <form method="GET" action="{{ route('informasi.index') }}"
                  class="flex flex-wrap items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50/70 p-3">
                <div class="relative min-w-0 flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                        <x-icon name="search" class="h-4 w-4 text-ink-subtle" />
                    </span>
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                           placeholder="Cari judul berita..." class="form-input pl-9">
                </div>
                <select name="category" class="form-select w-auto">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <select name="year" class="form-select w-auto">
                    <option value="">Semua tahun</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" @selected((string) ($filters['year'] ?? '') === (string) $year)>{{ $year }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="search" class="h-4 w-4" />
                    <span>Cari</span>
                </button>
                @if(array_filter($filters))
                    <a href="{{ route('informasi.index') }}" class="btn btn-ghost btn-sm">Reset</a>
                @endif
            </form>

            <div class="mt-8 flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold tracking-tight text-ink sm:text-xl">Berita Terbaru</h2>
                <p class="text-sm text-ink-muted">
                    Menampilkan <span class="font-semibold text-ink">{{ $news->total() }}</span> berita
                </p>
            </div>

            @if($news->isNotEmpty())
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($news as $item)
                        <div class="reveal" data-reveal>
                            <x-news-card :news="$item" variant="full" class="h-full !flex-col" />
                        </div>
                    @endforeach
                </div>

                <x-pagination :paginator="$news" />
            @else
                <x-empty-state class="mt-6" icon="document-text"
                              message="Tidak ada berita yang cocok."
                              hint="Coba ubah kata kunci atau reset pencarian Anda." />
            @endif
        </div>
    </section>

@endsection
