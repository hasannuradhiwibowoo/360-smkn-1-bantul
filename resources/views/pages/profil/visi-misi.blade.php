@extends('layouts.app')

@section('title', 'Visi dan Misi | SMK Negeri 1 Bantul')
@section('meta_description', 'Visi, misi, dan tujuan SMK Negeri 1 Bantul — berkualitas, berkarakter, berwawasan lingkungan, dan mampu berkolaborasi.')

@section('content')

    <x-page-hero title="Visi dan Misi"
                 eyebrow="Profil Sekolah"
                 subtitle="Arah dan kompas pengembangan SMK Negeri 1 Bantul"
                 :items="['Profil Sekolah' => null, 'Visi dan Misi' => null]" />

    <section class="bg-white py-14 lg:py-20">
        <div class="container-page">
            <div class="mx-auto max-w-3xl">

                {{-- VISI --}}
                <div class="reveal" data-reveal>
                    <h2 class="text-xl font-bold tracking-widest text-brand-800 uppercase">Visi</h2>
                    <div class="mt-4 h-px w-full bg-slate-200" aria-hidden="true"></div>
                    <blockquote class="mt-5 border-l-4 border-brand-600 pl-5">
                        <p class="text-pretty text-lg leading-relaxed font-semibold text-ink sm:text-xl">
                            &ldquo;{{ $vision }}&rdquo;
                        </p>
                    </blockquote>
                </div>

                {{-- MISI & TUJUAN --}}
                <div class="reveal mt-14" data-reveal>
                    <h2 class="text-xl font-bold tracking-widest text-brand-800 uppercase">Misi</h2>
                    <div class="mt-4 h-px w-full bg-slate-200" aria-hidden="true"></div>
                </div>

                <div class="mt-8 space-y-12">
                    @foreach($pillars as $pillar)
                        <article class="reveal" data-reveal>
                            <h3 class="flex items-baseline gap-3 text-lg font-bold tracking-tight text-ink sm:text-xl">
                                <span class="text-2xl font-black text-brand-700 tabular-nums">{{ $loop->iteration }}.</span>
                                {{ $pillar['name'] }}
                            </h3>

                            <div class="mt-5 space-y-8 border-l border-slate-200 pl-5 sm:pl-7">
                                @foreach($pillar['missions'] as $mission)
                                    <div>
                                        <p class="text-xs font-bold tracking-widest text-brand-700 uppercase">
                                            Misi {{ $loop->parent->iteration }}.{{ $loop->iteration }}
                                        </p>
                                        <p class="mt-2 text-pretty text-base leading-relaxed font-semibold text-ink">
                                            {{ $mission['title'] }}
                                        </p>

                                        <p class="mt-4 text-xs font-bold tracking-widest text-ink-subtle uppercase">Tujuan</p>
                                        <ol class="mt-2 list-decimal space-y-2 pl-5 text-sm leading-relaxed text-ink-muted">
                                            @foreach($mission['objectives'] as $objective)
                                                <li>{{ $objective }}</li>
                                            @endforeach
                                        </ol>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>

            </div>
        </div>
    </section>

@endsection
