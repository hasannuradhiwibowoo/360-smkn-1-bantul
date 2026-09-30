<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom keahlian untuk kartu guru pengajar di dalam kartu jurusan.
 *
 * Kartu itu menampilkan empat baris: nama, jabatan, "Keahlian: …", dan
 * deskripsi. Tiga di antaranya sudah punya kolom (name, position,
 * description); hanya keahlian yang belum, jadi ditambahkan di sini alih-alih
 * dipaksakan masuk ke deskripsi — kalau digabung, admin tidak punya cara
 * mengubah keahlian tanpa ikut mengubah kalimat biografinya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->text('expertise')->nullable()->after('position');
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn('expertise');
        });
    }
};
