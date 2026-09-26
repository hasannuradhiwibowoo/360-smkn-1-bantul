<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file_path')->nullable();
            $table->string('original_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('category')->nullable()->index();
            $table->timestamp('uploaded_at')->nullable()->index();
            $table->unsignedInteger('download_count')->default(0);
            $table->enum('status', ['draft', 'published'])->default('published')->index();
            $table->timestamps();
        });

        Schema::create('spmb_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('file_path')->nullable();
            $table->string('original_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->year('year')->nullable()->index();
            $table->enum('category', [
                'Pendaftaran',
                'Persyaratan',
                'Panduan',
                'Pengumuman',
                'Hasil Seleksi',
                'Lainnya',
            ])->default('Lainnya')->index();
            $table->text('description')->nullable();
            $table->timestamp('uploaded_at')->nullable()->index();
            $table->enum('status', ['draft', 'published'])->default('published')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spmb_documents');
        Schema::dropIfExists('downloads');
    }
};
