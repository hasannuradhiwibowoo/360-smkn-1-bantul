@props(['alumni', 'class' => ''])

@php
    $fallback = asset('images/alumni-placeholder.svg');
    $href = route('informasi.lulusan-terbaik.show', $alumni);
    $programName = $alumni->major ?? $alumni->studyProgram?->name;
@endphp

<article {{ $attributes->merge(['class' => 'group h-full']) }}>
    <a href="{{ $href }}"
       class="flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-card transition duration-300 ease-out-expo hover:-translate-y-1 hover:shadow-card-hover focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700">
        {{-- Foto --}}
        <div class="relative overflow-hidden bg-slate-100">
            <img src="{{ $alumni->imageUrl('photo', $fallback) }}" data-fallback="{{ $fallback }}"
                 alt="Foto {{ $alumni->name }}" loading="lazy" decoding="async" width="480" height="360"
                 class="aspect-4/3 w-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-[1.04]">

            @if(!empty($alumni->categoryList()))
                <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5">
                    @foreach(array_slice($alumni->categoryList(), 0, 2) as $category)
                        <span class="inline-flex items-center rounded bg-brand-800/95 px-2 py-0.5 text-[0.6875rem] font-semibold tracking-wide text-white uppercase">
                            {{ $category }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Identitas --}}
        <div class="flex flex-1 flex-col p-4">
            <h3 class="text-[0.9375rem] font-bold leading-snug text-ink">
                {{ $alumni->name }}
            </h3>

            <p class="mt-1 text-xs text-ink-subtle">
                Lulusan {{ $alumni->graduation_year }}@if($programName) • {{ $programName }}@endif
            </p>

            {{-- Pencapaian utama: position/company atau judul pencapaian pertama --}}
            @php
                $topAchievement = $alumni->achievements->first();
            @endphp
            <p class="mt-2.5 text-sm font-semibold text-ink-muted">
                @if($alumni->current_position || $alumni->current_company)
                    {{ $alumni->current_position }}@if($alumni->current_company) — {{ $alumni->current_company }}@endif
                @elseif($topAchievement)
                    {{ $topAchievement->title }}
                @endif
            </p>

            <div class="mt-auto flex items-center gap-1.5 pt-3.5 text-sm font-semibold text-brand-700 transition group-hover:text-brand-800">
                Lihat Profil
                <x-icon name="arrow-right" class="h-4 w-4 transition-transform duration-300 ease-out-expo group-hover:translate-x-0.5" />
            </div>
        </div>
    </a>
</article>
