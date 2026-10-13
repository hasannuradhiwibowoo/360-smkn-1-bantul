@php
    $navigation = [
        ['label' => 'Dashboard', 'icon' => 'grid', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
        [
            'label' => 'Informasi',
            'icon' => 'document-text',
            'items' => [
                ['label' => 'Berita', 'icon' => 'document-text', 'route' => 'admin.news.index'],
                ['label' => 'Prestasi', 'icon' => 'trophy', 'route' => 'admin.achievements.index'],
                ['label' => 'Download', 'icon' => 'download', 'route' => 'admin.downloads.index'],
                ['label' => 'BLUD', 'icon' => 'briefcase', 'route' => 'admin.business-units.index'],
                ['label' => 'PKL', 'icon' => 'briefcase', 'route' => 'admin.pkl-partners.index'],
                [
                    'label' => 'Lulusan Terbaik',
                    'icon' => 'award',
                    'route' => 'admin.distinguished-alumni.index',
                    // Pencapaian hidup di dalam satu alumni, jadi keduanya harus
                    // menyorot menu yang sama.
                    'active' => ['admin.distinguished-alumni.index', 'admin.distinguished-alumni.achievements.*'],
                ],
            ],
        ],
        [
            'label' => 'Profil Sekolah',
            'icon' => 'building',
            'items' => [
                ['label' => 'Sarana Prasarana', 'icon' => 'cube', 'route' => 'admin.facilities.index'],
                ['label' => 'Teaching Factory', 'icon' => 'sparkles', 'route' => 'admin.teaching-factories.index'],
            ],
        ],
        [
            'label' => 'Halaman Join Us',
            'icon' => 'user',
            'items' => [
                ['label' => 'Konten Halaman', 'icon' => 'pencil', 'route' => 'admin.join-us.edit', 'params' => ['konten']],
                ['label' => 'Jurusan', 'icon' => 'academic-cap', 'route' => 'admin.study-programs.index'],
                ['label' => 'Mata Pelajaran', 'icon' => 'book', 'route' => 'admin.subjects.index'],
                ['label' => 'Organisasi', 'icon' => 'building', 'route' => 'admin.organizations.index'],
                ['label' => 'Guru', 'icon' => 'users', 'route' => 'admin.teachers.index'],
            ],
        ],
    ];
@endphp

<div class="fixed inset-y-0 left-0 z-50 w-72 border-r border-slate-200 bg-white transition-transform duration-300 ease-out-expo lg:translate-x-0"
     :class="(sidebar || wide) ? 'translate-x-0' : '-translate-x-full'"
     x-show="sidebar || wide"
     @keydown.escape.window="sidebar = false">

    {{-- Brand --}}
    <div class="flex h-16 items-center gap-3 border-b border-slate-200 px-5">
        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-700">
            <x-icon name="academic-cap" class="h-5 w-5 text-white" />
        </span>
        <div class="min-w-0">
            <p class="truncate text-sm font-bold tracking-tight text-ink">Panel Admin</p>
            <p class="truncate text-xs text-ink-subtle">SMK Negeri 1 Bantul</p>
        </div>
        <button type="button" @click="sidebar = false" class="ml-auto lg:hidden" aria-label="Tutup menu">
            <x-icon name="x" class="h-5 w-5 text-ink-muted" />
        </button>
    </div>

    {{-- Navigasi --}}
    <nav class="h-[calc(100vh-4rem)] overflow-y-auto px-3 py-4" data-lenis-prevent aria-label="Navigasi admin">
        <ul class="space-y-1">
            @foreach ($navigation as $item)
                @if (isset($item['route']))
                    <li>
                        <a href="{{ route($item['route']) }}"
                           @class([
                               'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors',
                               'bg-brand-700 text-white shadow-sm' => request()->routeIs($item['active']),
                               'text-ink-muted hover:bg-brand-50 hover:text-brand-800' => ! request()->routeIs($item['active']),
                           ])
                           @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                            <x-icon :name="$item['icon']" class="h-4.5 w-4.5 shrink-0" />
                            <span>{{ $item['label'] }}</span>
                        </a>
                    </li>
                @else
                    @php
                        // Kelompok ikut terbuka bila salah satu turunannya yang
                        // sedang aktif. 'active' ikut ikutannya supaya route
                        // bersarang (pencapaian alumni) tetap membuka grupnya.
                        $childPatterns = collect($item['items'])
                            ->flatMap(fn (array $child) => (array) ($child['active'] ?? $child['route']))
                            ->all();
                    @endphp
                    <li x-data="{ open: {{ request()->routeIs($childPatterns) ? 'true' : 'false' }} }">
                        <button type="button" @click="open = !open"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-ink transition-colors hover:bg-slate-50">
                            <x-icon :name="$item['icon']" class="h-4.5 w-4.5 shrink-0 text-ink-subtle" />
                            <span>{{ $item['label'] }}</span>
                            <x-icon name="chevron-down" class="ml-auto h-4 w-4 text-ink-subtle transition-transform duration-200"
                                     x-bind:class="open && 'rotate-180'" />
                        </button>

                        <ul class="mt-1 space-y-0.5 pl-4" x-show="open" x-collapse>
                            @foreach ($item['items'] as $child)
                                @php
                                    // routeIs() menerima array pola, jadi 'active'
                                    // boleh berupa satu nama atau beberapa.
                                    $isActive = request()->routeIs($child['active'] ?? $child['route']);
                                @endphp
                                <li>
                                    <a href="{{ route($child['route'], $child['params'] ?? []) }}"
                                       @class([
                                           'flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm transition-colors',
                                           'bg-brand-50 font-semibold text-brand-800' => $isActive,
                                           'text-ink-muted hover:bg-slate-50 hover:text-ink' => ! $isActive,
                                       ])
                                       @if ($isActive) aria-current="page" @endif>
                                        <x-icon :name="$child['icon']" class="h-4 w-4 shrink-0" />
                                        <span>{{ $child['label'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endif
            @endforeach
        </ul>
    </nav>
</div>

{{-- Overlay mobile — hanya untuk drawer di layar sempit.

     `sidebar && !wide`, bukan `sidebar` saja: x-show menulis display:block
     sebagai inline style, dan inline style mengalahkan kelas `lg:hidden`.
     Tanpa penjaga `!wide`, membuka menu di layar sempit lalu melebarkan
     jendela ke desktop akan meninggalkan lapisan gelap menutupi halaman. --}}
<div class="fixed inset-0 z-40 bg-ink/50 backdrop-blur-sm lg:hidden"
     x-show="sidebar && !wide"
     x-transition:enter="transition-opacity ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebar = false"
     x-cloak></div>
