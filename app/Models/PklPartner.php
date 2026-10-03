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
    'name', 'category', 'address', 'leader', 'website',
    'description', 'image', 'image_alt', 'sort_order',
])]
class PklPartner extends Model
{
    use HasFactory;
    use HasImage;

    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected static function booted(): void
    {
        // Hanya salinan di disk publik yang dihapus. Berkas asli gambar dummy
        // tetap ada di public/gambar/pkl/ dan dipakai ulang oleh seeder, jadi
        // tidak ikut hilang.
        static::deleting(function (self $partner): void {
            if ($partner->image && Storage::disk('public')->exists($partner->image)) {
                Storage::disk('public')->delete($partner->image);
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
