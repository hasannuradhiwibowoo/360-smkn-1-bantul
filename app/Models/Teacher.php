<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'nip', 'photo', 'position', 'description',
    'study_program_id', 'subject_id', 'category', 'is_active', 'sort_order',
])]
class Teacher extends Model
{
    public const CATEGORY_KEJURUAN = 'kejuruan';

    public const CATEGORY_NORMADA = 'normada';

    public const CATEGORY_TATA_USAHA = 'tata_usaha';

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $attributes = [
        'is_active' => true,
        'sort_order' => 0,
    ];

    protected static function booted(): void
    {
        static::saving(function (self $teacher): void {
            if (blank($teacher->category)) {
                $teacher->category = self::CATEGORY_KEJURUAN;
            }
        });
    }

    /** @return BelongsTo<StudyProgram, $this> */
    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    /** @return BelongsTo<Subject, $this> */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Inisial nama untuk placeholder foto abu-abu.
     */
    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->name)) ?: [];

        $initials = collect($words)
            ->reject(fn (string $word): bool => in_array(Str::lower($word), ['drs.', 'dra.', 's.pd.', 's.t.', 'm.pd.', 'm.t.', 's.kom.', 'm.kom.', 'ir.', 'hj.', 'h.'], true))
            ->take(2)
            ->map(fn (string $word): string => Str::upper(Str::substr($word, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : '?';
    }

    /**
     * Label kategori yang enak dibaca.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            self::CATEGORY_NORMADA => 'Normada',
            self::CATEGORY_TATA_USAHA => 'Tata Usaha',
            default => 'Kejuruan',
        };
    }

    public function hasPhoto(): bool
    {
        return filled($this->photo);
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected function normada(Builder $query): Builder
    {
        return $query->where('category', self::CATEGORY_NORMADA);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
