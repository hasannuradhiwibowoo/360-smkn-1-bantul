<?php

use App\Models\BusinessUnit;
use App\Support\BludPhoto;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Ganti foto unit BLUD yang sebelumnya masih memakai bidikan panorama
     * 360 dengan foto khusus tiap unit.
     *
     * BusinessUnitSeeder memakai firstOrCreate(), jadi dia hanya mengisi baris
     * yang belum ada dan tidak akan pernah menyentuh image pada baris yang
     * sudah ada. Migration inilah yang menutup celah itu untuk instalasi yang
     * datanya sudah terisi.
     *
     * Hanya kolom foto yang diganti: program, description, dan sort_order
     * hasil editan admin harus tetap utuh.
     */
    public function up(): void
    {
        foreach ($this->photos() as $name => $photo) {
            $unit = BusinessUnit::query()->where('name', $name)->first();

            if (! $unit) {
                continue;
            }

            $path = BludPhoto::import($photo['source'], $photo['filename']);

            // Berkas sumbernya hilang: biarkan foto lama yang tetap tampil
            // daripada menunjuk ke berkas yang tidak ada.
            if ($path === null) {
                continue;
            }

            $unit->forceFill([
                'image' => $path,
                'image_alt' => $photo['image_alt'],
            ])->save();
        }
    }

    public function down(): void
    {
        //
    }

    /**
     * @return array<string, array{source: string, filename: string, image_alt: string}>
     */
    private function photos(): array
    {
        return [
            'Skansaba Store' => [
                'source' => 'foto-blud/skansabastore.jpeg',
                'filename' => 'skansabastore.jpeg',
                'image_alt' => 'Toko ritel dan e-commerce Skansaba Store SMK Negeri 1 Bantul',
            ],
            'SPOIN' => [
                'source' => 'foto-blud/spoin.jpeg',
                'filename' => 'spoin.jpeg',
                'image_alt' => 'Layanan perkantoran SPOIN SMK Negeri 1 Bantul',
            ],
            'LKM Mitra Siswa Abadi / Bank Mini' => [
                'source' => 'foto-blud/bankmini.jpeg',
                'filename' => 'bankmini.jpeg',
                'image_alt' => 'Layanan bank mini LKM Mitra Siswa Abadi SMK Negeri 1 Bantul',
            ],
            'Bank BPD' => [
                'source' => 'foto-blud/bankbantul.jpeg',
                'filename' => 'bankbantul.jpeg',
                'image_alt' => 'Layanan Bank BPD',
            ],
            'Remen Coffee' => [
                'source' => 'foto-blud/remen.jpeg',
                'filename' => 'remen.jpeg',
                'image_alt' => 'Area Remen Coffee di SMK Negeri 1 Bantul',
            ],
        ];
    }
};
