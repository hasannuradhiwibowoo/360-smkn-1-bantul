<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name', 'slug', 'photo', 'graduation_year', 'study_program_id', 'major',
    'current_position', 'current_company', 'short_description', 'sort_order', 'status',
])]
class DistinguishedAlumni extends Model
{
    use HasImage;

    protected $table = 'distinguished_alumni';

    protected static function booted(): void
    {
        static::deleting(function (self $alumni): void {
            if ($alumni->photo && Storage::disk('public')->exists($alumni->photo)) {
                Storage::disk('public')->delete($alumni->photo);
            }
        });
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
