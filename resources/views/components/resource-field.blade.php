@props(['field', 'form' => [], 'record' => null, 'options' => []])

@php
    $value = old($field->name, $form[$field->name] ?? null);
    $id = 'field-'.$field->name;
    // Grid formulir 12 kolom; lebar dinyatakan sebagai jumlah kolom yang
    // ditempati (lihat ResourceField::columnSpan()). Di layar kecil selalu
    // satu kolom penuh, dan 8/6/4 baru berlaku mulai breakpoint lg.
    $span = match ($field->columnSpan()) {
        12 => 'lg:col-span-12',
        8 => 'lg:col-span-8',
        6 => 'lg:col-span-6',
        default => 'lg:col-span-4',
    };
    $errorId = $id.'-error';
    $describedBy = $field->help !== '' || $errors->has($field->name) ? $errorId : null;
    // Beberapa jenis field berisi sekumpulan kontrol (checkbox/radio) yang
    // tidak punya satu input pokok untuk ditunjuk `for`. Labelnya jadi span
    // dan tiap kelompok diberi aria-labelledby, supaya tidak menunjuk id
    // yang tidak pernah ada di halaman.
    $isChoiceGroup = in_array($field->type, ['multiselect', 'checkbox-group', 'radio'], true);
@endphp

<div class="{{ $span }} {{ $field->type === 'checkbox' ? 'flex items-start gap-3' : '' }}">
    @if ($field->type === 'checkbox')
        <input type="hidden" name="{{ $field->name }}" value="0">

        <input id="{{ $id }}" type="checkbox" name="{{ $field->name }}" value="1"
               @checked((bool) old($field->name, $form[$field->name] ?? false))
               @error($field->name) aria-invalid="true" aria-describedby="{{ $errorId }}" @enderror
               class="form-checkbox mt-0.5">

        <div class="min-w-0 flex-1">
            <label for="{{ $id }}" class="text-sm font-medium text-ink select-none">{{ $field->label }}</label>
            @if ($field->help)
                <p class="form-help">{{ $field->help }}</p>
            @endif
            @error($field->name)
                <p id="{{ $errorId }}" class="error-message">{{ $message }}</p>
            @enderror
        </div>
    @else
        @if ($isChoiceGroup)
            <span id="{{ $id }}-label" class="form-label">
                {{ $field->label }}
                @if ($field->required)
                    <span class="text-red-500" aria-hidden="true">*</span>
                @endif
            </span>
        @else
            <label for="{{ $id }}" class="form-label">
                {{ $field->label }}
                @if ($field->required)
                    <span class="text-red-500" aria-hidden="true">*</span>
                @endif
            </label>
        @endif

        @switch($field->type)
            @case('textarea')
                <textarea id="{{ $id }}" name="{{ $field->name }}" rows="{{ $field->attributes['rows'] ?? 4 }}"
                          @if ($field->required) required @endif
                          @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                          @error($field->name) aria-invalid="true" @enderror
                          class="form-textarea">{{ $value }}</textarea>
                @break

            @case('list')
                {{-- Satu baris = satu item. Disimpan sebagai array di kolom
                     JSON, tetapi disunting sebagai teks biasa supaya daftar
                     bisa ditempel langsung dari dokumen lain. --}}
                <textarea id="{{ $id }}" name="{{ $field->name }}" rows="{{ $field->attributes['rows'] ?? 6 }}"
                          @if ($field->required) required @endif
                          @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                          @error($field->name) aria-invalid="true" @enderror
                          class="form-textarea">{{ $value }}</textarea>
                @break

            @case('richtext')
                <div x-data="richEditor()" class="overflow-hidden rounded-xl border border-slate-300 bg-white">
                    <div class="flex flex-wrap items-center gap-1 border-b border-slate-200 bg-slate-50 px-2 py-1.5">
                        @foreach ([
                            ['command' => 'bold', 'label' => 'B', 'style' => 'font-bold'],
                            ['command' => 'italic', 'label' => 'I', 'style' => 'italic'],
                            ['command' => 'h2', 'label' => 'H2', 'style' => 'font-semibold'],
                            ['command' => 'h3', 'label' => 'H3', 'style' => 'font-semibold'],
                            ['command' => 'ul', 'label' => '• Daftar', 'style' => ''],
                            ['command' => 'ol', 'label' => '1. Daftar', 'style' => ''],
                            ['command' => 'link', 'label' => 'Tautan', 'style' => ''],
                        ] as $tool)
                            <button type="button" @click="exec('{{ $tool['command'] }}')"
                                    class="rounded-md px-2 py-1 text-xs text-ink-muted transition-colors hover:bg-white hover:text-ink {{ $tool['style'] }}">{{ $tool['label'] }}</button>
                        @endforeach
                    </div>
                    <div contenteditable="true" x-ref="editor" data-lenis-prevent
                         class="prose-school min-h-48 max-h-96 overflow-y-auto px-4 py-3 focus:outline-none"
                         @input="sync()">{!! $value !!}</div>
                    <textarea name="{{ $field->name }}" x-ref="input" class="hidden">@if ($errors->has($field->name)){{ old($field->name) }}@else{{ $value }}@endif</textarea>
                </div>
                @break

            @case('select')
                <select id="{{ $id }}" name="{{ $field->name }}"
                        @if ($field->required) required @endif
                        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                        @error($field->name) aria-invalid="true" @enderror
                        class="form-select">
                    <option value="">— Pilih {{ strtolower($field->label) }} —</option>
                    @foreach ($options as $key => $label)
                        <option value="{{ $key }}" @selected((string) old($field->name, $value) === (string) $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @break

            @case('combobox')
                {{-- Select yang boleh diisi nilai baru. Nilai "add" hanya
                     penanda untuk membuka input teks; ia tidak pernah ikut
                     terkirim karena select-nya di-disable saat input tampil.
                     Yang terkirim tetap satu nilai `category`, jadi controller
                     tidak perlu tahu apakah staf memilih atau mengetik. --}}
                @php
                    $addValue = \App\Support\Admin\ResourceField::ADD_OPTION_VALUE;
                    $currentCombo = old($field->name, $value);
                    // Nilai di luar daftar dianggap hasil ketikan staf, supaya
                    // form edit langsung membuka input teksnya. Tanpa ini,
                    // kategori yang dulu diketik tidak akan Selected di select
                    // dan tampak hilang padahal tersimpan di database.
                    $isCustomCombo = filled($currentCombo) && ! array_key_exists((string) $currentCombo, $options);
                @endphp

                <div x-data="{ custom: @js($isCustomCombo) }">
                    <select id="{{ $id }}" name="{{ $field->name }}"
                            x-show="! custom"
                            x-bind:disabled="custom"
                            x-on:change="if ($event.target.value === @js($addValue)) { custom = true; $nextTick(() => $refs.input.focus()) }"
                            @if ($field->required) required @endif
                            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                            @error($field->name) aria-invalid="true" @enderror
                            class="form-select">
                        <option value="">— Pilih {{ strtolower($field->label) }} —</option>
                        @foreach ($options as $key => $label)
                            <option value="{{ $key }}" @selected(! $isCustomCombo && (string) $currentCombo === (string) $key)>{{ $label }}</option>
                        @endforeach
                        <option value="{{ $addValue }}" @selected($isCustomCombo)>＋ {{ $field->addOptionLabel() }}</option>
                    </select>

                    {{-- Input teks punya id sendiri karena <label for> di atas
                         menunjuk ke select. Saat mode custom aktif select-nya
                         disembunyikan, sehingga tanpa nama aksesibel sendiri
                         pembaca layar hanya akan membaca kotak teks tanpa
                         tahu kolom apa yang sedang diisi. --}}
                    <input type="text" id="{{ $id }}-input" name="{{ $field->name }}"
                           aria-label="{{ $field->label }}"
                           x-show="custom"
                           x-bind:disabled="! custom"
                           x-ref="input"
                           value="{{ $isCustomCombo ? $currentCombo : '' }}"
                           maxlength="255"
                           placeholder="Ketik {{ strtolower($field->label) }} baru"
                           @if ($field->required) required @endif
                           @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                           @error($field->name) aria-invalid="true" @enderror
                           class="form-input">

                    {{-- Tombol ini mengikuti state Alpine (x-show), bukan
                         nilai awal server: kalau hanya dirender saat kategori
                         sudah tersimpan sebagai nilai custom, tombolnya tidak
                         akan muncul ketika staf baru saja memilih "Tambah
                         kategori lain" dan menyesal. --}}
                    <button type="button" x-show="custom"
                            class="mt-1.5 text-xs font-medium text-brand-700 hover:underline"
                            x-on:click="custom = false; $refs.input.value = ''; $nextTick(() => document.getElementById(@js($id)).focus())">
                        Kembali ke daftar
                    </button>
                </div>
                @break

            @case('multiselect')
                {{-- Pilihan jamak dirender sebagai tombol yang bisa dinyalakan
                     (chip), bukan <select multiple>. Memilih dengan Ctrl/Cmd
                     praktis tidak bisa dilakukan lewat layar sentuh, dan
                     daftar panjang di layar kecil mudah salah pilih. Nilainya
                     tetap dikirim sebagai array "name[]", jadi validasi dan
                     penyimpanan relasinya tidak berubah. --}}
                @php
                    $terpilih = collect((array) old($field->name, $value))
                        ->map(fn ($item) => (string) $item);
                @endphp

                <div class="flex flex-wrap gap-2" role="group"
                     aria-labelledby="{{ $id }}-label"
                     @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif>
                    @forelse ($options as $key => $label)
                        <label class="cursor-pointer">
                            <input type="checkbox" name="{{ $field->name }}[]" value="{{ $key }}"
                                   @checked($terpilih->contains((string) $key))
                                   class="peer sr-only">
                            <span class="inline-flex items-center rounded-full border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-ink-muted transition-colors
                                         hover:border-brand-300 hover:text-ink
                                         peer-checked:border-brand-600 peer-checked:bg-brand-50 peer-checked:font-semibold peer-checked:text-brand-700
                                         peer-focus-visible:ring-2 peer-focus-visible:ring-brand-600/40 peer-focus-visible:ring-offset-1">
                                {{ $label }}
                            </span>
                        </label>
                    @empty
                        <p class="form-help">Belum ada opsi yang bisa dipilih.</p>
                    @endforelse
                </div>
                @break

            @case('checkbox-group')
                {{-- Sekotak centang, satu per opsi. Nilainya dikirim sebagai
                     array, sama seperti multiselect, sehingga controller
                     memperlakukannya dengan aturan validasi yang sama. --}}
                @php $terpilih = collect((array) old($field->name, $value))->map(fn ($v) => (string) $v); @endphp

                <div class="space-y-2" role="group" aria-labelledby="{{ $id }}-label"
                     @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif>
                    @forelse ($options as $key => $label)
                        <label class="flex items-center gap-2 text-sm text-ink">
                            <input type="checkbox" name="{{ $field->name }}[]" value="{{ $key }}"
                                   @checked($terpilih->contains((string) $key))
                                   class="form-checkbox">
                            <span>{{ $label }}</span>
                        </label>
                    @empty
                        <p class="form-help">Belum ada opsi yang bisa dipilih.</p>
                    @endforelse
                </div>
                @break

            @case('radio')
                {{-- Satu pilihan dari beberapa opsi. Nilainya satu string,
                     bukan array, jadi tidak perlu tanda [] pada name. --}}
                <div class="space-y-2" role="radiogroup" aria-labelledby="{{ $id }}-label"
                     @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif>
                    @forelse ($options as $key => $label)
                        <label class="flex items-center gap-2 text-sm text-ink">
                            <input type="radio" name="{{ $field->name }}" value="{{ $key }}"
                                   @checked((string) old($field->name, $value) === (string) $key)
                                   class="form-checkbox">
                            <span>{{ $label }}</span>
                        </label>
                    @empty
                        <p class="form-help">Belum ada opsi yang bisa dipilih.</p>
                    @endforelse
                </div>
                @break

            @case('number')
                <input id="{{ $id }}" type="number" name="{{ $field->name }}"
                       value="{{ old($field->name, $value) }}"
                       step="{{ $field->attributes['step'] ?? 'any' }}"
                       @if ($field->required) required @endif
                       @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                       @error($field->name) aria-invalid="true" @enderror
                       class="form-input">
                @break

            @case('integer')
                <input id="{{ $id }}" type="number" name="{{ $field->name }}"
                       value="{{ old($field->name, $value) }}" step="1"
                       @if ($field->required) required @endif
                       @error($field->name) aria-invalid="true" @enderror
                       class="form-input">
                @break

            @case('date')
                <input id="{{ $id }}" type="date" name="{{ $field->name }}"
                       value="{{ old($field->name, $value) }}"
                       @if ($field->required) required @endif
                       @error($field->name) aria-invalid="true" @enderror
                       class="form-input">
                @break

            @case('datetime')
                <input id="{{ $id }}" type="datetime-local" name="{{ $field->name }}"
                       value="{{ old($field->name, $value) }}"
                       @if ($field->required) required @endif
                       @error($field->name) aria-invalid="true" @enderror
                       class="form-input">
                @break

            @case('color')
                <div class="flex items-center gap-2">
                    <input id="{{ $id }}" type="color" name="{{ $field->name }}"
                           value="{{ old($field->name, $value ?: '#1d4ed8') }}"
                           class="h-11 w-14 shrink-0 cursor-pointer rounded-xl border border-slate-300 bg-white p-1">
                    <input type="text" value="{{ old($field->name, $value) }}"
                           oninput="document.getElementById('{{ $id }}').value = this.value"
                           placeholder="#1d4ed8"
                           class="form-input font-mono text-sm">
                </div>
                @break

            @case('icon')
                {{-- Nilainya dirangkai langsung jadi kelas Font Awesome di
                     halaman publik, jadi salah ketik berarti ikon hilang tanpa
                     pesan. Staf memilih dari daftar, dan pratinjau di sebelah
                     kiri memperlihatkan hasilnya sebelum disimpan.
                     Stylesheet Font Awesome-nya di-push oleh create/edit.blade.php,
                     dan hanya bila formulir ini memang punya field ikon. --}}
                @php $currentIcon = old($field->name, $value); @endphp
                <div class="flex items-center gap-2" x-data>
                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-slate-300 bg-slate-50 text-lg text-ink"
                          title="Pratinjau ikon" aria-hidden="true">
                        <i class="fa-solid fa-{{ $currentIcon ?: 'circle' }}" x-ref="preview"></i>
                    </span>

                    <select id="{{ $id }}" name="{{ $field->name }}"
                            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                            @error($field->name) aria-invalid="true" @enderror
                            x-on:change="$refs.preview.className = 'fa-solid fa-' + ($event.target.value || 'circle')"
                            class="form-select">
                        <option value="">— Pilih ikon —</option>
                        @foreach (\App\Support\Admin\IconSet::mergeExisting([$currentIcon]) as $iconName)
                            <option value="{{ $iconName }}" @selected((string) $currentIcon === $iconName)>{{ $iconName }}</option>
                        @endforeach
                    </select>
                </div>
                @break

            @case('email')
                <input id="{{ $id }}" type="email" name="{{ $field->name }}"
                       value="{{ old($field->name, $value) }}"
                       @if ($field->required) required @endif
                       @error($field->name) aria-invalid="true" @enderror
                       class="form-input">
                @break

            @case('url')
                {{-- type="text", BUKAN type="url": input type="url" menolak
                     path relatif ("/kontak") dan anchor ("#bagian") di sisi
                     browser, lalu memblokir submit SELURUH formulir tanpa
                     pesan. Validasi tautan dikerjakan di server lewat
                     ResourceField::linkRule(), yang menerima ketiganya.
                     inputmode="url" tetap dipakai agar papan ketik HP sesuai. --}}
                <input id="{{ $id }}" type="text" inputmode="url" name="{{ $field->name }}"
                       value="{{ old($field->name, $value) }}" placeholder="https://… atau /path"
                       @if ($field->required) required @endif
                       @error($field->name) aria-invalid="true" @enderror
                       class="form-input">
                @break

            @case('slug')
                <input id="{{ $id }}" type="text" name="{{ $field->name }}"
                       value="{{ old($field->name, $value) }}"
                       @if ($field->required) required @endif
                       @error($field->name) aria-invalid="true" @enderror
                       class="form-input font-mono text-sm">
                @break

            @case('image')
                @php $current = is_string($value) ? $value : null; @endphp

                @if ($current && \Illuminate\Support\Facades\Storage::disk('public')->exists($current))
                    <div class="mb-2 flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-2">
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($current) }}"
                             alt="" class="h-16 w-20 rounded-lg object-cover">
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-mono text-xs text-ink-muted">{{ $current }}</p>
                            <label class="mt-1.5 inline-flex cursor-pointer items-center gap-1.5 text-xs font-medium text-red-600">
                                <input type="checkbox" name="{{ $field->name }}_remove" value="1" class="form-checkbox">
                                <span>Hapus gambar</span>
                            </label>
                        </div>
                    </div>
                @endif

                <input id="{{ $id }}" type="file" name="{{ $field->name }}" accept="image/*"
                       @if ($field->required && ! $current) required @endif
                       @error($field->name) aria-invalid="true" @enderror
                       class="form-file">
                @break

            @case('file')
                @php $currentFile = is_string($value) ? $value : null; @endphp

                @if ($currentFile)
                    <div class="mb-2 flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <x-icon name="document" class="h-8 w-8 shrink-0 text-brand-600" />
                        <div class="min-w-0 flex-1">
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($currentFile) }}"
                               target="_blank" rel="noopener"
                               class="block truncate text-sm font-medium text-brand-700 hover:underline">
                                {{ $form[$field->name.'_original'] ?? basename($currentFile) }}
                            </a>
                            <label class="mt-1.5 inline-flex cursor-pointer items-center gap-1.5 text-xs font-medium text-red-600">
                                <input type="checkbox" name="{{ $field->name }}_remove" value="1" class="form-checkbox">
                                <span>Hapus berkas</span>
                            </label>
                        </div>
                    </div>
                @endif

                <input id="{{ $id }}" type="file" name="{{ $field->name }}"
                       @if ($field->accept()) accept="{{ $field->accept() }}" @endif
                       @if ($field->required && ! $currentFile) required @endif
                       @error($field->name) aria-invalid="true" @enderror
                       class="form-file">
                @break

            @default
                <input id="{{ $id }}" type="text" name="{{ $field->name }}"
                       value="{{ old($field->name, $value) }}"
                       maxlength="{{ $field->attributes['maxlength'] ?? 255 }}"
                       placeholder="{{ $field->attributes['placeholder'] ?? '' }}"
                       @if ($field->required) required @endif
                       @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
                       @error($field->name) aria-invalid="true" @enderror
                       class="form-input">
        @endswitch
    @endif

    @if ($field->type !== 'checkbox' && $field->help)
        <p class="form-help">{{ $field->help }}</p>
    @endif

    @error($field->name)
        @if ($field->type !== 'checkbox')
            <p id="{{ $errorId }}" class="error-message">{{ $message }}</p>
        @endif
    @enderror
</div>
