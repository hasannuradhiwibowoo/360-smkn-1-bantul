<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Maksimal percobaan login gagal sebelum dikunci.
     */
    private const MAX_ATTEMPTS = 5;

    /**
     * Lamanya penguncian dalam detik. Nilai ini jauh lebih panjang daripada
     * jendela login biasa, sehingga penyerang tidak bisa lolos dari rate
     * limiter hanya dengan menunggu satu menit lalu mencoba lagi.
     */
    private const DECAY_SECONDS = 300;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:60', 'regex:/^[A-Za-z0-9._-]+$/'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, garis, dan garis bawah.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'username' => 'username',
            'password' => 'kata sandi',
            'remember' => 'ingat saya',
        ];
    }

    /**
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->credentials(), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'username' => 'Username atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'username' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
        ]);
    }

    /**
     * Kredensial login dinormalisasi ke huruf kecil agar pencocokan
     * tidak bergantung pada sensitivitas huruf database.
     *
     * @return array<string, string>
     */
    private function credentials(): array
    {
        return [
            'username' => Str::lower(trim((string) $this->string('username'))),
            'password' => (string) $this->string('password'),
        ];
    }

    /**
     * Rate limit key unik per kombinasi username + IP.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower((string) $this->string('username')).'|'.$this->ip());
    }
}
