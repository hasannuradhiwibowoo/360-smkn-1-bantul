<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasImage
{
    /**
     * Resolve a public URL for the given image column.
     */
    public function imageUrl(?string $column = 'image', ?string $fallback = null): string
    {
        $path = $column ? $this->getAttribute($column) : null;

        if (! $path) {
            return $this->fallbackImageUrl($fallback);
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    public function hasImage(?string $column = 'image'): bool
    {
        return filled($this->getAttribute($column));
    }

    protected function fallbackImageUrl(?string $fallback = null): string
    {
        return $fallback ?? asset('images/placeholder.svg');
    }

    public function scopeWithImage(Builder $query, string $column = 'image'): Builder
    {
        return $query->whereNotNull($column);
    }
}
