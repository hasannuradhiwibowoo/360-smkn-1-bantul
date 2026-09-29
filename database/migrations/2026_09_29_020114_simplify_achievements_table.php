<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tingkat lomba menjadi teks bebas (tidak dibatasi enum) dan
     * ditambahkan lokasi perlombaan.
     */
    public function up(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->string('level', 100)->nullable()->change();
        });

        if (! Schema::hasColumn('achievements', 'location')) {
            Schema::table('achievements', function (Blueprint $table) {
                $table->string('location')->nullable()->after('level');
            });
        }

        /* Status lama di luar enum dinormalisasi lebih dulu agar rebuild tabel
           tidak melanggar CHECK constraint. */
        DB::table('achievements')
            ->whereNotIn('status', ['draft', 'published'])
            ->update(['status' => 'published']);

        /* Tidak ada lagi konsep draf/unggulan: seluruh prestasi langsung tampil. */
        Schema::table('achievements', function (Blueprint $table) {
            $table->enum('status', ['draft', 'published'])->default('published')->change();
        });

        DB::table('achievements')->update(['status' => 'published']);
    }

    public function down(): void
    {
        Schema::table('achievements', function (Blueprint $table) {
            $table->dropColumn('location');
        });
    }
};
