@extends('layouts.app')

@section('title', 'Kontak | SMK Negeri 1 Bantul')
@section('meta_description', 'Telepon, email, media sosial, dan lokasi resmi SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="Kontak"
                 eyebrow="Hubungi Kami"
                 subtitle="Kontak dan lokasi resmi sekolah"
                 :items="['Kontak' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">
            <div class="grid gap-8 lg:grid-cols-12 lg:gap-10">
                {{-- KONTAK --}}
                <div class="lg:col-span-5">
                    <h2 class="text-xs font-semibold tracking-[0.14em] text-brand-700 uppercase">Kontak Sekolah</h2>

                    <address class="mt-4 space-y-4 not-italic">
                        @if($contact['phone'] ?? null)
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-brand-50 text-brand-700">
                                    <x-icon name="phone" class="h-4 w-4" />
                                </span>
                                <div>
                                    <p class="text-xs text-ink-subtle">Nomor Telepon</p>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone']) }}"
                                       class="mt-0.5 block text-sm font-semibold text-ink transition hover:text-brand-700">
                                        {{ $contact['phone'] }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if($contact['email'] ?? null)
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-brand-50 text-brand-700">
                                    <x-icon name="mail" class="h-4 w-4" />
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs text-ink-subtle">Email</p>
                                    <a href="mailto:{{ $contact['email'] }}"
                                       class="mt-0.5 block break-all text-sm font-semibold text-ink transition hover:text-brand-700">
                                        {{ $contact['email'] }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if($contact['address'] ?? null)
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-brand-50 text-brand-700">
                                    <x-icon name="map-pin" class="h-4 w-4" />
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs text-ink-subtle">Alamat</p>
                                    <p class="mt-0.5 text-sm leading-relaxed text-ink">{{ $contact['address'] }}</p>
                                </div>
                            </div>
                        @endif
                    </address>

                    @if($socials)
                        <h2 class="mt-8 text-xs font-semibold tracking-[0.14em] text-brand-700 uppercase">Media Sosial</h2>
                        <div class="mt-4 grid gap-2 sm:grid-cols-2">
                            @foreach($socials as $social)
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="group flex items-center gap-3 rounded-lg border border-slate-200 px-3 py-2.5 transition-colors hover:border-brand-300">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-brand-50 text-brand-700 transition group-hover:bg-brand-700 group-hover:text-white">
                                        <x-icon :name="$social['icon']" class="h-4 w-4" />
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-medium text-ink">{{ $social['name'] }}</span>
                                        <span class="block truncate text-xs text-ink-subtle">{{ $social['handle'] }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- PETA --}}
                <div class="lg:col-span-7">
                    @if($contact['map_embed'] ?? null)
                        <div class="overflow-hidden rounded-xl border border-slate-200">
                            <iframe src="{{ $contact['map_embed'] }}" title="Peta lokasi SMK Negeri 1 Bantul"
                                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                    class="h-80 w-full border-0 sm:h-[26rem]"></iframe>
                        </div>
                    @endif

                    @if($contact['map_url'] ?? null)
                        <x-button :href="$contact['map_url']" variant="outline" size="sm" icon="map-pin" class="mt-3" target="_blank" rel="noopener noreferrer">
                            Buka lokasi di Google Maps
                        </x-button>
                    @endif
                </div>
            </div>
        </div>
    </section>

@endsection
