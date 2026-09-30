<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tiga kolom yang dibutuhkan kartu organisasi di halaman Join Us.
 *
 * Sebelumnya kartu itu dibaca dari config('school.join_us_organizations'),
 * bukan dari tabel ini — jadi menu admin "Organisasi" bisa disimpan tanpa
 * mengubah apa pun di halaman publik. Kolom-kolom ini yang membuat tabelnya
 * mampu menampung seluruh isi kartu, sehingga menu itu benar-benar bekerja.
 *
 * `points` menyimpan daftar poin benefit sebagai JSON. Sebelumnya poin-poin
 * itu digabung ke dalam kolom `description` oleh seeder, dan penggabungan itu
 * yang membuat strukturnya hilang: kartu merendernya sebagai <li>, sedangkan
 * description adalah satu blok teks.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('description');
            $table->string('badge')->nullable()->after('icon');
            $table->json('points')->nullable()->after('badge');
        });
    }

    public function down(): void
    {
        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn(['icon', 'badge', 'points']);
        });
    }
};
