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

            @if($facilities->isNotEmpty())
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($facilities as $facility)
                        <article class="reveal group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:border-brand-200 hover:shadow-sm" data-reveal>
                            <div class="relative aspect-4/3 overflow-hidden bg-slate-100">
                                <img src="{{ $facility->imageUrl() }}"
                                     alt="{{ $facility->name }}"
                                     loading="lazy"
                                     class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                            </div>

                            <div class="flex flex-1 flex-col p-4">
                                @if($facility->category)
                                    <span class="badge bg-brand-50 text-brand-800 self-start">{{ $facility->category }}</span>
                                @endif

                                <h3 class="mt-2 text-[0.9375rem] font-semibold leading-snug text-ink">
                                    {{ $facility->name }}
                                </h3>

                                @if($facility->description)
                                    <p class="mt-1.5 line-clamp-3 text-sm text-ink-muted">{{ $facility->description }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <x-empty-state icon="building"
                              message="Data sarana dan prasarana belum tersedia."
                              hint="Fasilitas sekolah akan ditambahkan melalui menu Sarana Prasarana di panel admin." />
            @endif
        </div>
    </section>

@endsection
