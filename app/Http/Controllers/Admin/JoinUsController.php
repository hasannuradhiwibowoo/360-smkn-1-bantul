<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\JoinUsSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Formulir tunggal untuk konten teks halaman Join Us.
 *
 * Halaman ini bukan CRUD tabel biasa: setiap field dipetakan ke satu baris
 * pada tabel `settings` (grup "join_us") memakai definisi
 * App\Support\JoinUsSetting, sehingga view publik cukup membaca
 * SchoolContent::joinUs().
 */
class JoinUsController extends Controller
{
    /**
     * Tidak ada daftar record — langsung arahkan ke formulir.
     */
    public function index(): RedirectResponse
    {
        return redirect()->route('admin.join-us.edit', self::RECORD_ID);
    }

    public function edit(Request $request, string $id): View
    {
        return view('admin.join-us.edit', [
            'groups' => JoinUsSetting::groups(),
            'labels' => JoinUsSetting::labels(),
            'values' => JoinUsSetting::values(),
            'repeatables' => JoinUsSetting::repeatableForms(),
            'urlFields' => JoinUsSetting::urlFields(),
            'longFields' => JoinUsSetting::longFields(),
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $validated = $this->validateValues($request);

        foreach (JoinUsSetting::keys() as $key) {
            Setting::put(
                JoinUsSetting::fullKey($key),
                $validated[$key] ?? '',
                Setting::GROUP_JOIN_US,
                JoinUsSetting::fieldType($key),
            );
        }

        return redirect()
            ->route('admin.join-us.edit', self::RECORD_ID)
            ->with('success', 'Konten halaman Join Us berhasil diperbarui.');
    }

    /**
     * Aturan validasi tiap field.
     *
     * Field tautan sengaja TIDAK memakai aturan `url` bawaan Laravel: tombol
     * hero memakai anchor dalam halaman ("#join-jurusan") dan sebagian tautan
     * berupa path relatif ("/kontak"), yang keduanya ditolak aturan itu.
     * Dipakai isValidLink() supaya ketiganya diterima.
     *
     * @return array<string, string|null>
     */
    private function validateValues(Request $request): array
    {
        $rules = [];

        foreach (JoinUsSetting::keys() as $key) {
            $rules[$key] = in_array($key, JoinUsSetting::urlFields(), true)
                ? ['nullable', 'string', 'max:500', function (string $attribute, mixed $value, \Closure $fail): void {
                    if (is_string($value) && $value !== '' && ! JoinUsSetting::isValidLink($value)) {
                        $fail('Isi dengan URL lengkap (https://…), path seperti /kontak, atau anchor seperti #join-jurusan.');
                    }
                }]
                : ['nullable', 'string', 'max:2000'];
        }

        return $request->validate($rules);
    }

    /**
     * Key rute semu: form ini tidak memiliki daftar record.
     */
    public const RECORD_ID = 'konten';
}
