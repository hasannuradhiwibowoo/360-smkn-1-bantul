@extends('layouts.guest')

@section('title', 'Masuk Admin | SMK Negeri 1 Bantul')

@section('body')
    <div class="flex min-h-screen flex-col lg:flex-row">

        {{-- Panel kiri: identitas sekolah --}}
        <div class="relative hidden overflow-hidden bg-ink lg:flex lg:w-1/2 lg:flex-col lg:justify-between lg:p-12 xl:w-[55%]">
            <div class="absolute inset-0 bg-gradient-to-br from-brand-900 via-brand-800 to-ink"></div>
            <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-brand-500/20 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-16 h-96 w-96 rounded-full bg-brand-400/10 blur-3xl"></div>

            <div class="relative">
                <a href="{{ route('beranda') }}" class="inline-flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 backdrop-blur">
                        <x-icon name="academic-cap" class="h-6 w-6 text-white" />
                    </span>
                    <span class="text-sm font-semibold tracking-wide text-white/90 uppercase">SMK Negeri 1 Bantul</span>
                </a>
            </div>

            <div class="relative max-w-md">
                <h1 class="text-balance text-3xl font-bold tracking-tight text-white xl:text-4xl">
                    Panel Administrasi Website
                </h1>
                <p class="mt-4 text-pretty text-sm leading-relaxed text-white/70">
                    Kelola profil sekolah, program keahlian, berita, prestasi, dokumen,
                    dan seluruh konten website resmi dari satu tempat.
                </p>

                <ul class="mt-8 space-y-3 text-sm text-white/70">
                    @foreach ([
                        'Konten dinamis dari database',
                        'Unggah gambar & dokumen',
                        'Manajemen peran pengguna',
                    ] as $feature)
                        <li class="flex items-start gap-3">
                            <x-icon name="check-circle" class="mt-0.5 h-4 w-4 shrink-0 text-brand-300" />
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <p class="relative text-xs text-white/50">
                &copy; {{ date('Y') }} SMK Negeri 1 Bantul. Seluruh hak cipta dilindungi.
            </p>
        </div>

        {{-- Panel kanan: form --}}
        <div class="flex flex-1 items-center justify-center px-5 py-12 sm:px-8 lg:w-1/2">
            <div class="w-full max-w-md">

                <div class="lg:hidden">
                    <a href="{{ route('beranda') }}" class="inline-flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-700">
                            <x-icon name="academic-cap" class="h-6 w-6 text-white" />
                        </span>
                        <span class="text-sm font-semibold tracking-wide text-ink uppercase">SMK Negeri 1 Bantul</span>
                    </a>
                </div>

                <div class="mt-10 rounded-2xl border border-slate-200 bg-white p-6 shadow-card-hover sm:p-8 lg:mt-0">

                    <div>
                        <h2 class="text-2xl font-bold tracking-tight text-ink">Masuk ke Akun Anda</h2>
                        <p class="mt-2 text-sm text-ink-muted">
                            Gunakan username dan kata sandi yang diberikan administrator.
                        </p>
                    </div>

                    @include('partials.flash')

                    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                        @csrf

                        <div>
                            <label for="username" class="form-label">Username</label>
                            <input id="username" name="username" type="text" autocomplete="username"
                                   autocapitalize="none" spellcheck="false"
                                   required autofocus value="{{ old('username') }}"
                                   @error('username') aria-invalid="true" aria-describedby="username-error" @enderror
                                   class="form-input @error('username') border-red-300 @enderror">
                            @error('username')
                                <p id="username-error" class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="{ show: false }">
                            <label for="password" class="form-label">Kata Sandi</label>
                            <div class="relative">
                                <input id="password" name="password" :type="show ? 'text' : 'password'"
                                       autocomplete="current-password"
                                       required
                                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                                       class="form-input pr-11 @error('password') border-red-300 @enderror">
                                <button type="button" @click="show = !show"
                                        class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-xl text-ink-subtle transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-inset"
                                        :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                        :aria-pressed="show ? 'true' : 'false'">
                                    <x-icon name="eye" class="h-5 w-5" x-show="!show" />
                                    <x-icon name="eye-slash" class="h-5 w-5" x-show="show" x-cloak />
                                </button>
                            </div>
                            @error('password')
                                <p id="password-error" class="error-message">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-ink-muted">
                            <input type="checkbox" name="remember" value="1"
                                   class="form-checkbox"
                                   @checked(old('remember'))>
                            <span>Ingat saya di perangkat ini</span>
                        </label>

                        <button type="submit" class="btn btn-primary btn-md w-full justify-center">
                            <x-icon name="login" class="h-4 w-4" />
                            <span>Masuk</span>
                        </button>
                    </form>
                </div>

                <p class="mt-8 text-center text-sm text-ink-muted">
                    <a href="{{ route('beranda') }}" class="inline-flex items-center gap-1.5 font-medium text-brand-700 transition hover:text-brand-800">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        <span>Kembali ke website</span>
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
