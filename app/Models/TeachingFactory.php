<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'partner_name', 'cooperation_type', 'year',
    'description', 'website', 'logo', 'image', 'image_alt',
    'status', 'sort_order',
])]
class TeachingFactory extends Model
{
    use HasFactory;
    use HasImage;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    public const STATUSES = [
        self::STATUS_ACTIVE => 'Aktif',
        self::STATUS_INACTIVE => 'Nonaktif',
    ];

    protected $casts = [
        'year' => 'integer',
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        // Hanya salinan di disk publik yang dihapus. Berkas sumber gambar tetap
        // ada di public/ dan tidak ikut hilang.
        static::deleting(function (self $partner): void {
            foreach (['image', 'logo'] as $column) {
                if ($partner->{$column} && Storage::disk('public')->exists($partner->{$column})) {
                    Storage::disk('public')->delete($partner->{$column});
                }
            }
        });
    }

    /**
     * Jurusan yang mengelola kerja sama ini.
     *
     * Dipivot karena satu mitra bisa dipakai lebih dari satu program keahlian,
     * dan satu jurusan bisa punya banyak mitra.
     *
     * @return BelongsToMany<StudyProgram, $this>
     */
    public function studyPrograms(): BelongsToMany
    {
        return $this->belongsToMany(StudyProgram::class);
    }

    /**
     * Label singkat jurusan pengelola untuk chip di halaman publik.
     *
     * @return list<string>
     */
    public function programShortNames(): array
    {
        return $this->studyPrograms
            ->map(fn (StudyProgram $program): string => $program->short_name ?: $program->name)
            ->filter()
            ->values()
            ->all();
    }

    public function getLabelAttribute(): string
    {
        return $this->partner_name;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('partner_name');
    }
}
