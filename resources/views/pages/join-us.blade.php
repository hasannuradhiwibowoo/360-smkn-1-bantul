@extends('layouts.app')

{{--
    Halaman Join Us — versi Laravel dari join-us.html (uji-coba).

    Tata letak, gaya, dan perilaku diambil apa adanya dari uji-coba.
    Teksnya (hero, statistik, alur, keunggulan, FAQ, ajakan) diambil dari
    setting grup "join_us" yang diubah lewat admin.join-us, dengan
    config('school.join_us_*') sebagai nilai awal. Kartu jurusan, guru
    pengajarnya, dan kartu organisasi semuanya dibaca dari database
    (study_programs, teachers, organizations) sehingga bisa diubah lewat
    admin.study-programs, admin.teachers, dan admin.organizations.
--}}

@section('title', 'Join Us | SMK Negeri 1 Bantul')
@section('meta_description', 'Calon siswa & orang tua: kenali SMK Negeri 1 Bantul, delapan jurusan, guru, organisasi, dan alur pendaftaran SPMB.')

{{-- Hero-nya berlatar biru tua, jadi navbar dibuat transparan lalu memutih saat digulir. --}}
@section('dark-hero', true)

@push('head')
    {{-- Font Awesome dipakai ±83 ikon di halaman ini, termasuk 3 pseudo-element
         di join-us.css yang mengambil glyph lewat font-family "Font Awesome 6 Free"
         (::after pada summary FAQ dan ::before pada daftar centang jurusan).
         Jadi stylesheet ini wajib dimuat, bukan sekadar pemanis. --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap">

    {{-- Dimuat SETELAH app.css dan font bawaan layout.
         Aturan di berkas ini sengaja tidak dibungkus @layer, sedangkan Tailwind v4
         menaruh gayanya di dalam @layer base/components/utilities. Gaya tanpa layer
         selalu menang atas gaya berlayer, sehingga 19 nama kelas yang dipakai kedua
         berkas (join-hero, org-card, normada-card, dst.) konsisten memakai versi
         halaman ini tanpa perlu !important. --}}
    <link rel="stylesheet" href="{{ asset('css/join-us.css') }}">

    {{-- Rotasi dek guru bergantung pada tema terang; kunci agar tidak ikut gelap. --}}
    <meta name="color-scheme" content="light">
@endpush

@section('content')
    <div class="join-us-page">
        @include('pages.partials.join-us-page')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/join-us.js') }}" defer></script>
@endpush

@push('head')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "School",
    "name": "SMK Negeri 1 Bantul",
    "description": "Sekolah menengah kejuruan negeri di Bantul, Daerah Istimewa Yogyakarta. Terakreditasi A dan SMK Pusat Keunggulan, dengan 8 program keahlian vokasi, praktik industri, sertifikasi kompetensi BNSP, serta bimbingan kerja dan perguruan tinggi.",
    "address": {
        "@type": "PostalAddress",
        "addressLocality": "Bantul",
        "addressRegion": "Daerah Istimewa Yogyakarta",
        "addressCountry": "ID"
    },
    "accreditationRating": "A",
    "numberOfStudents": 576
}
</script>
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        @foreach ($faq as $index => $item)
            {
                "@type": "Question",
                "name": @json($item['question']),
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": @json($item['answer'])
                }
            }@if (! $loop->last),@endif
        @endforeach
    ]
}
</script>
@endpush
