<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom tampilan untuk chip filter mata pelajaran di halaman Join Us.
 *
 * Sebelumnya delapan chip itu ditulis tetap di dalam Blade, sementara nama
 * mata pelajaran yang sebenarnya ada di tabel `subjects`. Akibatnya mapel baru
 * tidak pernah punya chip sendiri: guru yang memakainya hanya muncul di bawah
 * "Semua Guru". Tiga kolom di bawah ini yang membuat chip bisa dibaca dari
 * tabel tanpa mengubah tampilannya sama sekali.
 *
 * Backfill-nya sengaja ditaruh di sini, bukan di seeder: server yang sudah
 * jalan menjalankan `migrate`, bukan `db:seed`, sehingga tanpa ini database
 * yang sudah terisi akan tetap punya urutan kosong dan tampilan chip berubah.
 */
return new class extends Migration
{
    /**
     * Urutan chip yang berlaku sekarang, persis seperti tertulis di Blade.
     *
     * Urutannya bukan alfabetis dan tidak boleh "dirapikan": inilah urutan
     * yang dilihat pengunjung hari ini, dan mengubahnya berarti mengubah
     * halaman publik tanpa ada yang meminta.
     *
     * @var list<array{name: string, icon: string, chip_label: string|null}>
     */
    private const CHIPS = [
        ['name' => 'Bahasa Indonesia', 'icon' => 'book', 'chip_label' => null],
        ['name' => 'Bahasa Jawa', 'icon' => 'scroll', 'chip_label' => null],
        ['name' => 'Bahasa Inggris', 'icon' => 'language', 'chip_label' => null],
        ['name' => 'Matematika', 'icon' => 'calculator', 'chip_label' => null],
        ['name' => 'PJOK / Olahraga', 'icon' => 'volleyball', 'chip_label' => null],
        ['name' => 'Pendidikan Agama', 'icon' => 'hands-praying', 'chip_label' => null],
        ['name' => 'PPKn & Sejarah', 'icon' => 'landmark', 'chip_label' => null],
        // Satu-satunya chip yang teksnya berbeda dari nama mapelnya. Di Blade
        // lama ini ditulis manual sebagai "IPAS & Seni", sementara nilai
        // pencocokannya tetap nama panjang.
        ['name' => 'IPAS & Seni Budaya', 'icon' => 'palette', 'chip_label' => 'IPAS & Seni'],
    ];

    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->unsignedSmallInteger('sort_order')->default(0)->after('category');
            $table->string('icon')->nullable()->after('sort_order');
            // Dinamai `chip_label`, BUKAN `label`: model ini sudah punya
            // accessor getLabelAttribute(), dan accessor Eloquent menutupi
            // kolom bernama sama. Kalau kolomnya diberi nama `label`, isinya
            // tidak akan pernah terbaca dan kegagalannya senyap.
            $table->string('chip_label')->nullable()->after('icon');
        });

        $this->backfillChips();
    }

    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropColumn(['sort_order', 'icon', 'chip_label']);
        });
    }

    /**
     * Isi kolom baru untuk baris yang sudah ada.
     *
     * Hanya menyentuh baris yang sort_order-nya masih 0 (nilai default), jadi
     * menjalankan ulang migrasi ini tidak akan menimpa urutan yang sudah
     * diatur staf lewat menu Mata Pelajaran.
     */
    private function backfillChips(): void
    {
        foreach (self::CHIPS as $index => $chip) {
            DB::table('subjects')
                ->where('name', $chip['name'])
                ->where(fn ($query) => $query->whereNull('sort_order')->orWhere('sort_order', 0))
                ->update([
                    'sort_order' => $index + 1,
                    'icon' => $chip['icon'],
                    'chip_label' => $chip['chip_label'],
                ]);
        }
    }
};
