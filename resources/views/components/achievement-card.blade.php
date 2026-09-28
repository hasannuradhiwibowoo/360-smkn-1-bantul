@props(['achievement', 'variant' => 'card', 'class' => ''])

@php
    $fallback = asset('images/achievement-placeholder.svg');
    $levelBadge = $achievement->level;
    $rankText = trim(($achievement->rank ?? '').' — '.($achievement->competition_name ?? ''), ' —');
@endphp

@if($variant === 'row')
    <article {{ $attributes->merge(['class' => 'group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white transition-colors duration-300 hover:border-brand-300 sm:flex-row '.trim($class)]) }}>
        <div class="relative w-full shrink-0 overflow-hidden bg-slate-100 sm:w-48 lg:w-56">
            <img src="{{ $achievement->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
                 alt="{{ $achievement->student_name }} — {{ $achievement->competition_name }}"
                 loading="lazy" decoding="async" width="400" height="300"
                 class="aspect-4/3 w-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-[1.03] sm:h-full sm:aspect-auto">
        </div>

        <div class="flex min-w-0 flex-1 flex-col p-4">
            <div class="flex flex-wrap items-center gap-1.5">
                @if($levelBadge)
                    <span class="badge bg-accent-400 text-brand-950">{{ $levelBadge }}</span>
                @endif
                @if($achievement->studyProgram)
                    <span class="badge bg-brand-50 text-brand-800">{{ $achievement->studyProgram->short_name ?? $achievement->studyProgram->name }}</span>
                @endif
            </div>

            <h2 class="mt-2 text-[0.9375rem] font-semibold leading-snug text-ink sm:text-base">
                {{ $achievement->student_name }}
            </h2>

            <p class="mt-0.5 text-xs text-ink-subtle">
                {{ $achievement->class_name ?? 'Kelas belum diisi' }}
                @if($achievement->teacher_name) · Guru: {{ $achievement->teacher_name }} @endif
            </p>

            <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                {{ $achievement->competition_name }}
                @if($achievement->rank)
                    <span class="text-ink">— {{ $achievement->rank }}</span>
                @endif
            </p>

            <div class="mt-auto flex flex-wrap items-center gap-x-2.5 gap-y-1 pt-3 text-xs text-ink-subtle">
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
    <article {{ $attributes->merge(['class' => 'group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white '.trim($class)]) }}>
        <div class="relative overflow-hidden bg-slate-100">
            <img src="{{ $achievement->imageUrl('image', $fallback) }}" data-fallback="{{ $fallback }}"
                 alt="{{ $achievement->student_name }} — {{ $achievement->competition_name }}"
                 loading="lazy" decoding="async" width="600" height="400"
                 class="aspect-4/3 w-full object-cover transition-transform duration-700 ease-out-expo group-hover:scale-[1.03]">

            @if($levelBadge)
                <span class="badge absolute top-3 left-3 bg-accent-400 text-brand-950">{{ $levelBadge }}</span>
            @endif
        </div>

        <div class="flex flex-1 flex-col p-4">
            <h3 class="text-[0.9375rem] font-semibold leading-snug text-ink">{{ $achievement->student_name }}</h3>
            <p class="mt-0.5 text-xs text-ink-subtle">
                {{ $achievement->class_name ?? 'Kelas belum diisi' }}
                @if($achievement->studyProgram) · {{ $achievement->studyProgram->short_name }} @endif
            </p>
            <p class="mt-2 line-clamp-2-safe text-sm leading-relaxed text-ink-muted">
                {{ $rankText }}
            </p>

            @if($achievement->date)
                <time datetime="{{ $achievement->date->toDateString() }}"
                      class="mt-auto pt-3 text-xs text-ink-subtle">{{ $achievement->date->translatedFormat('d M Y') }}</time>
            @endif
        </div>
    </article>
@endif
