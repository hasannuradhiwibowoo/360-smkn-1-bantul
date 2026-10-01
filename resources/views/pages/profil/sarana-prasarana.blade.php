@extends('layouts.app')

@section('title', 'Sarana & Prasarana | SMK Negeri 1 Bantul')
@section('meta_description', 'Sarana dan prasarana pendukung pembelajaran SMK Negeri 1 Bantul: ruang kelas digital, laboratorium, perpustakaan, dan fasilitas khusus program keahlian.')

@section('content')

    <x-page-hero title="Sarana & Prasarana"
                 eyebrow="Profil Sekolah"
                 subtitle="Fasilitas pendukung kegiatan belajar dan mengajar"
                 :items="['Profil Sekolah' => null, 'Sarana Prasarana' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">

            <form method="GET" action="{{ route('profil.sarana-prasarana') }}"
                  class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-4">
                <div class="relative min-w-0 flex-1 basis-56">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                        <x-icon name="search" class="h-4 w-4 text-ink-subtle" />
                    </span>
                    <input type="search" name="search" value="{{ $filters['search'] }}"
                           placeholder="Cari fasilitas..." aria-label="Cari fasilitas" class="form-input pl-9">
                </div>

                <select name="category" aria-label="Filter kategori" class="form-select w-auto">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" @selected($filters['category'] === $category)>{{ $category }}</option>
                    @endforeach
                </select>

                <select name="program" aria-label="Filter program keahlian" class="form-select w-auto">
                    <option value="">Semua program keahlian</option>
                    @foreach($programs as $program)
                        <option value="{{ $program->id }}" @selected($filters['program'] === $program->id)>
                            {{ $program->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="search" class="h-4 w-4" />
                    <span>Cari</span>
                </button>

                @if(array_filter($filters))
                    <a href="{{ route('profil.sarana-prasarana') }}" class="btn btn-ghost btn-sm">Reset</a>
                @endif
            </form>

            <div class="mt-5 flex items-baseline justify-between gap-3">
                <h2 class="text-lg font-bold tracking-tight text-ink">Jelajahi Sarana</h2>
                <p class="text-xs text-ink-subtle">{{ $facilities->total() }} fasilitas</p>
            </div>

            @if($facilities->isNotEmpty())
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($facilities as $facility)
                        <article class="reveal group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:border-brand-200 hover:shadow-sm" data-reveal>
                            <div class="relative aspect-4/3 overflow-hidden bg-slate-100">
                                <img src="{{ $facility->imageUrl() }}"
                                     alt="{{ $facility->name }}"
                                     loading="lazy"
                                     class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                            </div>

                            <div class="flex flex-1 flex-col p-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($facility->category)
                                        <span class="badge bg-brand-50 text-brand-800">{{ $facility->category }}</span>
                                    @endif
                                    @if($facility->location)
                                        <span class="inline-flex items-center gap-1 text-xs text-ink-subtle">
                                            <x-icon name="map-pin" class="h-3.5 w-3.5" />
                                            {{ $facility->location }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="mt-2 text-[0.9375rem] font-semibold leading-snug text-ink">
                                    {{ $facility->name }}
                                </h3>

                                @if($facility->description)
                                    <p class="mt-1.5 line-clamp-3 text-sm text-ink-muted">{{ $facility->description }}</p>
                                @endif

                                @if($facility->studyPrograms->isNotEmpty())
                                    <div class="mt-auto flex flex-wrap gap-1.5 pt-3">
                                        @foreach($facility->studyPrograms as $program)
                                            <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-xs font-medium text-ink-muted">
                                                {{ $program->short_name ?: $program->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <x-pagination :paginator="$facilities" />
            @elseif(array_filter($filters))
                <x-empty-state class="mt-5" icon="building"
                              message="Tidak ditemukan fasilitas yang sesuai."
                              hint="Coba kata kunci lain atau reset filter." />
            @else
                <x-empty-state class="mt-5" icon="building"
                              message="Data sarana dan prasarana belum tersedia."
                              hint="Fasilitas sekolah akan ditambahkan melalui menu Sarana Prasarana di panel admin." />
            @endif
        </div>
    </section>

@endsection
