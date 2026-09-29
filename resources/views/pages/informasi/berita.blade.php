@extends('layouts.app')

@section('title', 'Informasi & Berita | SMK Negeri 1 Bantul')
@section('meta_description', 'Berita terbaru dan arsip informasi SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="Berita"
                 eyebrow="Informasi"
                 subtitle="Kabar terbaru kegiatan, program, dan informasi sekolah"
                 :items="['Berita' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">

            @if($news->isNotEmpty())
                <div class="flex flex-wrap items-end justify-between gap-3 border-b border-slate-200 pb-4">
                    <div>
                        <h2 class="text-lg font-bold tracking-tight text-ink">Berita Terbaru</h2>
                        <p class="mt-0.5 text-xs text-ink-subtle">{{ $news->total() }} berita</p>
                    </div>

                    {{-- Pencarian sebagai fitur tambahan, bukan pengganti daftar --}}
                    <form method="GET" action="{{ route('informasi.index') }}" class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                        <div class="relative min-w-0 flex-1 sm:flex-none">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                                <x-icon name="search" class="h-4 w-4 text-ink-subtle" />
                            </span>
                            <label for="berita-search" class="sr-only">Cari berita</label>
                            <input id="berita-search" type="search" name="search" value="{{ $search }}"
                                   placeholder="Cari judul, lokasi, atau pihak terlibat..." class="form-input w-full pl-9 sm:w-64">
                        </div>
                        <button type="submit" class="btn btn-outline btn-sm">Cari</button>
                        @if($search !== '')
                            <a href="{{ route('informasi.index') }}" class="btn btn-ghost btn-sm">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($news as $item)
                        <div class="reveal" data-reveal>
                            <x-news-card :news="$item" variant="full" class="h-full" />
                        </div>
                    @endforeach
                </div>

                <x-pagination :paginator="$news" />
            @elseif($search !== '')
                <x-empty-state icon="document-text"
                              message="Tidak ada berita yang cocok dengan &quot;{{ $search }}&quot;."
                              hint="Coba kata kunci lain atau tampilkan seluruh berita." />
                <div class="mt-5 text-center">
                    <a href="{{ route('informasi.index') }}" class="btn btn-outline btn-sm">Tampilkan semua berita</a>
                </div>
            @else
                <x-empty-state icon="document-text"
                              message="Belum ada berita."
                              hint="Berita akan tampil di sini setelah ditambahkan melalui admin." />
            @endif
        </div>
    </section>

@endsection
