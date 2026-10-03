@extends('layouts.app')

@section('title', 'Teaching Factory | SMK Negeri 1 Bantul')
@section('meta_description', 'Mitra industri Teaching Factory (TeFa) SMK Negeri 1 Bantul beserta jurusan pengelola dan bentuk kerja samanya.')

@section('content')

    <x-page-hero title="Teaching Factory"
                 eyebrow="Profil Sekolah"
                 subtitle="Pembelajaran berbasis produksi bersama mitra industri"
                 :items="['Profil Sekolah' => null, 'Teaching Factory' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">

            <p class="max-w-3xl text-sm leading-relaxed text-ink-muted">
                Teaching Factory (TeFa) adalah program pembelajaran berbasis produksi tempat siswa
                mengerjakan proyek nyata bersama mitra industri. Setiap mitra didampingi satu atau
                lebih program keahlian sesuai bidangnya.
            </p>

            <form method="GET" action="{{ route('profil.teaching-factory') }}"
                  class="mt-6 flex flex-wrap items-center gap-2 border-b border-slate-200 pb-4">
                <div class="relative min-w-0 flex-1 basis-56">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                        <x-icon name="search" class="h-4 w-4 text-ink-subtle" />
                    </span>
                    <input type="search" name="search" value="{{ $filters['search'] }}"
                           placeholder="Cari mitra..." aria-label="Cari mitra Teaching Factory" class="form-input pl-9">
                </div>

                <select name="program" aria-label="Filter jurusan pengelola" class="form-select w-auto">
                    <option value="">Semua jurusan</option>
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
                    <a href="{{ route('profil.teaching-factory') }}" class="btn btn-ghost btn-sm">Reset</a>
                @endif
            </form>

            <div class="mt-5 flex items-baseline justify-between gap-3">
                <h2 class="text-lg font-bold tracking-tight text-ink">Mitra Teaching Factory</h2>
                <p class="text-xs text-ink-subtle">{{ $partners->count() }} mitra</p>
            </div>

            @if($partners->isEmpty())
                @if(array_filter($filters))
                    <x-empty-state class="mt-5" icon="sparkles"
                                  message="Tidak ditemukan mitra yang sesuai."
                                  hint="Coba kata kunci lain atau reset filter." />
                @else
                    <x-empty-state class="mt-5" icon="sparkles"
                                  message="Data Teaching Factory belum tersedia."
                                  hint="Mitra Teaching Factory akan ditambahkan melalui menu Teaching Factory di panel admin." />
                @endif
            @else
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($partners as $partner)
                        @php $partnerPrograms = $partner->programShortNames(); @endphp

                        <article class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition-all duration-300 ease-out-expo hover:-translate-y-1 hover:border-brand-300 hover:shadow-card-hover">
                            <div class="relative aspect-16/9 overflow-hidden bg-surface-muted">
                                @if($partner->hasImage('image'))
                                    <img src="{{ $partner->imageUrl('image') }}"
                                         alt="{{ filled($partner->image_alt) ? $partner->image_alt : $partner->partner_name }}"
                                         loading="lazy" decoding="async" width="480" height="270"
                                         class="h-full w-full object-cover transition-transform duration-300 ease-out-expo group-hover:scale-[1.04]">
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-brand-50 to-accent-50">
                                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-lg font-bold text-brand-700 shadow-sm">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($partner->partner_name, 0, 2)) }}
                                        </span>
                                    </div>
                                @endif

                                @if(filled($partner->cooperation_type))
                                    <span class="absolute top-3 left-3 inline-flex items-center rounded-full bg-white/90 px-2.5 py-0.5 text-xs font-semibold text-brand-800 shadow-sm backdrop-blur">
                                        {{ $partner->cooperation_type }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-start gap-3">
                                    @if($partner->hasImage('logo'))
                                        <img src="{{ $partner->imageUrl('logo') }}"
                                             alt="Logo {{ $partner->partner_name }}"
                                             loading="lazy" decoding="async" width="40" height="40"
                                             class="h-10 w-10 shrink-0 rounded-lg border border-slate-200 object-contain p-1">
                                    @endif

                                    <div class="min-w-0">
                                        <h3 class="text-base font-semibold leading-snug text-ink">{{ $partner->partner_name }}</h3>

                                        @if(filled($partner->year))
                                            <p class="mt-0.5 text-xs text-ink-subtle">Sejak {{ $partner->year }}</p>
                                        @endif
                                    </div>
                                </div>

                                @if(!empty($partnerPrograms))
                                    <div class="mt-3 flex flex-wrap items-center gap-1.5" aria-label="Jurusan pengelola">
                                        <span class="text-xs text-ink-subtle">Jurusan:</span>
                                        @foreach($partnerPrograms as $shortName)
                                            <span class="inline-flex items-center rounded-md bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-700">
                                                {{ $shortName }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                @if(filled($partner->description))
                                    <p class="mt-3 text-sm leading-relaxed text-ink-muted">{{ $partner->description }}</p>
                                @endif

                                @if(filled($partner->website))
                                    <a href="{{ $partner->website }}" target="_blank" rel="noopener"
                                       class="mt-auto inline-flex items-center gap-1.5 pt-4 text-sm font-semibold text-brand-700 hover:text-brand-800">
                                        Kunjungi situs
                                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
