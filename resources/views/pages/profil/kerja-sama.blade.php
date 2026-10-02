@extends('layouts.app')

@section('title', 'Kerja Sama — SMK Negeri 1 Bantul')
@section('meta_description', 'Daftar mitra kerja sama SMK Negeri 1 Bantul dari berbagai institusi pendidikan, dunia usaha, dunia industri, dan mitra profesional.')

@section('content')

    <x-page-hero title="Kerja Sama"
                 eyebrow="Profil Sekolah"
                 subtitle="Kolaborasi dan kemitraan SMK Negeri 1 Bantul dengan berbagai institusi pendidikan, dunia usaha, dunia industri, dan mitra profesional."
                 :items="['Profil Sekolah' => null, 'Kerja Sama' => null]" />

    <section class="bg-white py-10 lg:py-14" aria-labelledby="daftar-mitra">
        <div class="container-page">

            {{-- ============================ HEADER + FILTER ============================ --}}
            <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-4 border-b border-slate-200 pb-5">
                <div class="min-w-0">
                    <h2 id="daftar-mitra" class="text-lg font-bold tracking-tight text-ink sm:text-xl">
                        Mitra Kerja Sama
                    </h2>
                    <p class="mt-1 text-sm text-ink-muted" aria-live="polite">
                        {{ count($partners) }} dari {{ count(\App\Support\SchoolContent::partnerDirectory()) }} mitra
                        @if($filters['category'] !== '' || $filters['search'] !== '')
                            — hasil filter
                        @endif
                    </p>
                </div>

                <form method="GET" action="{{ route('profil.kerja-sama') }}"
                      class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                    @if($filters['category'] !== '')
                        <input type="hidden" name="category" value="{{ $filters['category'] }}">
                    @endif

                    <div class="relative min-w-0 flex-1 basis-52 sm:flex-none">
                        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                            <x-icon name="search" class="h-4 w-4 text-ink-subtle" />
                        </span>
                        <input type="search" name="search" value="{{ $filters['search'] }}"
                               placeholder="Cari mitra..." aria-label="Cari mitra" class="form-input pl-9">
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm">
                        <x-icon name="search" class="h-4 w-4" />
                        <span>Cari</span>
                    </button>
                </form>
            </div>

            {{-- Chip filter kategori — hanya kategori yang benar-benar punya mitra. --}}
            <nav aria-label="Filter kategori mitra" class="mt-5">
                <ul class="flex flex-wrap gap-2">
                    <li>
                        <a href="{{ route('profil.kerja-sama') }}"
                           @if($filters['category'] === '') aria-current="true" @endif
                           class="badge px-3 py-1.5 transition-colors duration-200 {{ $filters['category'] === '' ? 'bg-brand-700 text-white' : 'border border-slate-200 bg-white text-ink-muted hover:border-brand-300 hover:text-brand-800' }}">
                            Semua
                        </a>
                    </li>
                    @foreach($categories as $category)
                        <li>
                            <a href="{{ route('profil.kerja-sama', ['category' => $category]) }}"
                               @if($filters['category'] === $category) aria-current="true" @endif
                               class="badge px-3 py-1.5 transition-colors duration-200 {{ $filters['category'] === $category ? 'bg-brand-700 text-white' : 'border border-slate-200 bg-white text-ink-muted hover:border-brand-300 hover:text-brand-800' }}">
                                {{ $category }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            {{-- ============================== GRID MITRA ============================== --}}
            @if(count($partners) > 0)
                <ul class="mt-7 grid grid-cols-1 gap-5 min-[26rem]:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    @foreach($partners as $partner)
                        <li class="reveal" data-reveal>
                            <x-partner-card :partner="$partner" class="h-full" />
                        </li>
                    @endforeach
                </ul>
            @elseif($filters['category'] !== '' || $filters['search'] !== '')
                <x-empty-state class="mt-7" icon="building"
                               message="Tidak ditemukan mitra yang sesuai."
                               hint="Coba kata kunci lain atau pilih kategori Semua." />
            @else
                <x-empty-state class="mt-7" icon="building"
                               message="Belum ada data mitra kerja sama."
                               hint="Data kemitraan akan ditambahkan melalui pembaruan konten sekolah." />
            @endif

            @if($filters['category'] !== '' || $filters['search'] !== '')
                <div class="mt-7 border-t border-slate-200 pt-5">
                    <a href="{{ route('profil.kerja-sama') }}" class="btn btn-ghost btn-sm">
                        <x-icon name="rotate" class="h-4 w-4" />
                        <span>Reset filter</span>
                    </a>
                </div>
            @endif
        </div>
    </section>

@endsection
