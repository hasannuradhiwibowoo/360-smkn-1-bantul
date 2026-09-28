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

<footer class="mt-auto bg-surface-inverted text-slate-400">
    <div class="container-page py-10 lg:py-12">
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3 lg:gap-10">
            {{-- KONTAK --}}
            <div>
                <h2 class="text-xs font-semibold tracking-[0.14em] text-white uppercase">Kontak</h2>

                <address class="mt-4 space-y-3.5 text-sm not-italic">
                    @if($phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"
                           class="flex items-start gap-3 text-slate-300 transition hover:text-white">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-white/5 text-brand-300">
                                <x-icon name="phone" class="h-4 w-4" />
                            </span>
                            <span>
                                <span class="block text-xs text-slate-500">Nomor Telepon</span>
                                <span class="block font-medium text-white">{{ $phone }}</span>
                            </span>
                        </a>
                    @endif

                    @if($address)
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-white/5 text-brand-300">
                                <x-icon name="map-pin" class="h-4 w-4" />
                            </span>
                            <span class="min-w-0">
                                <span class="block text-xs text-slate-500">Alamat</span>
                                <span class="block leading-relaxed text-slate-300">{{ $address }}</span>
                            </span>
                        </div>
                    @endif
                </address>

                @if($footerApps)
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach($footerApps as $app)
                            <a href="{{ $app['url'] }}" target="_blank" rel="noopener noreferrer"
                               aria-label="{{ $app['name'] }}" title="{{ $app['name'] }} — {{ $app['handle'] }}"
                               class="inline-flex h-9 w-9 items-center justify-center rounded-md text-white transition-opacity duration-200 hover:opacity-85"
                               style="background: {{ $app['brand'] }}">
                                <x-icon :name="$app['icon']" class="h-4.5 w-4.5" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- NAVIGASI SINGKAT --}}
            <div>
                <h2 class="text-xs font-semibold tracking-[0.14em] text-white uppercase">Navigasi Singkat</h2>
                <ul class="mt-4 space-y-2">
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
                <h2 class="text-xs font-semibold tracking-[0.14em] text-white uppercase">Peta Sekolah</h2>

                @if($mapEmbed)
                    <div class="mt-4 overflow-hidden rounded-lg border border-white/10">
                        <iframe src="{{ $mapEmbed }}" title="Peta lokasi SMK Negeri 1 Bantul"
                                loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                class="h-44 w-full border-0"></iframe>
                    </div>
                @endif

                @if($mapUrl)
                    <a href="{{ $mapUrl }}" target="_blank" rel="noopener noreferrer"
                       class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-brand-300 transition hover:text-white">
                        <x-icon name="map-pin" class="h-3.5 w-3.5" />
                        Buka lokasi di Google Maps
                        <x-icon name="arrow-up-right" class="h-3 w-3" />
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-page flex flex-col items-center justify-between gap-1.5 py-4 text-xs text-slate-500 sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ $school['identity']['name'] ?? 'SMK Negeri 1 Bantul' }}. Seluruh hak cipta dilindungi.</p>
            <p>Dibangun dengan Laravel</p>
        </div>
    </div>
</footer>
