<?php

use App\Models\StudyProgram;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Ganti foto jurusan yang sebelumnya masih URL Unsplash dengan berkas
     * lokal di public/jurusan.
     *
     * JoinUsProgramSeeder memakai kolom foto yang sudah terisi (tidak pernah
     * menimpa image/gallery yang ada), jadi baris yang sudah dibuat tidak akan
     * ikut berubah kalau seeder dijalankan. Migration inilah yang menutup celah
     * itu untuk instalasi yang datanya sudah terisi.
     *
     * Hanya kolom foto yang diganti; teks dan urutan hasil editan admin tetap
     * utuh. Path yang ditulis sama dengan yang dipakai seeder: `jurusan/…`
     * (langsung di public, bukan disk `public`).
     */
    public function up(): void
    {
        foreach ($this->photos() as $shortName => $path) {
            $program = StudyProgram::query()->where('short_name', $shortName)->first();

            if (! $program) {
                continue;
            }

            // Lewati kalau berkas sumbernya tidak ada supaya halaman tidak
            // menampilkan gambar rusak.
            if (! is_file(public_path($path))) {
                continue;
            }

            $program->forceFill([
                'image' => $path,
                'gallery' => [$path],
            ])->save();
        }
    }

    public function down(): void
    {
        //
    }

    /**
     * Peta kode singkat jurusan ke path foto di public/jurusan.
     *
     * @return array<string, string>
     */
    private function photos(): array
    {
        return [
            'RPL' => 'jurusan/rekayasaperangkatlunak.jpg',
            'TKJ' => 'jurusan/teknikkomputerjaringan.jpg',
            'LPS' => 'jurusan/perbankan.png',
            'BD' => 'jurusan/bisnisdigital.jpg',
            'BR' => 'jurusan/bisnisritel.jpg',
            'AKL' => 'jurusan/akuntansi.png',
            'DKV' => 'jurusan/desainkomunikasivisual.jpg',
            'MP' => 'jurusan/perkantoran.png',
        ];
    }
};
