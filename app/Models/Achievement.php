<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'student_name', 'class_name', 'study_program_id', 'competition_name',
    'competition_type', 'rank', 'level', 'image', 'date', 'description',
    'is_featured', 'status',
])]
class Achievement extends Model
{
    use HasImage;

    public const LEVELS = ['Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'];

    protected $casts = [
        'date' => 'date',
        'is_featured' => 'boolean',
    ];

    /** @return BelongsTo<StudyProgram, $this> */
    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    #[Scope]
    protected function latest(Builder $query): Builder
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
                ->orWhere('class_name', 'like', "%{$term}%")
                ->orWhere('rank', 'like', "%{$term}%")
                ->orWhereHas('studyProgram', fn (Builder $p) => $p->where('name', 'like', "%{$term}%"));
        });
    }

    #[Scope]
    protected function filter(Builder $query, array $filters): Builder
    {
        return $query
            ->search($filters['search'] ?? null)
            ->when($filters['year'] ?? null, fn (Builder $q, int $year) => $q->whereYear('date', $year))
            ->when($filters['study_program'] ?? null, fn (Builder $q, string $slug) => $q->whereHas(
                'studyProgram',
                fn (Builder $program) => $program->where('slug', $slug),
            ))
            ->when($filters['level'] ?? null, fn (Builder $q, string $l) => $q->where('level', $l))
            ->when($filters['type'] ?? null, fn (Builder $q, string $t) => $q->where('competition_type', $t));
    }

    public function getYearAttribute(): ?int
    {
        return $this->date?->year;
    }
}
