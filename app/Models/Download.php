<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'file_path', 'original_name', 'mime_type', 'file_size', 'category', 'uploaded_at', 'download_count', 'status'])]
class Download extends Model
{
    protected $casts = [
        'uploaded_at' => 'datetime',
        'file_size' => 'integer',
        'download_count' => 'integer',
    ];

    protected static function booted(): void
    {
        static::deleting(function (self $download): void {
            if ($download->file_path && Storage::disk('public')->exists($download->file_path)) {
                Storage::disk('public')->delete($download->file_path);
            }
        });
    }

    public function downloadUrl(): ?string
    {
        return $this->file_path ? Storage::disk('public')->url($this->file_path) : null;
    }

    public function humanSize(): string
    {
        $bytes = (int) $this->file_size;

        if ($bytes <= 0) {
            return '-';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $power = $bytes > 0 ? (int) floor(log($bytes, 1024)) : 0;
        $power = min($power, count($units) - 1);

        return round($bytes / (1024 ** $power), $power === 0 ? 0 : 1).' '.$units[$power];
    }

    public function getExtensionAttribute(): string
    {
        return strtoupper(pathinfo((string) $this->original_name, PATHINFO_EXTENSION)) ?: 'FILE';
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    #[Scope]
    protected function latest(Builder $query): Builder
    {
        return $query->orderByDesc('uploaded_at')->orderByDesc('id');
    }

    #[Scope]
    protected function filter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, fn (Builder $q, string $t) => $q->where(
                fn (Builder $sub) => $sub->where('title', 'like', "%{$t}%")
                    ->orWhere('original_name', 'like', "%{$t}%")
            ))
            ->when($filters['category'] ?? null, fn (Builder $q, string $c) => $q->where('category', $c))
            ->when($filters['year'] ?? null, fn (Builder $q, int $y) => $q->whereYear('uploaded_at', $y));
    }
}
