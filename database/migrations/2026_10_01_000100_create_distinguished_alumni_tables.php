<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distinguished_alumni', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('photo')->nullable();
            $table->unsignedSmallInteger('graduation_year')->nullable()->index();
            $table->foreignId('study_program_id')->nullable()->constrained('study_programs')->nullOnDelete();
            $table->string('major')->nullable();
            $table->string('current_position')->nullable();
            $table->string('current_company')->nullable();
            $table->text('short_description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->enum('status', ['draft', 'published'])->default('published')->index();
            $table->timestamps();
        });

        Schema::create('alumni_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distinguished_alumni_id')
                ->constrained('distinguished_alumni')
                ->cascadeOnDelete();
            $table->string('title');
            $table->string('category')->index();
            $table->text('description');
            $table->string('organization')->nullable();
            $table->string('year', 16)->nullable();
            $table->string('period', 32)->nullable();
            $table->string('level')->nullable();
            $table->text('extra_info')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni_achievements');
        Schema::dropIfExists('distinguished_alumni');
    }
};
