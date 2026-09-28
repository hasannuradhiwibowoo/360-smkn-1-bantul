@extends('layouts.app')

@section('title', 'Visi dan Misi | SMK Negeri 1 Bantul')
@section('meta_description', 'Visi, misi, dan tujuan SMK Negeri 1 Bantul — berkualitas, berkarakter, berwawasan lingkungan, dan mampu berkolaborasi.')

@section('content')

    <x-page-hero title="Visi dan Misi"
                 eyebrow="Profil Sekolah"
                 subtitle="Arah dan kompas pengembangan SMK Negeri 1 Bantul"
                 :items="['Profil Sekolah' => null, 'Visi dan Misi' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">
            <div class="mx-auto max-w-4xl">

                {{-- VISI --}}
                <div class="reveal" data-reveal>
                    <p class="text-xs font-semibold tracking-[0.14em] text-brand-700 uppercase">Visi</p>
                    <blockquote class="mt-3 border-l-2 border-brand-600 pl-5">
                        <p class="text-pretty text-lg leading-relaxed font-medium text-ink sm:text-xl">
                            &ldquo;{{ $vision }}&rdquo;
                        </p>
                    </blockquote>
                </div>

                {{-- PILAR --}}
                <div class="reveal mt-10" data-reveal>
                    <p class="text-xs font-semibold tracking-[0.14em] text-brand-700 uppercase">Misi</p>

                    <div class="mt-3 grid gap-px overflow-hidden rounded-xl border border-slate-200 bg-slate-200 sm:grid-cols-2">
                        @foreach($pillars as $pillar)
                            <div class="flex items-baseline gap-3 bg-white px-4 py-3">
                                <span class="text-xs font-bold text-accent-800 tabular-nums">
                                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="text-sm font-semibold tracking-tight text-ink">{{ $pillar['name'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- MISI & TUJUAN --}}
                <div class="mt-10 space-y-8">
                    @foreach($pillars as $pillar)
                        <article class="reveal" data-reveal>
                            <h3 class="flex items-baseline gap-2.5 border-b border-slate-200 pb-2.5 text-base font-bold tracking-tight text-ink sm:text-lg">
                                <span class="text-accent-800 tabular-nums">{{ $loop->iteration }}.</span>
                                {{ $pillar['name'] }}
                            </h3>

                            <div class="mt-4 space-y-6 border-l border-slate-200 pl-4 sm:pl-6">
                                @foreach($pillar['missions'] as $mission)
                                    <div>
                                        <p class="text-[0.6875rem] font-semibold tracking-wide text-brand-700 uppercase">
                                            Misi {{ $loop->parent->iteration }}.{{ $loop->iteration }}
                                        </p>
                                        <p class="mt-1.5 text-pretty text-sm leading-relaxed font-semibold text-ink sm:text-[0.9375rem]">
                                            {{ $mission['title'] }}
                                        </p>

                                        <p class="mt-3 text-[0.6875rem] font-semibold tracking-wide text-ink-subtle uppercase">Tujuan</p>
                                        <ol class="mt-1.5 list-decimal space-y-1.5 pl-5 text-sm leading-relaxed text-ink-muted">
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
