@extends('layouts.app')

@section('title', 'Prestasi | SMK Negeri 1 Bantul')
@section('meta_description', 'Daftar prestasi siswa dan guru SMK Negeri 1 Bantul di berbagai kompetisi tingkat sekolah, kabupaten, provinsi, hingga nasional.')

@section('content')

    <x-page-hero title="Prestasi Sekolah"
                 eyebrow="Informasi"
                 subtitle="Jejak prestasi siswa dan guru di berbagai kompetisi."
                 :items="['Informasi' => route('informasi.index'), 'Prestasi' => null]" />

    <section class="bg-white py-12 lg:py-16">
        <div class="container-page">

            {{-- Pencarian (opsional) --}}
            <form method="GET" action="{{ route('informasi.prestasi') }}"
                  class="flex flex-wrap items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50/70 p-3">
                <div class="relative min-w-0 flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                        <x-icon name="search" class="h-4 w-4 text-ink-subtle" />
                    </span>
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                           placeholder="Cari nama siswa atau lomba..." class="form-input pl-9">
                </div>
                <select name="level" class="form-select w-auto">
                    <option value="">Semua tingkat</option>
                    @foreach($levels as $level)
                        <option value="{{ $level }}" @selected(($filters['level'] ?? '') === $level)>{{ $level }}</option>
                    @endforeach
                </select>
                <select name="study_program" class="form-select w-auto">
                    <option value="">Semua program</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->slug }}" @selected(($filters['study_program'] ?? '') === $program->slug)>
                            {{ $program->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="search" class="h-4 w-4" />
                    <span>Cari</span>
                </button>
                @if(array_filter($filters))
                    <a href="{{ route('informasi.prestasi') }}" class="btn btn-ghost btn-sm">Reset</a>
                @endif
            </form>

            <div class="mt-8 flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold tracking-tight text-ink sm:text-xl">Prestasi Terbaru</h2>
                <p class="text-sm text-ink-muted">
                    Menampilkan <span class="font-semibold text-ink">{{ $achievements->total() }}</span> prestasi
                </p>
            </div>

            @if($achievements->isNotEmpty())
                <div class="mt-6 space-y-4">
                    @foreach($achievements as $achievement)
                        <div class="reveal" data-reveal>
                            <x-achievement-card :achievement="$achievement" variant="row" class="w-full" />
                        </div>
                    @endforeach
                </div>

                <x-pagination :paginator="$achievements" />
            @else
                <x-empty-state class="mt-6" icon="trophy"
                              message="Belum ada prestasi yang tercatat."
                              hint="Prestasi akan tampil di sini setelah diisi melalui admin." />
            @endif
        </div>
    </section>

@endsection
