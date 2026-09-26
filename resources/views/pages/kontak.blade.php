@extends('layouts.app')

@section('title', 'Kontak | SMK Negeri 1 Bantul')
@section('meta_description', 'Telepon, email, media sosial, dan lokasi resmi SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="Kontak"
                 eyebrow="Hubungi Kami"
                 subtitle="Kontak dan lokasi resmi sekolah"
                 :items="['Kontak' => null]" />

    <section class="bg-white py-14 lg:py-20">
        <div class="container-page">
            <div class="grid gap-8 lg:grid-cols-2 lg:gap-10">
                {{-- KONTAK --}}
                <div>
                    <x-card :hover="false" class="p-6">
                        <h2 class="text-base font-bold tracking-tight text-ink">Kontak Sekolah</h2>

                        <address class="mt-5 space-y-5 not-italic">
                            @if($contact['phone'] ?? null)
                                <div class="flex items-start gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                                        <x-icon name="phone" class="h-5 w-5" />
                                    </span>
                                    <div>
                                        <p class="text-xs font-semibold tracking-wide text-ink-subtle uppercase">Nomor Telepon</p>
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}"
                                           class="mt-0.5 block text-sm font-semibold text-ink transition hover:text-brand-700">
                                            {{ $contact['phone'] }}
                                        </a>
                                    </div>
                                </div>
                            @endif

                            @if($contact['email'] ?? null)
                                <div class="flex items-start gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700">
                                        <x-icon name="mail" class="h-5 w-5" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold tracking-wide text-ink-subtle uppercase">Email</p>
                                        <a href="mailto:{{ $contact['email'] }}"
                                           class="mt-0.5 block break-all text-sm font-semibold text-ink transition hover:text-brand-700">
                                            {{ $contact['email'] }}
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </address>
                    </x-card>

                    @if($socials)
                        <x-card :hover="false" class="mt-6 p-6">
                            <h2 class="text-base font-bold tracking-tight text-ink">Media Sosial</h2>
                            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                                @foreach($socials as $social)
                                    <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                       class="group flex items-center gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-card">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white">
                                            <x-icon :name="$social['icon']" class="h-5 w-5" />
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-sm font-semibold text-ink">{{ $social['name'] }}</span>
                                            <span class="block truncate text-xs text-ink-subtle">{{ $social['handle'] }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </div>
                        </x-card>
                    @endif
                </div>

                {{-- PETA --}}
                <div>
                    <x-card :hover="false" class="overflow-hidden p-0">
                        @if($contact['map_embed'] ?? null)
                            <iframe src="{{ $contact['map_embed'] }}" title="Peta lokasi SMK Negeri 1 Bantul"
                                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                    class="h-80 w-full border-0 sm:h-[28rem]"></iframe>
                        @endif
                    </x-card>

                    @if($contact['map_url'] ?? null)
                        <x-button :href="$contact['map_url']" variant="outline" size="md" icon="map-pin" class="mt-4" target="_blank" rel="noopener noreferrer">
                            Buka lokasi di Google Maps
                        </x-button>
                    @endif
                </div>
            </div>
        </div>
    </section>

@endsection
