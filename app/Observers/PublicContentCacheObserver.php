<?php

namespace App\Observers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Mengosongkan cache halaman publik ketika konten yang tampil di
 * halaman tersebut berubah lewat panel admin. Dipakai bersama oleh
 * semua model konten publik, jadi cukup satu class.
 */
class PublicContentCacheObserver
{
    public function saved(Model $model): void
    {
        $this->flushPublicPageCache();
    }

    public function deleted(Model $model): void
    {
        $this->flushPublicPageCache();
    }

    /**
     * Cache halaman publik ditandai prefix "public-page:" saat ditulis,
     * sedangkan cache driver bawaan (file/database) tidak mendukung
     * penghapusan per prefix, jadi seluruh cache dibersihkan. Cache ini
     * hanya menyimpan HTML halaman publik, jadi flush penuh aman dan murah.
     */
    private function flushPublicPageCache(): void
    {
        Cache::flush();
    }
}
