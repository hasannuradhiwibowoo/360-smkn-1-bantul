<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'slug', 'short_name', 'description', 'what_is_learned',
    'competencies', 'career_prospects', 'image', 'gallery', 'icon',
    'accent_color', 'sort_order', 'is_active',
])]
class StudyProgram extends Model
{
    use HasImage;

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        // Ketiga kolom ini menyimpan daftar (satu item per baris di formulir
        // admin) dan dirender sebagai <li> / tag pada kartu jurusan.
        'what_is_learned' => 'array',
        'competencies' => 'array',
        'career_prospects' => 'array',
        'gallery' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (self $program): void {
            if (blank($program->slug)) {
                $program->slug = static::uniqueSlug($program->name, $program->id);
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn (Builder $q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    /** @return HasMany<Achievement, $this> */
    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class);
    }

    /**
     * Guru pengajar program keahlian ini, dipakai kartu jurusan di Join Us.
     *
     * @return HasMany<Teacher, $this>
     */
    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    public function getLabelAttribute(): string
    {
        return $this->short_name ?: $this->name;
    }

    /**
     * URL publik setiap foto dokumentasi halaman jurusan.
     *
     * Isi kolom `gallery` boleh berupa URL eksternal (http/https) atau path
     * di disk `public`; keduanya dinormalkan di sini supaya view tidak perlu
     * menyelesaikan URL sendiri.
     *
     * @return list<string>
     */
    public function galleryUrls(): array
    {
        return collect($this->gallery ?? [])
            ->filter(fn ($path) => filled($path))
            ->map(fn (string $path) => Str::startsWith($path, ['http://', 'https://', '//'])
                ? $path
                : Storage::disk('public')->url($path))
            ->values()
            ->all();
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
