@props([
    'enabled' => config('assistant.enabled'),
])

@php
    $hotline = config('school.contact.phone');
@endphp

@if($enabled)
    <div id="assistant"
         data-assistant
         data-endpoint="{{ route('asisten.chat') }}"
         class="fixed inset-x-0 bottom-0 z-50 flex flex-col items-end gap-3 px-4 pb-4 pointer-events-none sm:px-6 sm:pb-6"
         role="complementary"
         aria-label="Asisten tanya jawab">

        {{-- Panel percakapan --}}
        <section id="assistant-panel"
                 data-assistant-panel
                 hidden
                 {{--
                     Ukuran dasar (HP) sengaja lebih kecil daripada desktop:
                     `max-w-[85vw]` menyisakan sisi kiri halaman tetap terlihat,
                     dan `calc(100dvh-9rem)` membuat panel ikut mengecil di HP
                     pendek — bukan cuma mentok di batas 28rem. Di >=640px
                     (`sm:`) nilainya dikembalikan persis seperti semula, jadi
                     tampilan desktop tidak berubah.
                 --}}
                 class="pointer-events-auto flex h-[min(28rem,calc(100dvh-9rem))] w-full max-w-[85vw] flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-card-hover
                        sm:h-[34rem] sm:w-[24rem] sm:max-w-none"
                 role="dialog"
                 aria-modal="false"
                 aria-labelledby="assistant-title">

            {{-- Header --}}
            <header class="flex shrink-0 items-center gap-3 border-b border-slate-200 bg-brand-700 px-4 py-3 text-white">
                <span class="assistant-avatar h-10 w-10 shrink-0">
                    <img src="{{ asset('gambar/bot.png') }}"
                         alt=""
                         width="573"
                         height="573"
                         decoding="async">
                </span>
                <div class="min-w-0 flex-1">
                    <h2 id="assistant-title" class="truncate text-sm font-semibold leading-tight">
                        Asisten SKANSABA
                    </h2>
                    <p class="flex items-center gap-1.5 text-xs text-white/80">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                        Siap membantu
                    </p>
                </div>

                <button type="button"
                        data-assistant-reset
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-white/80 transition-colors hover:bg-white/15 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                        aria-label="Mulai percakapan baru">
                    <x-icon name="rotate" class="h-4 w-4" />
                </button>

                <button type="button"
                        data-assistant-close
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl text-white/80 transition-colors hover:bg-white/15 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                        aria-label="Tutup asisten">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </header>

            {{-- Area gulir: sambutan + percakapan. Padding vertikalnya lebih
                 rapat di HP (10px) daripada di `sm:` (16px) supaya layar
                 sambutan muat utuh di panel yang lebih pendek. --}}
            <div data-assistant-scroll class="scrollbar-thin flex-1 overflow-y-auto bg-surface-muted px-4 py-2.5 sm:py-4" data-lenis-prevent>

                {{-- Sambutan --}}
                {{--
                    `min-h-full`, bukan `h-full`. Dengan tinggi yang dipatok,
                    `justify-center` membuat isi meluber ke DUA arah begitu isi
                    lebih tinggi daripada kotaknya — bagian atas (maskot)
                    terpotong dan tidak bisa dijangkau dengan menggulir, karena
                    area gulir hanya bisa menjangkau ke bawah. `min-h-full`
                    membuat kotak ikut tumbuh mengikuti isinya, sehingga tidak
                    ada luberan ke atas: tetap terpusat saat muat, dan rata atas
                    serta bisa digulir saat tidak muat.
                --}}
                <div data-assistant-welcome class="flex min-h-full flex-col items-center justify-center text-center">
                    {{-- Maskot ikut mengecil di HP. Tingginya diukur, bukan
                         dikira-kira: pada layar 844px, area gulir hanya
                         menyisakan 262px setelah header (65px) dan kolom ketik
                         (119px). --}}
                    <span class="assistant-float mb-2 block h-16 w-16 sm:mb-3 sm:h-36 sm:w-36">
                        <img src="{{ asset('gambar/bot.png') }}"
                             alt="Maskot asisten SMK Negeri 1 Bantul"
                             width="573"
                             height="573"
                             loading="lazy"
                             decoding="async"
                             class="h-full w-full object-contain drop-shadow-[0_10px_24px_rgba(15,23,42,0.16)]">
                    </span>

                    <p class="text-sm font-semibold text-ink">Halo, aku asisten SKANSABA</p>
                    <p class="mt-1 max-w-[16rem] text-xs leading-5 text-ink-muted">
                        Tanya apa saja seputar sekolah: jurusan, pendaftaran, prestasi, sampai kontak.
                    </p>

                    {{--
                        Kisi 2 kolom di HP, kembali `flex-wrap` di `sm:`.

                        Alasannya diukur, bukan dikira-kira: dua chip terlebar
                        (159px + 166px + jarak 6px = 331px) tidak muat
                        berdampingan di lebar HP mana pun, sehingga dengan
                        `flex-wrap` keempatnya selalu turun jadi 4 baris
                        (138px) — bagian terbesar dari tinggi layar sambutan.
                        Kisi 2 kolom memaksa teks membungkus di dalam chip,
                        jadi cukup 2 baris (92px).
                    --}}
                    <div class="mt-3 grid w-full grid-cols-2 gap-1.5 sm:mt-4 sm:flex sm:w-auto sm:flex-wrap sm:justify-center sm:gap-2">
                        @foreach([
                            'Jurusan apa saja yang ada?',
                            'Bagaimana cara mendaftar?',
                            'Di mana lokasi sekolah?',
                            'Apa nomor kontak sekolah?',
                        ] as $suggestion)
                            <button type="button"
                                    data-assistant-suggestion="{{ $suggestion }}"
                                    class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-center text-[0.6875rem] font-medium text-ink-muted transition-all hover:border-brand-300 hover:text-brand-800
                                           sm:px-3 sm:py-1.5 sm:text-xs">
                                {{ $suggestion }}
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Daftar pesan --}}
                <div data-assistant-messages class="flex flex-col gap-4" aria-live="polite"></div>
            </div>

            {{-- Kolom ketik --}}
            <form data-assistant-form class="shrink-0 border-t border-slate-200 bg-white px-3 py-3">
                <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-surface-muted px-3 py-2 transition-colors focus-within:border-brand-500 focus-within:bg-white">
                    <label for="assistant-input" class="sr-only">Tulis pertanyaan</label>
                    <textarea id="assistant-input"
                              data-assistant-input
                              rows="1"
                              maxlength="{{ (int) config('assistant.limits.max_input_chars') }}"
                              placeholder="Tulis pertanyaanmu..."
                              autocomplete="off"
                              class="max-h-28 min-h-9 flex-1 resize-none border-0 bg-transparent px-0 py-1.5 text-sm leading-6 text-ink placeholder:text-ink-subtle focus:outline-none"></textarea>

                    <button type="submit"
                            data-assistant-send
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-700 text-white transition-all hover:bg-brand-800 active:scale-95 disabled:opacity-40"
                            aria-label="Kirim pertanyaan">
                        <x-icon name="arrow-up" class="h-4 w-4" />
                    </button>
                </div>

                <p class="mt-2 text-center text-[0.6875rem] leading-4 text-ink-subtle">
                    Jawaban bisa keliru — untuk hal penting hubungi
                    <a href="tel:{{ preg_replace('#[^0-9+]#', '', $hotline) }}" class="font-medium text-brand-700 hover:underline">{{ $hotline }}</a>
                </p>
            </form>
        </section>

        {{-- Tombol mengambang --}}
        {{--
            Tanpa kotak/latar: gambar robot.png sudah utuh dengan latar
            transparan, jadi tombolnya cuma area klik di belakang gambar.
            Bayangan memakai drop-shadow (mengikuti siluet robot), bukan
            box-shadow (berbentuk persegi).
        --}}
        <button type="button"
                data-assistant-toggle
                class="pointer-events-auto group relative flex h-14 w-14 items-center justify-center rounded-xl bg-transparent transition-transform duration-300 ease-spring hover:scale-105 active:scale-95
                       focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600"
                aria-expanded="false"
                aria-controls="assistant-panel">
            <span class="assistant-avatar h-full w-full">
                <img src="{{ asset('gambar/bot.png') }}"
                     alt=""
                     width="573"
                     height="573"
                     decoding="async"
                     class="drop-shadow-[0_10px_24px_rgba(15,23,42,0.16)]">
            </span>

            <span class="absolute -right-0.5 -top-0.5 h-3.5 w-3.5 rounded-full border-2 border-white bg-emerald-500" aria-hidden="true"></span>
            <span class="sr-only">Buka asisten tanya jawab</span>
        </button>
    </div>
@endif
