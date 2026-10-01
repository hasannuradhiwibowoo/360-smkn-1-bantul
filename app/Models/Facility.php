<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name', 'description', 'category', 'location', 'image', 'status', 'sort_order',
])]
class Facility extends Model
{
    use HasImage;

    /**
     * Status yang dipakai halaman publik. Fasilitas berstatus 'maintenance'
     * dan 'limited' sengaja disembunyikan supaya ruang yang sedang rusak atau
     * masih dibatasi tidak terlihat sama sekali dengan yang siap dipakai.
     */
    public const STATUSES = [
        'available' => 'Tersedia',
        'maintenance' => 'Perbaikan',
        'limited' => 'Terbatas',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        static::deleting(function (self $facility): void {
            if ($facility->image && Storage::disk('public')->exists($facility->image)) {
                Storage::disk('public')->delete($facility->image);
            }
        });
    }

    /**
     * Program keahlian yang memakai fasilitas ini.
     *
     * Dipivot karena satu laboratorium dipakai lebih dari satu jurusan, dan
     * satu jurusan belum tentu punya fasilitas khusus.
     *
     * @return BelongsToMany<StudyProgram, $this>
     */
    public function studyPrograms(): BelongsToMany
    {
        return $this->belongsToMany(StudyProgram::class);
    }

    public function getLabelAttribute(): string
    {
        return $this->name;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    #[Scope]
    protected function available(Builder $query): Builder
    {
        return $query->where('status', 'available');
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Filter untuk halaman publik: kategori dan program keahlian.
     *
     * Pencarian dan filter sengaja di-JoIN lewat whereHas, bukan lewat
     * relasi yang sudah di-eager-load, supaya tidak ada filter yang bisa lolos
     * karena daftar relasi di view sudah ter-cache lebih dulu.
     *
     * Nilai yang difilter diambil dari closure, bukan dari argumen kedua
     * when(). Argumen kedua itu adalah nilai kondisinya, bukan nilai yang
     * dicari: memakai filled($category) sebagai kondisi sambil membaca $value
     * membuat kuerinya menjadi "category = 1" dan filter kategori selalu
     * kosong tanpa error.
     */
    #[Scope]
    protected function filtered(Builder $query, ?string $search, ?string $category, ?int $studyProgramId): Builder
    {
        return $query
            ->when(filled($search), function (Builder $q) use ($search): void {
                $q->where(function (Builder $inner) use ($search): void {
                    foreach (['name', 'description', 'location'] as $column) {
                        $column === 'name'
                            ? $inner->where($column, 'like', "%{$search}%")
                            : $inner->orWhere($column, 'like', "%{$search}%");
                    }
                });
            })
            ->when(filled($category), fn (Builder $q): Builder => $q->where('category', $category))
            ->when(filled($studyProgramId), fn (Builder $q): Builder => $q->whereHas(
                'studyPrograms',
                fn (Builder $inner): Builder => $inner->where('study_programs.id', $studyProgramId)
            ));
    }

    /**
     * Daftar kategori yang benar-benar terpakai, untuk mengisi filter.
     *
     * @return array<int, string>
     */
    public static function categoryList(): array
    {
        return static::query()
            ->available()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();
    }
}
