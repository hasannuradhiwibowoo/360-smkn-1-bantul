<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('class_name')->nullable();
            $table->foreignId('study_program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('competition_name');
            $table->string('competition_type')->nullable()->index();
            $table->string('rank');
            $table->enum('level', ['Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'])
                ->nullable()->index();
            $table->string('image')->nullable();
            $table->date('date')->nullable()->index();
            $table->text('description')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['draft', 'published'])->default('published')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
