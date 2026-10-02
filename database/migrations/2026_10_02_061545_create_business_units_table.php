<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Unit BLUD yang tampil di halaman /blud.
     *
     * Sebelum tabel ini, isinya masih array PHP di HomeController::blud(),
     * jadi satu-satunya cara mengubah kartu unit adalah menyentuh kode. Tabel
     * ini memindahkannya ke database supaya bisa disunting lewat admin,
     * sama seperti sarana prasarana.
     */
    public function up(): void
    {
        Schema::create('business_units', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Teks bebas, bukan foreign key ke study_programs: isi yang ada
            // sekarang belum semua nama jurusan, misalnya "Bisnis Ritel &
            // Digital Marketing" dan "siswa-siswi SMK Negeri 1 Bantul".
            $table->string('program')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_units');
    }
};
