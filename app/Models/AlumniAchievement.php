<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'distinguished_alumni_id', 'title', 'category', 'description', 'organization',
    'year', 'period', 'level', 'extra_info', 'sort_order',
])]
class AlumniAchievement extends Model
{
    public const CATEGORIES = [
        'Karier',
        'Prestasi',
        'Kompetisi',
        'Teknologi',
        'Wirausaha',
        'Akademik',
        'Kontribusi',
    ];

    protected $table = 'alumni_achievements';

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(DistinguishedAlumni::class, 'distinguished_alumni_id', 'id', 'distinguishedAlumni');
    }

    /**
     * Batasi daftar pencapaian pada satu alumni.
     *
     * Dipakai panel admin: pencapaian tidak punya halaman daftar sendiri,
     * melainkan dikelola dari dalam satu alumni, jadi daftarnya harus selalu
     * tersaring lebih dulu. Tanpa scope ini, achievements() bawaan Eloquent
     * yang dipakai sebagai relasi akan mengembalikan capaian seluruh alumni.
     */
    #[Scope]
    protected function forAlumni(Builder $query, int|string|null $alumniId): Builder
    {
        if (blank($alumniId)) {
            return $query;
        }

        return $query->where('distinguished_alumni_id', $alumniId);
    }
}
