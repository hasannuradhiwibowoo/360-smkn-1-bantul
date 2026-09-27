@php
    $contact = $school['contact'] ?? [];
    $socials = $school['socials'] ?? [];
    $phone = $contact['phone'] ?? null;
    $address = $contact['address'] ?? null;
    $mapEmbed = $contact['map_embed'] ?? null;
    $mapUrl = $contact['map_url'] ?? null;

    /* Footer menampilkan 5 logo aplikasi (SVG, bukan gambar) termasuk WhatsApp. */
    $footerApps = collect($socials)
        ->map(fn (array $social): array => [
            'name' => $social['name'],
            'handle' => $social['handle'],
            'url' => $social['url'],
            'icon' => $social['icon'],
            'brand' => match ($social['icon']) {
                'youtube' => '#FF0000',
                'instagram' => 'linear-gradient(45deg,#F58529,#DD2A7B,#8134AF,#515BD4)',
                'twitter' => '#000000',
                'tiktok' => '#010101',
                default => '#1d4ed8',
            },
        ])
        ->push([
            'name' => 'WhatsApp',
            'handle' => $phone,
            'url' => 'https://wa.me/'.preg_replace('/[^0-9]/', '', (string) ($contact['whatsapp'] ?? $phone)),
            'icon' => 'whatsapp',
            'brand' => '#25D366',
        ])
        ->all();

    $quickLinks = [
        ['label' => 'Sejarah', 'href' => route('profil.sejarah')],
        ['label' => 'Sarana Prasarana', 'href' => route('profil.sarana-prasarana')],
        ['label' => 'Visi & Misi', 'href' => route('profil.visi-misi')],
        ['label' => 'Struktur Organisasi', 'href' => route('profil.struktur-organisasi')],
        ['label' => 'Teaching Factory', 'href' => route('profil.teaching-factory')],
    ];
@endphp

<footer class="mt-auto bg-surface-inverted text-slate-300">
    <div class="container-page py-12 lg:py-16">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-3 lg:gap-12">
            {{-- KONTAK --}}
            <div>
                <h2 class="text-sm font-bold tracking-widest text-white uppercase">Kontak</h2>

                <address class="mt-6 space-y-4 text-sm not-italic">
                    @if($phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"
                           class="flex items-start gap-3 text-slate-300 transition hover:text-white">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/5 text-brand-400">
                                <x-icon name="phone" class="h-5 w-5" />
                            </span>
                            <span>
                                <span class="block text-xs font-semibold tracking-wide text-slate-500 uppercase">Nomor Telepon</span>
                                <span class="block font-semibold text-white">{{ $phone }}</span>
                            </span>
                        </a>
                    @endif

                    @if($address)
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/5 text-brand-400">
                                <x-icon name="map-pin" class="h-5 w-5" />
                            </span>
                            <span class="min-w-0">
                                <span class="block text-xs font-semibold tracking-wide text-slate-500 uppercase">Alamat</span>
                                <span class="block leading-relaxed text-slate-300">{{ $address }}</span>
                            </span>
                        </div>
                    @endif
                </address>

                @if($footerApps)
                    <div class="mt-7 flex flex-wrap gap-2.5">
                        @foreach($footerApps as $app)
                            <a href="{{ $app['url'] }}" target="_blank" rel="noopener noreferrer"
                               aria-label="{{ $app['name'] }}" title="{{ $app['name'] }} — {{ $app['handle'] }}"
                               class="inline-flex h-11 w-11 items-center justify-center rounded-xl text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md"
                               style="background: {{ $app['brand'] }}">
                                <x-icon :name="$app['icon']" class="h-5.5 w-5.5" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- NAVIGASI SINGKAT --}}
            <div>
                <h2 class="text-sm font-bold tracking-widest text-white uppercase">Navigasi Singkat</h2>
                <ul class="mt-6 space-y-2.5">
                    @foreach($quickLinks as $link)
                        <li>
                            <a href="{{ $link['href'] }}"
                               class="text-sm text-slate-400 transition hover:text-white">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- PETA SEKOLAH --}}
            <div>
                <h2 class="text-sm font-bold tracking-widest text-white uppercase">Peta Sekolah</h2>

                <div class="mt-6 overflow-hidden rounded-2xl border border-white/10 bg-white/5">
                    @if($mapEmbed)
                        <iframe src="{{ $mapEmbed }}" title="Peta lokasi SMK Negeri 1 Bantul"
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                class="h-56 w-full border-0"></iframe>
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
