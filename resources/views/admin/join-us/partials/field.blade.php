{{--
    Satu input pada formulir konten Join Us.

    Dipakai dua kali oleh edit.blade.php: sekali untuk field biasa, sekali di
    dalam @for untuk field berulang. Parameter:

      $field      key setting (mis. hero_title atau benefit_0_title)
      $value      nilai sekarang
      $label      label yang tampil di atas input
      $help       keterangan di bawah input (boleh kosong)
      $longFields daftar key yang memakai textarea
      $urlFields  daftar key yang isinya tautan
      $isIcon     true bila field ini nama ikon Font Awesome

    Tidak ada `required`: semua field boleh dikosongkan. Field yang dikirim
    kosong memang tersimpan kosong — berbeda dari field yang tidak dikirim
    sama sekali, yang dilewati controller (lihat JoinUsController::update).
    Karena tidak ada `required`, tiap field diberi keterangan seperlunya —
    tanpa `required`, tidak ada satu pun pesan yang muncul untuk memandu staf.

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
    $isIcon = $isIcon ?? false;
    $help = $help ?? '';
    $isOverridden = in_array($field, $overridden ?? [], true);
    $inputId = 'field-'.$field;
    $helpId = $inputId.'-help';
    $errorId = $inputId.'-error';
    // Satu atribut aria-describedby untuk keterangan dan pesan error sekaligus,
    // supaya pembaca layar membacakan keduanya dalam satu kali baca.
    $describedBy = implode(' ', array_filter([
        $help !== '' ? $helpId : null,
        $errors->has($field) ? $errorId : null,
    ]));
@endphp

<div class="{{ $isLong ? 'sm:col-span-2' : '' }}">
    <div class="mb-1.5 flex items-baseline justify-between gap-2">
        <label for="{{ $inputId }}" class="block text-sm font-semibold text-ink">
            {{ $label }}
        </label>

        @if ($isOverridden)
            {{-- Menandai field yang nilainya sudah pernah disimpan staf, supaya
                 nilai asli dan nilai hasil suntingan bisa dibedakan. Tombolnya
                 mengirim formulir terpisah yang didefinisikan di luar formulir
                 utama (lihat edit.blade.php) — HTML tidak mengizinkan <form>
                 bersarang, dan form bersarang akan membuat tombol ini justru
                 menyimpan seluruh halaman. --}}
            <button type="submit" form="reset-{{ $field }}"
                    class="inline-flex shrink-0 items-center gap-1 rounded-md px-1.5 py-0.5 text-[11px] font-semibold text-amber-700 transition-colors hover:bg-amber-50"
                    title="Kembalikan isian ini ke teks bawaan">
                <x-icon name="rotate" class="h-3 w-3" />
                <span>Diubah — kembalikan</span>
            </button>
        @endif
    </div>

    @if ($isIcon)
        {{-- Pratinjau di kiri memperlihatkan ikon terpilih sebelum disimpan.
             Stylesheet Font Awesome di-push oleh edit.blade.php. --}}
        <div class="flex items-center gap-2" x-data>
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-300 bg-slate-50 text-lg text-ink"
                  title="Pratinjau ikon" aria-hidden="true">
                <i class="fa-solid fa-{{ old($field, $value) ?: 'circle' }}" x-ref="preview"></i>
            </span>

            <select id="{{ $inputId }}" name="{{ $field }}"
                    @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                    @error($field) aria-invalid="true" @enderror
                    x-on:change="$refs.preview.className = 'fa-solid fa-' + ($event.target.value || 'circle')"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-ink focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
                <option value="">— Pilih ikon —</option>
                @foreach (\App\Support\Admin\IconSet::mergeExisting([old($field, $value)]) as $iconName)
                    <option value="{{ $iconName }}" @selected((string) old($field, $value) === $iconName)>{{ $iconName }}</option>
                @endforeach
            </select>
        </div>
    @elseif ($isLong)
        <textarea id="{{ $inputId }}" name="{{ $field }}" rows="3"
                  @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                  @error($field) aria-invalid="true" @enderror
                  class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-ink focus:border-brand-500 focus:ring-2 focus:ring-brand-200">{{ old($field, $value) }}</textarea>
    @else
        <input id="{{ $inputId }}" type="text" name="{{ $field }}"
               @if ($isLink) inputmode="url" placeholder="https://… atau #anchor" @endif
               value="{{ old($field, $value) }}"
               @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
               @error($field) aria-invalid="true" @enderror
               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-ink focus:border-brand-500 focus:ring-2 focus:ring-brand-200">
    @endif

    @if ($help !== '')
        <p id="{{ $helpId }}" class="mt-1.5 text-xs leading-relaxed text-ink-muted">{{ $help }}</p>
    @endif

    @error($field)
        <p id="{{ $errorId }}" class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
