@props(['achievement', 'variant' => 'card', 'class' => ''])

@php
    $fallback = asset('images/achievement-placeholder.svg');
    $levelBadge = $achievement->level;
    $rankText = trim(($achievement->rank ?? '').' — '.($achievement->competition_name ?? ''), ' —');
@endphp

@if($variant === 'row')
    <article {{ $attributes->merge(['class' => 'group card card-hover flex flex-col gap-0 overflow-hidden sm:flex-row '.trim($class)]) }}>
        <div class="relative w-full shrink-0 overflow-hidden bg-slate-100 sm:w-56 lg:w-64">
            <img src="{{ $achievement->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
                 alt="{{ $achievement->student_name }} — {{ $achievement->competition_name }}"
                 loading="lazy" decoding="async" width="400" height="300"
                 class="aspect-4/3 w-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-105 sm:h-full sm:aspect-auto">
        </div>

        <div class="flex min-w-0 flex-1 flex-col p-5">
            <div class="flex flex-wrap items-center gap-1.5">
                @if($levelBadge)
                    <span class="badge bg-accent-500 text-ink">{{ $levelBadge }}</span>
                @endif
                @if($achievement->studyProgram)
                    <span class="badge bg-brand-50 text-brand-700">{{ $achievement->studyProgram->short_name ?? $achievement->studyProgram->name }}</span>
                @endif
            </div>

            <h2 class="mt-2.5 text-base font-bold leading-snug text-ink sm:text-lg">
                {{ $achievement->student_name }}
            </h2>

            <p class="mt-0.5 text-xs text-ink-subtle">
                {{ $achievement->class_name ?? 'Kelas belum diisi' }}
                @if($achievement->teacher_name) · Guru: {{ $achievement->teacher_name }} @endif
            </p>

            <p class="mt-2.5 text-sm leading-relaxed text-ink-muted">
                {{ $achievement->competition_name }}
            </p>

            @if($achievement->description)
                <p class="mt-2 line-clamp-3-safe text-sm leading-relaxed text-ink-muted">
                    {{ $achievement->description }}
                </p>
            @endif

            <div class="mt-auto flex flex-wrap items-center gap-x-3 gap-y-1 pt-4 text-xs text-ink-subtle">
                @if($achievement->date)
                    <time datetime="{{ $achievement->date->toDateString() }}">{{ $achievement->date->translatedFormat('d M Y') }}</time>
                @endif
                @if($achievement->organizer)
                    <span aria-hidden="true">·</span>
                    <span>{{ $achievement->organizer }}</span>
                @endif
            </div>
        </div>
    </article>

@else
    <article {{ $attributes->merge(['class' => 'group relative overflow-hidden rounded-2xl bg-slate-900 '.trim($class)]) }}>
        <img src="{{ $achievement->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
             alt="{{ $achievement->student_name }} — {{ $achievement->competition_name }}"
             loading="lazy" decoding="async" width="600" height="400"
             class="h-52 w-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-105 sm:h-56">

        {{-- Desktop: overlay on hover. Mobile: selalu tampil di bawah gambar. --}}
        <div class="pointer-events-none absolute inset-0 hidden bg-gradient-to-t from-slate-950 via-slate-950/70 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100 sm:block">
            <div class="absolute inset-x-0 bottom-0 translate-y-3 p-5 transition-transform duration-300 ease-out-expo group-hover:translate-y-0">
                <div class="flex flex-wrap items-center gap-1.5">
                    @if($levelBadge)
                        <span class="badge bg-accent-500 text-ink">{{ $levelBadge }}</span>
                    @endif
                    @if($achievement->rank)
                        <span class="badge bg-white/20 text-white">{{ $achievement->rank }}</span>
                    @endif
                </div>
                <h3 class="mt-2.5 text-base font-bold leading-snug text-white">{{ $achievement->student_name }}</h3>
                <p class="mt-1 text-xs text-slate-300">
                    {{ $achievement->studyProgram?->name ?? 'Program keahlian akan diisi melalui admin' }}
                </p>
                <p class="mt-1.5 line-clamp-2-safe text-xs leading-relaxed text-slate-400">
                    {{ $achievement->competition_name }}
                </p>
            </div>
        </div>

        {{-- Mobile / always-visible caption --}}
        <div class="bg-white p-4 sm:hidden">
            @if($levelBadge)
                <span class="badge bg-accent-100 text-accent-800">{{ $levelBadge }}</span>
            @endif
            <h3 class="mt-1.5 text-sm font-semibold leading-snug text-ink">{{ $achievement->student_name }}</h3>
            <p class="mt-0.5 text-xs text-ink-subtle">
                {{ $achievement->class_name ?? 'Kelas belum diisi' }}
                @if($achievement->studyProgram) · {{ $achievement->studyProgram->short_name }} @endif
            </p>
            <p class="mt-1.5 line-clamp-2-safe text-xs leading-relaxed text-ink-muted">
                {{ $rankText }}
            </p>
        </div>
    </article>
@endif
