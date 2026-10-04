@extends('layouts.app')

@section('title', 'Ekstrakurikuler | SMK Negeri 1 Bantul')
@section('meta_description', 'SMK Negeri 1 Bantul menyediakan 17 ekstrakurikuler sebagai wadah untuk mengembangkan bakat, minat, dan keterampilan siswa di luar kegiatan pembelajaran kelas.')

@php
    $placeholder = 'assets/images/placeholder-news.svg';

    $ekstrakurikuler = [
        'olahraga' => [
            'title' => 'Olahraga',
            'items' => [
                ['name' => 'Basket', 'slug' => 'basket'],
                ['name' => 'Voli', 'slug' => 'voli'],
                ['name' => 'Futsal', 'slug' => 'futsal'],
                ['name' => 'Renang', 'slug' => 'renang'],
                ['name' => 'Silat', 'slug' => 'silat'],
            ],
        ],
        'seni' => [
            'title' => 'Seni & Budaya',
            'items' => [
                ['name' => 'Tari', 'slug' => 'tari'],
                ['name' => 'Teater', 'slug' => 'teater'],
                ['name' => 'Karawitan', 'slug' => 'karawitan'],
                ['name' => 'Drumband', 'slug' => 'drumband'],
                ['name' => 'Paduan Suara', 'slug' => 'paduan-suara'],
            ],
        ],
        'agama' => [
            'title' => 'Keagamaan & Kepedulian',
            'items' => [
                ['name' => 'Hadroh', 'slug' => 'hadroh'],
                ['name' => "Qiro'ah", 'slug' => 'qiroah'],
                ['name' => 'PMR', 'slug' => 'pmr'],
            ],
        ],
        'iptek' => [
            'title' => 'IPTEK & Riset',
            'items' => [
                ['name' => 'Robotik', 'slug' => 'robotik'],
                ['name' => 'KIR (Karya Ilmiah Remaja)', 'slug' => 'kir'],
                ['name' => 'IT Enterpreneur', 'slug' => 'it-enterpreneur'],
            ],
        ],
        'keterampilan' => [
            'title' => 'Keterampilan',
            'items' => [
                ['name' => 'Menjahit', 'slug' => 'menjahit'],
            ],
        ],
    ];
@endphp

@section('content')

    <x-page-hero title="Ekstrakurikuler"
                 eyebrow="Lainnya"
                 subtitle="Wadah pengembangan bakat dan keterampilan siswa di luar pembelajaran kelas"
                 :items="['Lainnya' => null, 'Ekstrakurikuler' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">
            <div class="max-w-3xl">
                <p class="text-base leading-relaxed text-ink-subtle sm:text-lg">
                    SMK Negeri 1 Bantul menyediakan <strong>17 ekstrakurikuler</strong> sebagai wadah untuk mengembangkan bakat, minat, dan keterampilan siswa di luar kegiatan pembelajaran kelas.
                </p>
            </div>
        </div>
    </section>

    @foreach ($ekstrakurikuler as $group)
        <section class="bg-white py-8 lg:py-10">
            <div class="container-page">
                <div class="mb-6 flex items-baseline justify-between gap-4">
                    <h2 class="text-lg font-bold tracking-tight text-ink sm:text-xl lg:text-2xl">
                        {{ $group['title'] }}
                    </h2>
                    <span class="shrink-0 text-xs text-ink-subtle tabular-nums">
                        {{ count($group['items']) }} kegiatan
                    </span>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($group['items'] as $item)
                        @php
                            $img1 = asset("assets/ekstrakurikuler/{$item['slug']}.jpg");
                            $img2 = asset("assets/ekstrakurikuler/{$item['slug']}.jpeg");
                            $img3 = asset("assets/ekstrakurikuler/{$item['slug']}.png");
                            $img4 = asset("assets/ekstrakurikuler/{$item['slug']}.webp");
                        @endphp
                        <article class="reveal group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md"
                                 data-reveal>
                            <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                                <img src="{{ $img1 }}"
                                     alt="{{ $item['name'] }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                     loading="lazy"
                                     onerror="this.onerror=null; if(!this.src.includes('placeholder-news.svg')){ this.src='{{ asset($placeholder) }}'; }"
                                     onload="if(this.naturalWidth===0 && !this.src.includes('placeholder-news.svg')){ this.src='{{ asset($placeholder) }}'; }">
                            </div>
                            <div class="p-4">
                                <h3 class="text-sm font-semibold tracking-tight text-ink sm:text-base">
                                    {{ $item['name'] }}
                                </h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">
            <div class="max-w-3xl">
                <p class="text-sm leading-relaxed text-ink-subtle sm:text-base">
                    Informasi terkait jadwal latihan dan pendaftaran dapat diperoleh melalui pembina masing-masing ekstrakurikuler atau pihak sekolah.
                </p>
            </div>
        </div>
    </section>

@endsection