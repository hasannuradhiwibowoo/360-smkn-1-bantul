@php
    $contact = $school['contact'] ?? [];
    $socials = $school['socials'] ?? [];
    $phone = $contact['phone'] ?? null;
    $email = $contact['email'] ?? null;
    $mapEmbed = $contact['map_embed'] ?? null;
    $mapUrl = $contact['map_url'] ?? null;
@endphp

<footer class="mt-auto bg-surface-inverted text-slate-300">
    <div class="container-page py-12 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-2 lg:gap-12">
            {{-- KONTAK --}}
            <div>
                <h2 class="text-sm font-bold tracking-widest text-white uppercase">Kontak</h2>

                <address class="mt-6 space-y-4 text-sm not-italic">
                    @if($phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"
                           class="flex items-center gap-3 text-slate-300 transition hover:text-white">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/5 text-brand-400">
                                <x-icon name="phone" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="block text-xs font-semibold tracking-wide text-slate-500 uppercase">Nomor Telepon</span>
                                <span class="block font-semibold text-white">{{ $phone }}</span>
                            </span>
                        </a>
                    @endif

                    @if($email)
                        <a href="mailto:{{ $email }}"
                           class="flex items-center gap-3 text-slate-300 transition hover:text-white">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/5 text-brand-400">
                                <x-icon name="mail" class="h-5 w-5" />
                            </span>
                            <span class="min-w-0">
                                <span class="block text-xs font-semibold tracking-wide text-slate-500 uppercase">Email</span>
                                <span class="block break-all font-semibold text-white">{{ $email }}</span>
                            </span>
                        </a>
                    @endif
                </address>

                @if($socials)
                    <div class="mt-7">
                        <p class="text-xs font-semibold tracking-widest text-slate-500 uppercase">Media Sosial</p>
                        <div class="mt-3 flex flex-wrap gap-2.5">
                            @foreach($socials as $social)
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                   aria-label="{{ $social['name'] }}" title="{{ $social['name'] }} — {{ $social['handle'] }}"
                                   class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/5 text-slate-300 transition-all duration-200 hover:-translate-y-0.5 hover:bg-white/10 hover:text-white">
                                    <x-icon :name="$social['icon']" class="h-5 w-5" />
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- PETA SEKOLAH --}}
            <div>
                <h2 class="text-sm font-bold tracking-widest text-white uppercase">Peta Sekolah</h2>

                <div class="mt-6 overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                    @if($mapEmbed)
                        <iframe src="{{ $mapEmbed }}" title="Peta lokasi SMK Negeri 1 Bantul"
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                class="h-56 w-full border-0 sm:h-64"></iframe>
                    @endif
                </div>

                @if($mapUrl)
                    <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer"
                       class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand-300 transition hover:text-white">
                        <x-icon name="map-pin" class="h-4 w-4" />
                        Buka lokasi di Google Maps
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-page flex flex-col items-center justify-between gap-2 py-5 text-xs text-slate-500 sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ $school['identity']['name'] ?? 'SMK Negeri 1 Bantul' }}. Seluruh hak cipta dilindungi.</p>
            <p>Dibangun dengan Laravel</p>
        </div>
    </div>
</footer>
