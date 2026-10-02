<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name', 'program', 'description', 'image', 'image_alt', 'sort_order',
])]
class BusinessUnit extends Model
{
    use HasFactory;
    use HasImage;

    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        // Hanya salinan di storage yang dihapus. Berkas aslinya masih dipakai
        // halaman lain dan tetap ada di public/, jadi tidak ikut hilang.
        static::deleting(function (self $unit): void {
            if ($unit->image && Storage::disk('public')->exists($unit->image)) {
                Storage::disk('public')->delete($unit->image);
            }
        });
    }

    public function getLabelAttribute(): string
    {
        return $this->name;
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
