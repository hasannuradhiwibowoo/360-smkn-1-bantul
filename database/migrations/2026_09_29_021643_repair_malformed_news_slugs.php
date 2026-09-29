<?php

use App\Models\News;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Perbaiki slug lama yang tidak valid (mis. berisi "/" atau ":"),
     * agar URL halaman detail berita dapat dibuka.
     */
    public function up(): void
    {
        News::query()->get()->each(function (News $news): void {
            if (! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string) $news->slug)) {
                $news->slug = null;
                $news->save();
            }
        });
    }

    public function down(): void
    {
        //
    }
};
