<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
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
}
