<?php

use App\Models\Facility;
use App\Models\StudyProgram;
use App\Support\FacilityPhoto;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Ganti data contoh Sarana Prasarana (nama gedung dan foto SVG placeholder)
     * dengan foto asli sekolah di public/sarana prasarana.
     *
     * FacilitySeeder memakai updateOrCreate() berdasarkan nama, jadi baris
     * contoh yang namanya berbeda tidak akan ikut berubah kalau seeder
     * dijalankan. Migration ini yang menutup celah itu untuk instalasi yang
     * datanya sudah terisi: baris contoh dihapus, lalu baris baru diisi.
     *
     * Hapus dulu supaya tidak ada fasilitas contoh yang tertinggal tampil di
     * halaman publik berdampingan dengan data asli.
     */
    public function up(): void
    {
        // Hanya bertindak kalau data contoh memang ada. Instalasi baru yang
        // belum di-seed (termasuk database tes) tidak boleh ikut terisi, karena
        // isi tabelnya menjadi tanggung jawab FacilitySeeder.
        if (! $this->removeDemoFacilities()) {
            return;
        }

        $programsByShortName = StudyProgram::query()->pluck('id', 'short_name');

        foreach ($this->data() as $index => $item) {
            $path = FacilityPhoto::import($item['source'], $item['filename']);

            // Berkas sumbernya hilang: lewati daripada menunjuk berkas tak ada.
            if ($path === null) {
                continue;
            }

            $programIds = collect($item['programs'])
                ->map(fn (string $shortName): ?int => $programsByShortName[$shortName] ?? null)
                ->filter()
                ->all();

            $facility = Facility::query()->updateOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'category' => $item['category'],
                    'location' => null,
                    'image' => $path,
                    'status' => 'available',
                    'sort_order' => $index + 1,
                ],
            );

            $facility->studyPrograms()->sync($programIds);
        }
    }

    public function down(): void
    {
        //
    }

    /**
     * Hapus fasilitas contoh beserta foto placeholder SVG-nya.
     *
     * Mengembalikan true kalau ada baris contoh yang dihapus, supaya pemanggil
     * tahu migration ini memang perlu mengganti data.
     */
    private function removeDemoFacilities(): bool
    {
        $disk = Storage::disk('public');

        $demoFacilities = Facility::query()
            ->where('image', 'like', 'facilities/demo/%')
            ->get();

        if ($demoFacilities->isEmpty()) {
            return false;
        }

        $demoFacilities->each(function (Facility $facility) use ($disk): void {
            if ($facility->image && $disk->exists($facility->image)) {
                $disk->delete($facility->image);
            }

            $facility->delete();
        });

        return true;
    }

    /**
     * @return array<int, array{
     *     name: string,
     *     description: string,
     *     category: string,
     *     source: string,
     *     filename: string,
     *     programs: array<int, string>
     * }>
     */
    private function data(): array
    {
        return [
            [
                'name' => 'Perpustakaan',
                'description' => 'Ruang baca dengan koleksi buku pelajaran, fiksi, dan referensi untuk menunjang pembelajaran siswa.',
                'category' => 'Perpustakaan',
                'source' => 'sarana prasarana/perpus.jpeg',
                'filename' => 'perpus.jpeg',
                'programs' => [],
            ],
            [
                'name' => 'Pojok Baca',
                'description' => 'Area baca santai di koridor sekolah, dilengkapi rak buku dan bangku untuk mengisi waktu luang.',
                'category' => 'Perpustakaan',
                'source' => 'sarana prasarana/pojokbaca.jpeg',
                'filename' => 'pojokbaca.jpeg',
                'programs' => [],
            ],
            [
                'name' => 'Ruang Wijaya Kusuma',
                'description' => 'Ruang rapat dan pertemuan yang representatif untuk kegiatan sekolah dan tamu.',
                'category' => 'Ruang umum',
                'source' => 'sarana prasarana/ruangwijayakusuma.jpeg',
                'filename' => 'ruangwijayakusuma.jpeg',
                'programs' => [],
            ],
            [
                'name' => 'Masjid',
                'description' => 'Tempat ibadah siswa dan guru dengan bangunan dua lantai di lingkungan sekolah.',
                'category' => 'Ruang umum',
                'source' => 'sarana prasarana/masjid.jpeg',
                'filename' => 'masjid.jpeg',
                'programs' => [],
            ],
            [
                'name' => 'Unit Kesehatan Sekolah (UKS)',
                'description' => 'Ruang kesehatan dengan ruang periksa dan tempat istirahat bagi siswa yang sakit.',
                'category' => 'Ruang umum',
                'source' => 'sarana prasarana/uks.jpeg',
                'filename' => 'uks.jpeg',
                'programs' => [],
            ],
            [
                'name' => 'Cafetaria',
                'description' => 'Kantin sekolah yang menyediakan makanan dan minuman sehat untuk warga sekolah.',
                'category' => 'Kantin',
                'source' => 'sarana prasarana/cafetaria.jpeg',
                'filename' => 'cafetaria.jpeg',
                'programs' => [],
            ],
            [
                'name' => 'Kantin Belakang',
                'description' => 'Area kantin di sisi belakang sekolah dengan beragam pilihan jajanan siswa.',
                'category' => 'Kantin',
                'source' => 'sarana prasarana/kantinbelakang.jpeg',
                'filename' => 'kantinbelakang.jpeg',
                'programs' => [],
            ],
            [
                'name' => 'Parkiran Belakang',
                'description' => 'Area parkir kendaraan siswa yang luas dan beratap di bagian belakang sekolah.',
                'category' => 'Area parkir',
                'source' => 'sarana prasarana/parkiranbelakang.jpeg',
                'filename' => 'parkiranbelakang.jpeg',
                'programs' => [],
            ],
            [
                'name' => 'Taman Sekolah',
                'description' => 'Taman hijau dengan aneka tanaman dan jalur pejalan kaki untuk suasana belajar yang asri.',
                'category' => 'Taman',
                'source' => 'sarana prasarana/taman.jpeg',
                'filename' => 'taman.jpeg',
                'programs' => [],
            ],
            [
                'name' => 'Gedung Utama',
                'description' => 'Gedung utama dengan gerbang dan halaman depan sebagai wajah SMK Negeri 1 Bantul.',
                'category' => 'Gedung',
                'source' => 'sarana prasarana/depansekolah.jpeg',
                'filename' => 'depansekolah.jpeg',
                'programs' => [],
            ],
        ];
    }
};
