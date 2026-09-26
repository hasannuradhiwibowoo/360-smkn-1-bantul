@extends('layouts.app')

@section('title', 'Download | SMK Negeri 1 Bantul')
@section('meta_description', 'Kumpulan dokumen, formulir, dan berkas resmi SMK Negeri 1 Bantul yang dapat diunduh.')

@section('content')

    <x-page-hero title="Download"
                 eyebrow="Informasi"
                 subtitle="Berkas dan dokumen resmi sekolah"
                 :items="['Informasi' => route('informasi.index'), 'Download' => null]" />

    <section class="bg-white py-12 lg:py-16">
        <div class="container-page">

            {{-- Pencarian (opsional) --}}
            <form method="GET" action="{{ route('informasi.download') }}"
                  class="flex flex-wrap items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50/70 p-3">
                <div class="relative min-w-0 flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center">
                        <x-icon name="search" class="h-4 w-4 text-ink-subtle" />
                    </span>
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                           placeholder="Cari nama berkas..." class="form-input pl-9">
                </div>
                <select name="category" class="form-select w-auto">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <select name="year" class="form-select w-auto">
                    <option value="">Semua tahun</option>
                    @foreach($years as $year)
                        <option value="{{ $year }}" @selected((string) ($filters['year'] ?? '') === (string) $year)>{{ $year }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="search" class="h-4 w-4" />
                    <span>Cari</span>
                </button>
                @if(array_filter($filters))
                    <a href="{{ route('informasi.download') }}" class="btn btn-ghost btn-sm">Reset</a>
                @endif
            </form>

            <div class="mt-8 flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold tracking-tight text-ink sm:text-xl">Daftar Berkas</h2>
                <p class="text-sm text-ink-muted">
                    <span class="font-semibold text-ink">{{ $downloads->total() }}</span> berkas
                </p>
            </div>

            @if($downloads->isNotEmpty())
                <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[48rem] text-left text-sm">
                            <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold tracking-wide text-ink-subtle uppercase">
                                <tr>
                                    <th scope="col" class="w-14 px-4 py-3.5">No</th>
                                    <th scope="col" class="px-4 py-3.5">Nama Berkas</th>
                                    <th scope="col" class="px-4 py-3.5">Kategori</th>
                                    <th scope="col" class="px-4 py-3.5 whitespace-nowrap">Tanggal Upload</th>
                                    <th scope="col" class="px-4 py-3.5 whitespace-nowrap">Ukuran</th>
                                    <th scope="col" class="px-4 py-3.5 text-right">Download</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($downloads as $index => $file)
                                    <tr class="transition-colors hover:bg-slate-50/60">
                                        <td class="px-4 py-3.5 font-mono text-xs text-ink-subtle tabular-nums">
                                            {{ $downloads->firstItem() + $index }}
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span class="flex items-center gap-2.5">
                                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-700">
                                                    <x-icon name="document" class="h-4.5 w-4.5" />
                                                </span>
                                                <span class="min-w-0">
                                                    <span class="block font-semibold text-ink">{{ $file->title }}</span>
                                                    @if($file->extension)
                                                        <span class="block text-xs text-ink-subtle uppercase">{{ $file->extension }}</span>
                                                    @endif
                                                </span>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            @if($file->category)
                                                <span class="badge bg-slate-100 text-ink-muted">{{ $file->category }}</span>
                                            @else
                                                <span class="text-ink-subtle">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-ink-muted">
                                            {{ $file->uploaded_at?->translatedFormat('d M Y') ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3.5 whitespace-nowrap text-ink-muted">
                                            {{ $file->humanSize() }}
                                        </td>
                                        <td class="px-4 py-3.5 text-right">
                                            <a href="{{ route('informasi.download.file', $file) }}"
                                               class="btn btn-outline btn-sm" aria-label="Unduh {{ $file->title }}">
                                                <x-icon name="download" class="h-4 w-4" />
                                                <span>Unduh</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <x-pagination :paginator="$downloads" />
            @else
                <x-empty-state class="mt-6" icon="download"
                              message="Belum ada berkas yang tersedia."
                              hint="Dokumen resmi akan ditambahkan melalui menu Download." />
            @endif
        </div>
    </section>

@endsection
