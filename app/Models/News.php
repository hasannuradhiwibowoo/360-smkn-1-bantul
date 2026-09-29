<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'title', 'slug', 'description', 'location', 'involved',
    'event_date', 'content', 'image',
])]
class News extends Model
{
    use HasImage;

    protected $casts = [
        'event_date' => 'date',
        'published_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $news): void {
            if (blank($news->slug) || ! preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string) $news->slug)) {
                $news->slug = static::uniqueSlug($news->title, $news->id);
            }
        });

        static::deleting(function (self $news): void {
            if ($news->image && Storage::disk('public')->exists($news->image)) {
                Storage::disk('public')->delete($news->image);
            }
        });
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'berita';
        $slug = $base;
        $i = 2;

        while (static::query()->where('slug', $slug)->when($ignoreId, fn (Builder $q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Urutan terbaru berdasarkan waktu data ditambahkan, bukan status publikasi.
     */
    #[Scope]
    protected function terbaru(Builder $query): Builder
    {
        return $query->orderByDesc('created_at')->orderByDesc('id');
    }

    /**
     * Tanggal tampil: tanggal kejadian (5W1H) dengan fallback data lama.
     */
    public function getDisplayDateAttribute(): ?Carbon
    {
        return $this->event_date ?? $this->published_at;
    }
}
