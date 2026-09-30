{{--
    Satu input pada formulir konten Join Us.

    Dipakai dua kali oleh edit.blade.php: sekali untuk field biasa, sekali di
    dalam @for untuk field berulang. Parameter:

      $field      key setting (mis. hero_title atau benefit_0_title)
      $value      nilai sekarang
      $label      label yang tampil di atas input
      $longFields daftar key yang memakai textarea
      $urlFields  daftar key yang isinya tautan

    Tidak ada `required`: semua field boleh dikosongkan, dan controller
    menyimpan string kosong untuk key yang tidak dikirim.

    Field tautan memakai type="text", BUKAN type="url". Alasannya penting:
    tombol hero menautkan anchor dalam halaman ("#join-jurusan"), dan
    type="url" menolaknya sebagai tidak valid — browser lalu memblokir submit
    SELURUH formulir tanpa suara, sehingga tidak satu pun perubahan tersimpan.
    Validasi tautan dikerjakan di server lewat JoinUsSetting::isValidLink(),
    yang menerima URL lengkap, path relatif, dan anchor. inputmode="url" tetap
    dipakai supaya papan ketik di HP sesuai.
--}}
@php
    $isLong = in_array($field, $longFields, true);
    $isLink = in_array($field, $urlFields, true);
    $inputId = 'field-'.$field;
@endphp

<div class="{{ $isLong ? 'sm:col-span-2' : '' }}">
    <label for="{{ $inputId }}" class="mb-1.5 block text-sm font-semibold text-ink">
        {{ $label }}
    </label>

    @if ($isLong)
        <textarea id="{{ $inputId }}" name="{{ $field }}" rows="3"
                  class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-ink focus:border-brand-500 focus:ring-2 focus:ring-brand-200">{{ old($field, $value) }}</textarea>
    @else
        <input id="{{ $inputId }}" type="text" name="{{ $field }}"
               @if ($isLink) inputmode="url" placeholder="https://… atau #anchor" @endif
               value="{{ old($field, $value) }}"
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-ink focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
    @endif

    @error($field)
        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
