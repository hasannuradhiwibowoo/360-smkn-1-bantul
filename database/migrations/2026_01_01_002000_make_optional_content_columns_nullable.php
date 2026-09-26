<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom berikut tidak wajib diisi pada formulir admin, tetapi initially
     * dibuat NOT NULL tanpa default sehingga insert dengan nilai kosong gagal
     * pada MySQL strict mode.
     */
    private const COLUMNS = [
        'subjects' => ['slug'],
        'study_programs' => ['slug'],
        'study_program_materials' => ['grade'],
        'school_buildings' => ['slug'],
        'news_categories' => ['slug'],
        'news' => ['slug'],
        'achievements' => ['rank'],
        'organizations' => ['slug'],
        'visions' => ['statement'],
        'vision_pillars' => ['slug'],
        'missions' => ['statement'],
        'objectives' => ['statement'],
        'home_greetings' => ['greeting'],
        'gallery' => ['image'],
    ];

    public function up(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                foreach ($columns as $column) {
                    if (Schema::hasColumn($blueprint->getTable(), $column)) {
                        $blueprint->string($column)->nullable()->change();
                    }
                }
            });
        }
    }

    public function down(): void
    {
        foreach (self::COLUMNS as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                foreach ($columns as $column) {
                    if (Schema::hasColumn($blueprint->getTable(), $column)) {
                        $blueprint->string($column)->nullable(false)->change();
                    }
                }
            });
        }
    }
};
