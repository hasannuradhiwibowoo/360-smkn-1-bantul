@extends('layouts.app')

@section('title', 'Organisasi Siswa | SMK Negeri 1 Bantul')
@section('meta_description', 'Organisasi siswa SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="Organisasi Siswa"
                 eyebrow="Lainnya"
                 subtitle="Organisasi dan kepengurusan siswa SMK Negeri 1 Bantul"
                 :items="['Lainnya' => null, 'Organisasi Siswa' => null]" />

    <section class="bg-surface-muted py-10 lg:py-14">
        <div class="container-page">
            <div class="max-w-3xl">
                <div class="flex items-baseline justify-between gap-4 border-b border-slate-200 pb-3">
                    <h2 class="text-lg font-bold tracking-tight text-ink sm:text-xl">
                        Daftar Organisasi Siswa
                    </h2>
                    <span class="shrink-0 text-xs text-ink-subtle tabular-nums">
                        {{ count($organizations) }} organisasi
                    </span>
                </div>

                <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-white">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-ink-muted">
                            <tr>
                                <th scope="col" class="w-14 px-4 py-3">No</th>
                                <th scope="col" class="px-4 py-3">Nama Organisasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($organizations as $index => $organization)
                                <tr class="transition-colors hover:bg-slate-50">
                                    <td class="px-4 py-3 text-xs text-ink-subtle tabular-nums">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 font-medium text-ink">{{ $organization }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

@endsection
