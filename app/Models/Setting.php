<?php

namespace App\Models;

use App\Support\SettingGroupCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'value', 'type', 'group', 'label'])]
class Setting extends Model
{
    public const GROUP_JOIN_US = 'join_us';

    protected $casts = [
        'value' => 'string',
    ];

    /**
     * Setiap perubahan membatalkan memo grup supaya pembaca berikutnya
     * (Setting::group) melihat nilai terbaru pada request yang sama.
     */
    protected static function booted(): void
    {
        static::saved(function (): void {
            app(SettingGroupCache::class)->forget();
        });

        static::deleted(function (): void {
            app(SettingGroupCache::class)->forget();
        });
    }

    /**
     * Ambil nilai setting, kembalikan null bila tidak ada.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        $setting = static::query()->where('key', $key)->first();

        return $setting?->value ?? $default;
    }

    /**
     * Simpan (buat atau perbarui) satu setting.
     */
    public static function put(string $key, ?string $value, string $group = 'general', string $type = 'text', ?string $label = null): self
    {
        return static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group, 'type' => $type, 'label' => $label],
        );
    }

    /**
     * Semua setting pada satu grup, dikembalikan sebagai map key => value.
     *
     * Hasilnya dimemoikan per request oleh SettingGroupCache: satu halaman
     * publik sering membaca grup yang sama berkali-kali.
     *
     * @return array<string, string|null>
     */
    public static function group(string $group): array
    {
        return app(SettingGroupCache::class)->remember(
            $group,
            fn (): array => static::query()
                ->where('group', $group)
                ->pluck('value', 'key')
                ->all(),
        );
    }

    /**
     * Hapus satu setting, sehingga pembacanya kembali ke nilai bawaan config.
     *
     * Dipakai tombol "kembalikan ke bawaan" pada editor konten Join Us.
     * Menghapus barisnya lebih tepat daripada menulis string kosong: nilai
     * kosong akan menutupi nilai bawaan secara permanen dan tidak bisa
     * dibedakan dari field yang memang sengaja dikosongkan staf.
     */
    public static function forget(string $key): void
    {
        static::query()->where('key', $key)->delete();

        // delete() massal tidak memicu event model, jadi memo grup dibatalkan
        // manual di sini.
        app(SettingGroupCache::class)->forget();
    }
}
