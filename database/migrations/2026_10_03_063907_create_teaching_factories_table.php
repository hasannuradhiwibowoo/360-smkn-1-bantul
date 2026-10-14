<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mitra Teaching Factory (TeFa) dan jurusan pengelolanya.
     *
     * Halaman /profil/teaching-factory sebelumnya hanya menampilkan keadaan
     * kosong. Isinya sekarang disimpan di tabel supaya bisa disunting lewat
     * admin, sama seperti unit BLUD dan dudi PKL.
     *
     * Satu mitra bisa dikelola lebih dari satu jurusan (mis. mitra perangkat
     * lunak merangkap TKJ), jadi jurusannya lewat tabel pivot, bukan kolom
     * di `teaching_factories`.
     */
    public function up(): void
    {
        // Tabel ini dulu dibuat oleh migration scaffold
        // `create_study_program_tables` dan tidak pernah dipakai model mana pun.
        // Sisa tabelnya dibuang dulu di sini supaya database yang sudah
        // menjalankan scaffold tetap bisa menampung skema yang sebenarnya.
        Schema::dropIfExists('teaching_factories');

        Schema::create('teaching_factories', function (Blueprint $table) {
            $table->id();
            $table->string('partner_name');
            // Jenis kerja sama disimpan sebagai teks, bukan enum: daftar jenis
            // bertambah seiring kebutuhan sekolah dan dikelola admin.
            $table->string('cooperation_type')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->text('description')->nullable();
            $table->string('website')->nullable();
            $table->string('logo')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('study_program_teaching_factory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teaching_factory_id')->constrained()->cascadeOnDelete();
            $table->foreignId('study_program_id')->constrained()->cascadeOnDelete();
            // Nama index dipatok manual: nama bawaan Laravel untuk kombinasi
            // kolom ini melewati batas 64 karakter identifier MySQL.
            $table->unique(['teaching_factory_id', 'study_program_id'], 'tefa_study_program_unique');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_program_teaching_factory');
        Schema::dropIfExists('teaching_factories');
    }
};
