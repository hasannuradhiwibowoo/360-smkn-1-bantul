<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dudi (dunia usaha dan dunia industri) tempat PKL siswa.
     *
     * Daftar ini berasal dari dokumen Excel "List DUDI PKL RPL" dan dipindahkan
     * ke tabel supaya bisa disunting lewat admin, bukan ditempel sebagai array
     * di kode.
     */
    public function up(): void
    {
        Schema::create('pkl_partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Kategori disimpan sebagai teks, bukan enum: daftar kategori
            // bertambah seiring kebutuhan sekolah dan dikelola admin.
            $table->string('category')->nullable();
            $table->string('address')->nullable();
            // Nama pimpinan/penanggung jawab dudi. Banyak entri belum punya,
            // jadi nullable.
            $table->string('leader')->nullable();
            $table->string('website')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkl_partners');
    }
};
