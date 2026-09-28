@extends('layouts.app')

@section('title', 'Berkas SPMB | SMK Negeri 1 Bantul')
@section('meta_description', 'Daftar berkas dan formulir pendaftaran peserta didik baru (SPMB) SMK Negeri 1 Bantul yang dapat diunduh.')

@section('content')

    <x-page-hero title="Berkas SPMB"
                 eyebrow="Informasi"
                 subtitle="Dokumen pendukung pendaftaran peserta didik baru"
                 :items="['Informasi' => route('informasi.index'), 'Berkas SPMB' => null]" />

    <section class="bg-white py-10 lg:py-14">
        <div class="container-page">
            <div class="flex items-baseline justify-between gap-3 border-b border-slate-200 pb-3">
                <h2 class="text-lg font-bold tracking-tight text-ink">Daftar Berkas SPMB</h2>
                <p class="text-xs text-ink-subtle">{{ $downloads->total() }} berkas</p>
            </div>

            @if($downloads->isNotEmpty())
                <div class="mt-5 overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[44rem] text-left text-sm">
                            <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-ink-muted">
                                <tr>
                                    <th scope="col" class="w-14 px-4 py-3">No</th>
                                    <th scope="col" class="px-4 py-3">Nama Berkas</th>
                                    <th scope="col" class="px-4 py-3">Kategori</th>
                                    <th scope="col" class="px-4 py-3 whitespace-nowrap">Tanggal</th>
                                    <th scope="col" class="px-4 py-3 whitespace-nowrap">Ukuran</th>
                                    <th scope="col" class="px-4 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($downloads as $index => $file)
                                    <tr class="transition-colors hover:bg-slate-50">
                                        <td class="px-4 py-3 text-xs text-ink-subtle tabular-nums">
                                            {{ $downloads->firstItem() + $index }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="flex items-center gap-2.5">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md bg-brand-50 text-brand-700">
                                                    <x-icon name="upload" class="h-4 w-4" />
                                                </span>
                                                <span class="min-w-0">
                                                    <span class="block font-medium text-ink">{{ $file->title }}</span>
                                                    @if($file->extension)
                                                        <span class="block text-xs text-ink-subtle uppercase">{{ $file->extension }}</span>
                                                    @endif
                                                </span>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($file->category)
                                                <span class="badge bg-slate-100 text-ink-muted">{{ $file->category }}</span>
                                            @else
                                                <span class="text-ink-subtle">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-ink-muted">
                                            {{ $file->uploaded_at?->translatedFormat('d M Y') ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-ink-muted">
                                            {{ $file->humanSize() }}
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('informasi.download.file', $file) }}"
                                               class="btn btn-outline btn-sm" aria-label="Unduh {{ $file->title }}">
                                                <x-icon name="download" class="h-3.5 w-3.5" />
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
                <x-empty-state class="mt-5" icon="upload"
                              message="Belum ada berkas SPMB yang tersedia."
                              hint="Berkas akan ditampilkan di sini setelah diunggah melalui admin." />
            @endif
        </div>
    </section>

@endsection
