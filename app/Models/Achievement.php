<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'student_name', 'competition_name', 'level', 'location',
    'image', 'date', 'description',
])]
class Achievement extends Model
{
    use HasImage;

    protected $casts = [
        'date' => 'date',
    ];

    protected static function booted(): void
    {
        static::deleting(function (self $achievement): void {
            if ($achievement->image && Storage::disk('public')->exists($achievement->image)) {
                Storage::disk('public')->delete($achievement->image);
            }
        });
    }

    /**
     * Urutan terbaru berdasarkan tanggal perlombaan.
     */
    #[Scope]
    protected function terbaru(Builder $query): Builder
    {
        return $query->orderByDesc('date')->orderByDesc('id');
    }

    #[Scope]
    protected function search(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('student_name', 'like', "%{$term}%")
                ->orWhere('competition_name', 'like', "%{$term}%")
                ->orWhere('level', 'like', "%{$term}%")
                ->orWhere('location', 'like', "%{$term}%");
        });
    }

    #[Scope]
    protected function filter(Builder $query, array $filters): Builder
    {
        return $query
            ->search($filters['search'] ?? null)
            ->when($filters['level'] ?? null, fn (Builder $q, string $level) => $q->where('level', $level));
    }
}
