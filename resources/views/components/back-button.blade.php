@props(['href', 'label' => 'Kembali'])

{{-- Tombol kembali: memakai riwayat browser bila halaman sebelumnya masih
     berasal dari situs ini; jika tidak, tautan cadangan (halaman daftar)
     yang dipakai sehingga tetap bekerja tanpa JavaScript. --}}
<a href="{{ $href }}"
   onclick="if (document.referrer && new URL(document.referrer, location.href).origin === location.origin) { event.preventDefault(); window.history.back(); }"
   class="inline-flex items-center gap-1.5 rounded-[0.625rem] border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-ink-muted transition-colors duration-200 hover:border-brand-300 hover:text-brand-800">
    <x-icon name="arrow-left" class="h-3.5 w-3.5" />
    <span>{{ $label }}</span>
</a>
