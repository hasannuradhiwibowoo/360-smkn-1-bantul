<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'slug', 'category', 'sort_order', 'icon', 'chip_label',
])]
class Subject extends Model
{
    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected $attributes = [
        'sort_order' => 0,
    ];

    protected static function booted(): void
    {
        static::saving(function (self $subject): void {
            if (blank($subject->slug)) {
                $subject->slug = static::uniqueSlug($subject->name, $subject->id);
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

    /** @return HasMany<Teacher, $this> */
    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class);
    }

    public function getLabelAttribute(): string
    {
        return $this->name;
    }

    /**
     * Urutan chip filter di halaman Join Us.
     *
     * Tiebreaker-nya `id`, bukan `name`: baris yang sort_order-nya masih 0
     * (mis. mapel yang dibuat lewat tes) jadi berurutan sesuai urutan
     * pembuatannya, bukan bergantung pada aturan pengurutan huruf database.
     */
    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
