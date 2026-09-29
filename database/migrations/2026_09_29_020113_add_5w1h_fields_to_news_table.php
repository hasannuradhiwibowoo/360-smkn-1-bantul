<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Field 5W1H untuk Berita: lokasi (di mana), pihak terlibat (siapa),
     * dan tanggal kejadian (kapan) yang dipisah dari waktu publikasi.
     */
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('location')->nullable()->after('description');
            $table->string('involved')->nullable()->after('location');
            $table->date('event_date')->nullable()->after('involved');
        });

        /* Tidak ada lagi konsep draf: seluruh berita langsung tampil. */
        Schema::table('news', function (Blueprint $table) {
            $table->enum('status', ['draft', 'published'])->default('published')->change();
        });

        DB::table('news')->update(['status' => 'published']);
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['location', 'involved', 'event_date']);
        });
    }
};
