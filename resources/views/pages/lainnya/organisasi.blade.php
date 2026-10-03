@extends('layouts.app')

@section('title', 'Organisasi Siswa | SMK Negeri 1 Bantul')
@section('meta_description', 'Organisasi dan kepengurusan siswa SMK Negeri 1 Bantul beserta kegiatan dan keunggulannya.')

@push('head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
@endpush

@section('content')

    <x-page-hero title="Organisasi Siswa"
                 eyebrow="Lainnya"
                 subtitle="Organisasi dan kepengurusan siswa SMK Negeri 1 Bantul"
                 :items="['Lainnya' => null, 'Organisasi Siswa' => null]" />

    <section class="bg-surface-muted py-10 lg:py-14">
        <div class="container-page">

            <div class="flex items-baseline justify-between gap-4 border-b border-slate-200 pb-3">
                <h2 class="text-lg font-bold tracking-tight text-ink sm:text-xl">
                    Daftar Organisasi Siswa
                </h2>
                <span class="shrink-0 text-xs text-ink-subtle tabular-nums">
                    {{ count($organizations) }} organisasi
                </span>
            </div>

            @if(empty($organizations))
                <x-empty-state class="mt-6" icon="users"
                               message="Data organisasi belum tersedia."
                               hint="Organisasi siswa akan ditambahkan melalui menu Organisasi di panel admin." />
            @else
                <div class="org-grid">
                    @foreach($organizations as $organization)
                        <article class="org-card">
                            <span class="org-icon">
                                <i aria-hidden="true" class="fa-solid fa-{{ $organization['icon'] }}"></i>
                            </span>

                            <h3 class="org-name">{{ $organization['name'] }}</h3>

                            @if(filled($organization['badge']))
                                <span class="org-badge">{{ $organization['badge'] }}</span>
                            @endif

                            @if(filled($organization['description']))
                                <p class="org-desc">{{ $organization['description'] }}</p>
                            @endif

                            @if(!empty($organization['points']))
                                <ul class="org-points">
                                    @foreach($organization['points'] as $point)
                                        <li class="org-point">{{ $point }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@endsection
