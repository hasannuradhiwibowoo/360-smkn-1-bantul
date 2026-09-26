@extends('layouts.app')

@section('title', 'Organisasi Siswa | SMK Negeri 1 Bantul')
@section('meta_description', 'Organisasi siswa SMK Negeri 1 Bantul.')

@section('content')

    <x-page-hero title="Organisasi Siswa"
                 eyebrow="Lainnya"
                 subtitle="Organisasi dan kepengurusan siswa SMK Negeri 1 Bantul"
                 :items="['Lainnya' => null, 'Organisasi Siswa' => null]" />

    <section class="bg-surface-muted py-14 lg:py-20">
        <div class="container-page">
            <div class="mx-auto max-w-3xl">
                <h2 class="text-xl font-bold tracking-tight text-ink sm:text-2xl">
                    Daftar Organisasi Siswa
                </h2>

                <div class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50/80 text-xs font-semibold tracking-wide text-ink-subtle uppercase">
                            <tr>
                                <th scope="col" class="w-16 px-4 py-3.5">No</th>
                                <th scope="col" class="px-4 py-3.5">Nama Organisasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($organizations as $index => $organization)
                                <tr class="transition-colors hover:bg-slate-50/60">
                                    <td class="px-4 py-3.5 font-mono text-xs text-ink-subtle tabular-nums">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3.5 font-semibold text-ink">{{ $organization }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

@endsection
