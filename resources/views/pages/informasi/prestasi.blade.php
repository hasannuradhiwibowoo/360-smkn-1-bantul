@extends('layouts.app')

@section('title', 'Prestasi | SMK Negeri 1 Bantul')
@section('meta_description', 'Daftar prestasi siswa dan guru SMK Negeri 1 Bantul di berbagai kompetisi tingkat sekolah, kabupaten, provinsi, hingga nasional.')

@section('content')

    <x-page-hero title="Prestasi Sekolah"
                 eyebrow="Informasi"
                 subtitle="Jejak prestasi siswa dan guru di berbagai kompetisi."
                 :items="['Informasi' => route('informasi.index'), 'Prestasi' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">

            {{-- Pencarian (opsional) --}}
            <form method="GET" action="{{ route('informasi.prestasi') }}"
                  class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-4">
                <div class="relative min-w-0 flex-1 basis-56">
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

            <div class="mt-5 flex items-baseline justify-between gap-3">
                <h2 class="text-lg font-bold tracking-tight text-ink">Prestasi Terbaru</h2>
                <p class="text-xs text-ink-subtle">
                    {{ $achievements->total() }} prestasi
                </p>
            </div>

            @if($achievements->isNotEmpty())
                <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($achievements as $achievement)
                        <div class="reveal" data-reveal>
                            <x-achievement-card :achievement="$achievement" class="h-full" />
                        </div>
                    @endforeach
                </div>

                <x-pagination :paginator="$achievements" />
            @else
                <x-empty-state class="mt-5" icon="trophy"
                              message="Belum ada prestasi yang tercatat."
                              hint="Prestasi akan tampil di sini setelah diisi melalui admin." />
            @endif
        </div>
    </section>

@endsection
