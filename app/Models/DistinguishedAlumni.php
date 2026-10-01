<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'slug', 'photo', 'graduation_year', 'study_program_id', 'major',
    'current_position', 'current_company', 'short_description', 'sort_order', 'status',
])]
class DistinguishedAlumni extends Model
{
    use HasImage;

    protected $table = 'distinguished_alumni';

    protected $casts = [
        'graduation_year' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Program keahlian yang dilalui alumni ini.
     *
     * Kartu di daftar dan profil detail sama-sama memakai kolom `major`
     * sebagai teks utama dan relasi ini sebagai cadangannya. Tanpa relasi
     * ini, setiap alumni yang membiarkan `major` kosong akan tampil tanpa
     * nama jurusan sama sekali, dan tidak ada error yang menunjukkannya,
     * karena relasi yang hilang hanya dibaca dengan `?->`.
     */
    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    protected static function booted(): void
    {
        // Kolom slug punya unique index dan tidak menerima null. Form admin
        // sudah mengisinya lewat ResourceController, tapi seeder, tes, dan
        // penyisipan manual lain tidak. Tanpa penjaga di sini, salah satu
        // pemanggil itu gagal dengan NOT NULL constraint yang tidak
        // menjelaskan kenapa.
        static::saving(function (self $alumni): void {
            if (blank($alumni->slug)) {
                $alumni->slug = static::uniqueSlug($alumni->name, $alumni->id);
            }
        });

        static::deleting(function (self $alumni): void {
            if ($alumni->photo && Storage::disk('public')->exists($alumni->photo)) {
                Storage::disk('public')->delete($alumni->photo);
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

    /**
     * Pencapaian alumni, terurut sesuai urutan tampil.
     */
    public function achievements(): HasMany
    {
        return $this->hasMany(AlumniAchievement::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Kategori unik dari seluruh pencapaian alumni (untuk filter & label card).
     *
     * @return array<int, string>
     */
    public function categoryList(): array
    {
        $categories = $this->achievements->pluck('category')->merge(
            $this->achievements->pluck('level')
                ->filter()
                ->map(fn (string $level) => in_array(strtolower($level), ['internasional', 'nasional'], true) ? ucfirst(strtolower($level)) : null)
        );

        return $categories->filter()->unique()->values()->all();
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    #[Scope]
    protected function withCategory(Builder $query, ?string $category): Builder
    {
        if (blank($category)) {
            return $query;
        }

        return $query->whereHas('achievements', function (Builder $q) use ($category) {
            $q->where('category', $category)
                ->orWhere('level', $category);
        });
    }
}
