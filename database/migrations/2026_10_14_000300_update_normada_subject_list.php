<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Mengganti daftar mata pelajaran normada ke daftar resmi sekolah.
 *
 * Delapan mapel lama hasil seeder memakai nama gabungan ("PPKn & Sejarah",
 * "IPAS & Seni Budaya") dan nama pendek ("PJOK / Olahraga", "Pendidikan
 * Agama") yang tidak persis sama dengan nama resmi mata pelajaran. Daftar
 * inilah yang muncul sebagai pilihan saat mengedit guru di admin dan sebagai
 * badge mapel di halaman publik, jadi keduanya ikut terkoreksi di sini.
 *
 * Baris mapel yang di-rename tetap memakai id yang sama, sehingga guru yang
 * terhubung lewat teachers.subject_id otomatis mengikuti tanpa perlu
 * dipindah. Itu sebabnya "PPKn & Sejarah" berubah menjadi PPKn sekaligus:
 * guru PPKn dan Sejarah yang tadinya berbagi satu baris kini sama-sama
 * berada di PPKn, dan staf dapat memindahkan guru Sejarah ke mapel
 * "Sejarah" yang baru dibuat lewat menu Mata Pelajaran. Pola yang sama dipakai
 * untuk "IPAS & Seni Budaya": baris lamanya menjadi Seni Budaya, dan "IPAS"
 * dibuat sebagai mapel terpisah.
 *
 * Backfill-nya sengaja ditaruh di migrasi, bukan di seeder: server yang sudah
 * jalan menjalankan `migrate`, bukan `db:seed`, sehingga tanpa ini database
 * yang sudah terisi tetap memakai nama lama. Seeder tetap punya salinannya
 * untuk instalasi baru — pada `migrate:fresh --seed` migrasi ini berjalan
 * saat tabel subjects masih kosong, jadi yang menentukan di sana adalah
 * seeder.
 */
return new class extends Migration
{
    /**
     * Nama mapel lama → nama resmi yang baru.
     *
     * @var array<string, string>
     */
    private const RENAMES = [
        'Pendidikan Agama' => 'Pendidikan Agama dan Budi Pekerti',
        'PPKn & Sejarah' => 'Pendidikan Pancasila dan Kewarganegaraan (PPKn)',
        'PJOK / Olahraga' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)',
        'IPAS & Seni Budaya' => 'Seni Budaya',
    ];

    /**
     * Mapel yang dibuat migrasi ini karena tidak berasal dari rename.
     *
     * "PPKn & Sejarah" dan "IPAS & Seni Budaya" masing-masing menampung dua
     * mapel dalam satu baris. Baris lamanya tetap dipakai untuk salah satu
     * bagian (PPKn dan Seni Budaya), sedangkan bagian lainnya — "Sejarah" dan
     * "IPAS" — dibuat sebagai baris baru di sini supaya keduanya terpisah.
     *
     * @var list<string>
     */
    private const CREATED = [
        'Sejarah',
        'IPAS',
    ];

    /**
     * Daftar lengkap dan urutan chip, sesuai urutan resmi yang diminta.
     *
     * "Bahasa Jawa" dan "IPAS" dipertahankan walau tidak ada di daftar resmi
     * delapan mapel, karena guru yang memakainya masih tampil di halaman
     * publik dan mapelnya tidak boleh hilang.
     *
     * @var array<string, string|null> nama => teks pendek chip
     */
    private const SUBJECTS = [
        'Pendidikan Agama dan Budi Pekerti' => 'Pendidikan Agama',
        'Pendidikan Pancasila dan Kewarganegaraan (PPKn)' => 'PPKn',
        'Bahasa Indonesia' => null,
        'Matematika' => null,
        'Bahasa Inggris' => null,
        'Sejarah' => null,
        'IPAS' => null,
        'Seni Budaya' => null,
        'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)' => 'PJOK',
        'Bahasa Jawa' => null,
    ];

    public function up(): void
    {
        // Instalasi baru (`migrate:fresh --seed`) tidak punya baris subjects
        // sama sekali saat migrasi ini berjalan. Daftar awalnya sengaja
        // diserahkan ke JoinUsSeeder, bukan dibuat di sini: kalau migrasi
        // membuatnya juga, baris-baris itu akan ada bahkan pada database yang
        // tidak pernah di-seed, dan setiap tes yang membuat mapel contoh
        // (mis. "Matematika") akan bentrok slug dengan baris bawaan.
        if (! DB::table('subjects')->exists()) {
            return;
        }

        // Baris uji coba "Fisika Dbg" yang tertinggal di database pengembangan
        // tidak punya guru dan tidak ada di daftar resmi, jadi dibersihkan di
        // sini supaya tidak lagi muncul sebagai pilihan di formulir guru.
        DB::table('subjects')->where('name', 'Fisika Dbg')->delete();

        $now = now();

        foreach (self::RENAMES as $old => $new) {
            DB::table('subjects')
                ->where('name', $old)
                ->update(['name' => $new, 'updated_at' => $now]);
        }

        foreach (self::SUBJECTS as $name => $chipLabel) {
            $slug = Str::slug($name);

            $exists = DB::table('subjects')
                ->where('name', $name)
                ->orWhere('slug', $slug)
                ->exists();

            if ($exists) {
                continue;
            }

            DB::table('subjects')->insert([
                'name' => $name,
                'slug' => $slug,
                'category' => 'normada',
                'chip_label' => $chipLabel,
                'sort_order' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Urutan, slug, dan teks chip diset ulang untuk seluruh daftar supaya
        // urutan chip di halaman publik menaik sesuai daftar resmi. Slug ikut
        // disusun ulang karena beberapa nama berubah, dan slug bawaan yang
        // tertinggal akan membingungkan pencarian di admin.
        foreach (array_keys(self::SUBJECTS) as $index => $name) {
            DB::table('subjects')
                ->where('name', $name)
                ->update([
                    'slug' => Str::slug($name),
                    'sort_order' => $index + 1,
                    'chip_label' => self::SUBJECTS[$name],
                    'updated_at' => $now,
                ]);
        }
    }

    public function down(): void
    {
        // Mapel buatan migrasi ini hanya dihapus bila belum dipakai guru.
        // Kalau sudah dipakai, membiarkannya adalah satu-satunya pilihan yang
        // tidak melepas mapel guru secara diam-diam.
        foreach (self::CREATED as $name) {
            DB::table('subjects')
                ->where('name', $name)
                ->whereNotExists(fn ($query) => $query
                    ->selectRaw('1')
                    ->from('teachers')
                    ->whereColumn('teachers.subject_id', 'subjects.id'))
                ->delete();
        }

        foreach (self::RENAMES as $old => $new) {
            DB::table('subjects')
                ->where('name', $new)
                ->update(['name' => $old]);
        }
    }
};
