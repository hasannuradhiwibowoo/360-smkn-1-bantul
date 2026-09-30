<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'slug', 'abbreviation', 'description', 'icon', 'badge', 'points',
    'logo', 'image', 'category', 'status', 'sort_order',
])]
class Organization extends Model
{
    use HasImage;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    protected $casts = [
        'sort_order' => 'integer',
        // Daftar poin benefit disimpan sebagai JSON dan dirender sebagai <li>.
        'points' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (self $organization): void {
            if (blank($organization->slug)) {
                $organization->slug = static::uniqueSlug($organization->name, $organization->id);
            }

            if (blank($organization->status)) {
                $organization->status = self::STATUS_ACTIVE;
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn (Builder $q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function getLabelAttribute(): string
    {
        return $this->abbreviation ?: $this->name;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function logoUrl(): string
    {
        return $this->imageUrl('logo');
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
