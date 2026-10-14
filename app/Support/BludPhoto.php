<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Menyalin foto unit BLUD dari public/ ke disk publik.
 *
 * Dipakai BusinessUnitSeeder saat mengisi baris yang belum ada, dan migration
 * pembaruan foto saat mengganti foto lama. Disatukan di satu tempat supaya
 * keduanya tidak berbeda soal tempat penyimpanan maupun deteksi berkas basi.
 */
class BludPhoto
{
    /**
     * Folder salinan foto di dalam disk publik. Harus sama dengan folder
     * upload yang dideklarasikan BusinessUnitController, supaya foto hasil
     * seeder dan hasil unggahan admin bercampur di satu tempat.
     */
    public const DIRECTORY = 'blud';

    /**
     * Salin satu foto dari public/ ke disk publik, lalu kembalikan path-nya.
     *
     * Salinan lama ditulis ulang kalau berkas aslinya sudah berubah, contoh
     * setelah foto ditekan ulang di repository. Tanpa ini, salinan pertama
     * yang pernah dibuat akan selamanya dipakai: folder storage tidak ikut
     * di-version-control (storage/app/public/.gitignore mengabaikan
     * semuanya), jadi './storage' yang sudah ada di tiap server tidak pernah
     * ikut berubah saat repo diperbarui, dan pengoptimalan di public/ tidak
     * akan sampai ke sana.
     *
     * Aman ditimpa: nama berkas di sini tetap, sedangkan foto yang diunggah
     * staf lewat admin selalu bernama acak — `UploadedFile::store()` memberi
     * nama hash, bukan nama asli berkas. Jadi nama tetap di bawah tidak
     * pernah menabrak unggahan admin, dan menyegarkan salinannya tidak pernah
     * membuang pilihan staf.
     *
     * Berkas aslinya yang hilang menghasilkan null, bukan path yang menebak
     * nama: kolom image yang menunjuk berkas tak ada akan membuat halaman
     * publik menampilkan gambar rusak, sementara null memakai placeholder.
     */
    public static function import(string $source, string $filename): ?string
    {
        $origin = public_path($source);

        if (! is_file($origin)) {
            return null;
        }

        $disk = Storage::disk('public');

        $path = self::DIRECTORY.'/'.$filename;

        // Bandingkan ukuran, bukan isi. Hashing berarti membaca ulang file
        // multi-megabyte hanya untuk memutuskan hal yang sudah jelas dari
        // panjangnya.
        if ($disk->exists($path) && $disk->size($path) === (int) filesize($origin)) {
            return $path;
        }

        $disk->put($path, File::get($origin));

        return $path;
    }
}
