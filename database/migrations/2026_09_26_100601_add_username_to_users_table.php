<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 60)->nullable()->after('name');
        });

        DB::table('users')->select(['id', 'name', 'email'])->orderBy('id')->each(function (object $user) {
            DB::table('users')
                ->where('id', $user->id)
                ->update(['username' => $this->uniqueUsername((string) $user->name, (int) $user->id)]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 60)->nullable(false)->change();
            $table->unique('username');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }

    /**
     * Turunkan nama menjadi username huruf kecil tanpa spasi, lalu tambahkan
     * angka bila nama tersebut sudah dipakai pengguna lain.
     */
    private function uniqueUsername(string $name, int $userId): string
    {
        $base = Str::of($name)
            ->lower()
            ->replaceMatches('/[^a-z0-9]+/', '.')
            ->trim('.')
            ->limit(50, '')
            ->when(fn (string $value) => $value === '', fn () => 'user')
            ->value();

        $candidate = $base;
        $suffix = 1;

        while (DB::table('users')->where('username', $candidate)->where('id', '!=', $userId)->exists()) {
            $candidate = $base.'.'.$suffix;
            $suffix++;
        }

        return $candidate;
    }
};
