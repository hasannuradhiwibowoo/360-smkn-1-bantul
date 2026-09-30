<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Admin\IconSet;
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
            'help' => JoinUsSetting::help(),
            'repeatHelp' => JoinUsSetting::repeatHelp(),
            'values' => JoinUsSetting::values(),
            'defaults' => JoinUsSetting::defaultValues(),
            'overridden' => JoinUsSetting::overriddenKeys(),
            'repeatables' => JoinUsSetting::repeatableForms(),
            'urlFields' => JoinUsSetting::urlFields(),
            'longFields' => JoinUsSetting::longFields(),
        ]);
    }

    /**
     * Kembalikan satu field ke nilai bawaan config.
     *
     * Barisnya dihapus, bukan diisi string kosong: nilai kosong akan menutupi
     * nilai bawaan secara permanen, sehingga field yang sengaja dikosongkan
     * tidak bisa dibedakan dari field yang belum pernah disentuh.
     */
    public function resetField(Request $request, string $id, string $key): RedirectResponse
    {
        abort_unless(in_array($key, JoinUsSetting::keys(), true), 404);

        Setting::forget(JoinUsSetting::fullKey($key));

        return redirect()
            ->route('admin.join-us.edit', self::RECORD_ID)
            ->with('success', 'Field dikembalikan ke nilai bawaan.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $validated = $this->validateValues($request);
        $defaults = JoinUsSetting::defaultValues();

        foreach (JoinUsSetting::keys() as $key) {
            // Key yang tidak dikirim formulir dilewati, BUKAN dianggap kosong.
            // Membedakan "tidak dikirim" dari "dikirim kosong" itu penting:
            // staf mengosongkan field berarti mengirim key dengan isi "", dan
            // itu memang harus tersimpan. Sedangkan key yang tidak ada sama
            // sekali berarti formulir ini tidak mengurusnya — memperlakukannya
            // sebagai kosong akan menghapus isi halaman publik tanpa peringatan
            // begitu ada satu field yang gagal dirender atau ada POST sebagian.
            if (! $request->has($key)) {
                continue;
            }

            $value = (string) ($validated[$key] ?? '');

            // Field yang isinya sama dengan nilai bawaan tidak disimpan sama
            // sekali. Barisnya dihapus bila ada, sehingga pembacanya kembali
            // ke config. Dua akibatnya: (1) mengosongkan field tidak lagi
            // menutupi nilai bawaan secara permanen tanpa cara membatalkan,
            // dan (2) penanda "sudah diubah" di formulir hanya menyala untuk
            // field yang benar-benar berbeda dari bawaan — sebelumnya semua
            // field ikut ditulis, jadi semuanya tampak sudah diubah.
            if ($value === (string) ($defaults[$key] ?? '')) {
                Setting::forget(JoinUsSetting::fullKey($key));

                continue;
            }

            Setting::put(
                JoinUsSetting::fullKey($key),
                $value,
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
            if (JoinUsSetting::isIconKey($key)) {
                $rules[$key] = ['nullable', 'string', 'max:100', function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! IconSet::isValid(is_string($value) ? $value : null)) {
                        $fail('Pilih ikon dari daftar yang tersedia.');
                    }
                }];

                continue;
            }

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
