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
                in_array($key, JoinUsSetting::longFields(), true) ? 'textarea' : 'text',
            );
        }

        return redirect()
            ->route('admin.join-us.edit', self::RECORD_ID)
            ->with('success', 'Konten halaman Join Us berhasil diperbarui.');
    }

    /**
     * @return array<string, string|null>
     */
    private function validateValues(Request $request): array
    {
        $rules = [];

        foreach (JoinUsSetting::keys() as $key) {
            $rules[$key] = in_array($key, JoinUsSetting::urlFields(), true)
                ? ['nullable', 'url', 'max:500']
                : ['nullable', 'string', 'max:2000'];
        }

        return $request->validate($rules);
    }

    /**
     * Key rute semu: form ini tidak memiliki daftar record.
     */
    public const RECORD_ID = 'konten';
}
