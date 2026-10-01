<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Seeder data contoh Sarana Prasarana.
 *
 * SEMUA DATA DI BAWAH ADALAH CONTOH/PLACEHOLDER, BUKAN DATA ASLI SEKOLAH.
 * Nama gedung dan deskripsi dibuat untuk keperluan development, dan fotonya
 * berupa SVG placeholder yang digambar oleh seeder ini. Ganti lewat admin
 * sebelum dipakai di situs produksi.
 */
class FacilitySeeder extends Seeder
{
    /**
     * Folder placeholder, dipakai hanya oleh data contoh.
     */
    private const IMAGE_DIRECTORY = 'facilities/demo';

    public function run(): void
    {
        $programsByShortName = StudyProgram::query()->pluck('id', 'short_name');

        $data = [
            [
                'name' => 'Ruang Kelas Digital',
                'description' => 'Ruang kelas dengan smart TV, AC, dan WiFi untuk pembelajaran interaktif.',
                'category' => 'Ruang kelas',
                'location' => 'Gedung A',
                'programs' => [],
            ],
            [
                'name' => 'Lab Komputer & Server',
                'description' => 'Laboratorium praktik RPL dan TKJ, dilengkapi ruang server sekolah.',
                'category' => 'Laboratorium',
                'location' => 'Gedung B',
                'programs' => ['RPL', 'TKJ'],
            ],
            [
                'name' => 'Bank Mini Syariah',
                'description' => 'Laboratorium praktik Layanan Perbankan Syariah untuk literasi keuangan siswa.',
                'category' => 'Fasilitas program keahlian',
                'location' => 'Gedung C',
                'programs' => ['LPS', 'AKL'],
            ],
            [
                'name' => 'Studio DKV & Fotografi',
                'description' => 'Studio foto, cetak, dan multimedia untuk Desain Komunikasi Visual.',
                'category' => 'Fasilitas program keahlian',
                'location' => 'Gedung D',
                'programs' => ['DKV'],
            ],
            [
                'name' => 'Perpustakaan Digital',
                'description' => 'Ruang baca modern dengan e-library dan koleksi digital untuk siswa.',
                'category' => 'Perpustakaan',
                'location' => 'Gedung A',
                'programs' => [],
            ],
            [
                'name' => 'Sport Center, Aula & Kantin',
                'description' => 'Lapangan olahraga, aula, tempat ibadah, dan kantin sekolah.',
                'category' => 'Lapangan',
                'location' => 'Area sekolah',
                'programs' => [],
            ],
        ];

        foreach ($data as $index => $item) {
            // Peta program keahlian dibaca dari $programsByShortName, bukan
            // dari $programIds, supaya tidak tertimpa di iterasi berikutnya.
            $programIds = collect($item['programs'])
                ->map(fn (string $shortName): ?int => $programsByShortName[$shortName] ?? null)
                ->filter()
                ->all();

            $image = $this->writePlaceholderImage($item['name']);

            $facility = Facility::query()->updateOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'category' => $item['category'],
                    'location' => $item['location'],
                    'image' => $image,
                    'status' => 'available',
                    'sort_order' => $index + 1,
                ],
            );

            $facility->studyPrograms()->sync($programIds);
        }
    }

    /**
     * Gambar placeholder 4:3 untuk satu fasilitas, lalu kembalikan path-nya.
     *
     * Warnanya diturunkan dari nama memakai crc32 supaya tiap fasilitas punya
     * warna berbeda tanpa perlu menyimpan berkas gambar terpisah. File yang
     * sudah ada tidak ditulis ulang, supaya menjalankan seeder berkali-kali
     * tidak mengubah gambar yang mungkin sudah diganti staf lewat admin.
     */
    private function writePlaceholderImage(string $name): string
    {
        $path = self::IMAGE_DIRECTORY.'/'.Str::slug($name).'.svg';

        $disk = Storage::disk('public');

        if ($disk->exists($path)) {
            return $path;
        }

        $disk->put($path, $this->placeholderSvg($name));

        return $path;
    }

    private function placeholderSvg(string $name): string
    {
        $hue = crc32($name) % 360;

        $title = htmlspecialchars(Str::limit($name, 34), ENT_QUOTES);

        [$first, $second] = $this->huePair($hue);

        return <<<SVG
            <?xml version="1.0" encoding="UTF-8"?>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="800" height="600">
              <defs>
                <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0" stop-color="hsl({$first}, 62%, 88%)"/>
                  <stop offset="1" stop-color="hsl({$second}, 58%, 74%)"/>
                </linearGradient>
              </defs>
              <rect width="800" height="600" fill="url(#bg)"/>
              <g fill="none" stroke="hsl({$second}, 45%, 52%)" stroke-width="10" stroke-linecap="round" opacity="0.5">
                <rect x="300" y="180" width="200" height="240" rx="14"/>
                <path d="M340 240h120M340 300h120M340 360h80"/>
              </g>
              <text x="400" y="490" text-anchor="middle" font-family="system-ui, sans-serif"
                    font-size="30" font-weight="600" fill="hsl({$second}, 50%, 34%)">{$title}</text>
              <text x="400" y="524" text-anchor="middle" font-family="system-ui, sans-serif"
                    font-size="18" fill="hsl({$second}, 40%, 44%)">Foto placeholder - ganti lewat admin</text>
            </svg>
            SVG;
    }

    /**
     * Dua warna sepadatan untuk latar dan garis, dibatasi supaya teks di atasnya
     * tetap terbaca di semua kombinasi.
     *
     * @return array{0: int, 1: int}
     */
    private function huePair(int $hue): array
    {
        return [$hue, ($hue + 32) % 360];
    }
}
