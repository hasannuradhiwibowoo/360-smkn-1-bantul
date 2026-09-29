@extends('layouts.app')

@section('title', 'Prestasi | SMK Negeri 1 Bantul')
@section('meta_description', 'Daftar prestasi siswa dan guru SMK Negeri 1 Bantul di berbagai kompetisi tingkat kecamatan, kabupaten, provinsi, hingga internasional.')

@section('content')

    <x-page-hero title="Prestasi Sekolah"
                 eyebrow="Informasi"
                 subtitle="Jejak prestasi siswa dan guru di berbagai kompetisi."
                 :items="['Informasi' => route('informasi.index'), 'Prestasi' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">

            @if($achievements->isNotEmpty())
                <div class="flex flex-wrap items-end justify-between gap-3 border-b border-slate-200 pb-4">
                    <div>
                        <h2 class="text-lg font-bold tracking-tight text-ink">Prestasi Terbaru</h2>
                        <p class="mt-0.5 text-xs text-ink-subtle">{{ $achievements->total() }} prestasi</p>
                    </div>

                    {{-- Pencarian & filter tingkat sebagai fitur tambahan, bukan pengganti daftar --}}
                    <form method="GET" action="{{ route('informasi.prestasi') }}" class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                        <div class="relative min-w-0 flex-1 sm:flex-none">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                                <x-icon name="search" class="h-4 w-4 text-ink-subtle" />
                            </span>
                            <label for="prestasi-search" class="sr-only">Cari prestasi</label>
                            <input id="prestasi-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                                   placeholder="Cari nama peserta, lomba, atau lokasi..." class="form-input w-full pl-9 sm:w-64">
                        </div>
                        <select name="level" aria-label="Filter tingkat lomba" class="form-select w-auto">
                            <option value="">Semua tingkat</option>
                            @foreach($levels as $level)
                                <option value="{{ $level }}" @selected(($filters['level'] ?? '') === $level)>{{ $level }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-outline btn-sm">Cari</button>
                        @if(array_filter($filters))
                            <a href="{{ route('informasi.prestasi') }}" class="btn btn-ghost btn-sm">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($achievements as $achievement)
                        <div class="reveal" data-reveal>
                            <x-achievement-card :achievement="$achievement" class="h-full" />
                        </div>
                    @endforeach
                </div>

                <x-pagination :paginator="$achievements" />
            @elseif(array_filter($filters))
                <x-empty-state icon="trophy"
                              message="Tidak ada prestasi yang cocok."
                              hint="Coba ubah kata kunci atau filter tingkat lomba." />
                <div class="mt-5 text-center">
                    <a href="{{ route('informasi.prestasi') }}" class="btn btn-outline btn-sm">Tampilkan semua prestasi</a>
                </div>
            @else
                <x-empty-state icon="trophy"
                              message="Belum ada prestasi."
                              hint="Prestasi akan tampil di sini setelah ditambahkan melalui admin." />
            @endif
        </div>
    </section>

@endsection
