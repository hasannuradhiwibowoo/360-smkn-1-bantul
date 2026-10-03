@extends('layouts.app')

@section('title', 'PKL — SMK Negeri 1 Bantul')
@section('meta_description', 'Daftar dunia usaha dan dunia industri (DUDI) mitra Praktik Kerja Lapangan (PKL) SMK Negeri 1 Bantul beserta deskripsi singkatnya.')

@section('content')

    <x-page-hero title="PKL"
                 eyebrow="Informasi"
                 subtitle="Daftar dunia usaha dan dunia industri (DUDI) yang menjadi mitra Praktik Kerja Lapangan (PKL) SMK Negeri 1 Bantul."
                 :items="['Informasi' => null, 'PKL' => null]" />

    <section class="bg-white py-10 lg:py-14" aria-labelledby="daftar-dudi">
        <div class="container-page">

            <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-2 border-b border-slate-200 pb-5">
                <h2 id="daftar-dudi" class="text-lg font-bold tracking-tight text-ink sm:text-xl">
                    Daftar Dudi PKL
                </h2>
                <p class="text-sm text-ink-muted">{{ $partners->count() }} perusahaan &amp; instansi</p>
            </div>

            @if ($partners->isEmpty())
                <p class="mt-8 text-sm text-ink-muted">Belum ada data dudi.</p>
            @else
                <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($partners as $partner)
                        <article class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition-all duration-300 ease-out-expo hover:-translate-y-1 hover:border-brand-300 hover:shadow-card-hover">
                            <div class="aspect-4/3 overflow-hidden bg-surface-muted">
                                <img src="{{ $partner->imageUrl() }}"
                                     alt="{{ filled($partner->image_alt) ? $partner->image_alt : $partner->name }}"
                                     loading="lazy" decoding="async" width="320" height="240"
                                     class="h-full w-full object-cover transition-transform duration-300 ease-out-expo group-hover:scale-[1.04]">
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                @if (filled($partner->category))
                                    <span class="mb-2 inline-flex w-fit items-center rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-800">
                                        {{ $partner->category }}
                                    </span>
                                @endif

                                <h3 class="text-base font-semibold leading-snug text-ink">{{ $partner->name }}</h3>

                                @if (filled($partner->address))
                                    <p class="mt-1 text-xs leading-relaxed text-ink-subtle">{{ $partner->address }}</p>
                                @endif

                                @if (filled($partner->description))
                                    <p class="mt-3 text-sm leading-relaxed text-ink-muted">{{ $partner->description }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
