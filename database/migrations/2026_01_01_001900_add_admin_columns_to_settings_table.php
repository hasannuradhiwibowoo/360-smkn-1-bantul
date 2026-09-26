<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table): void {
            $table->unsignedSmallInteger('sort_order')->default(0)->after('label');
            $table->boolean('is_required')->default(false)->after('sort_order');
            $table->text('help')->nullable()->after('is_required');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table): void {
            $table->dropColumn(['sort_order', 'is_required', 'help']);
        });
    }
};
