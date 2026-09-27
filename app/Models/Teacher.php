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

    /**
     * Gelar yang tidak dipakai sebagai sumber inisial.
     *
     * @var array<int, string>
     */
    private const HONORIFICS = [
        'drs', 'dra', 'dr', 'ir', 'hj', 'h',
        's.pd', 's.t', 's.kom', 's.si', 's.e', 's.ag', 's.sn', 's.sos', 's.h', 's.ked', 's.st',
        'm.pd', 'm.t', 'm.kom', 'm.si', 'm.m', 'm.ds', 'm.sn', 'm.hum', 'm.ed', 'm.ag', 'm.pd.i', 'm.si',
        'a.md', 'ph.d',
    ];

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
     * Gelar (Drs., S.Pd., M.Pd., dst.) diabaikan agar inisial tetap bermakna.
     */
    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->name)) ?: [];

        $names = collect($words)
            ->map(fn (string $word): string => trim($word, '.,;'))
            ->reject(fn (string $word): bool => $word === '' || in_array(Str::lower($word), self::HONORIFICS, true))
            ->values();

        $initials = $names->count() === 1
            ? Str::upper(Str::substr($names->first(), 0, 2))
            : $names->take(2)->map(fn (string $word): string => Str::upper(Str::substr($word, 0, 1)))->implode('');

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

    public function isNormada(): bool
    {
        return $this->category === self::CATEGORY_NORMADA;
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
