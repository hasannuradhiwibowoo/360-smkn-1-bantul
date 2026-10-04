<?php

namespace App\Support;

use Closure;

/**
 * Menyimpan hasil Setting::group() selama satu request/proses.
 *
 * Satu kali render halaman Join Us memanggil Setting::group('join_us') berkali-kali
 * (nilai utama, alur, keunggulan, FAQ, dan daftar field yang diubah), padahal
 * kuerinya selalu sama. Tanpa memoisasi, satu halaman menjalankan kueri identik
 * itu empat sampai lima kali.
 *
 * Objek ini didaftarkan sebagai singleton di container, jadi cache-nya hidup
 * selama satu request pada PHP-FPM (container dibangun ulang tiap request) dan
 * otomatis kosong lagi pada request berikutnya. Setiap penulisan lewat
 * Setting::put()/forget() memanggil forget() supaya nilai yang baru disimpan
 * langsung terbaca pada request yang sama.
 */
final class SettingGroupCache
{
    /**
     * @var array<string, array<string, string|null>>
     */
    private array $groups = [];

    /**
     * @param  Closure(): array<string, string|null>  $resolver
     * @return array<string, string|null>
     */
    public function remember(string $group, Closure $resolver): array
    {
        return $this->groups[$group] ??= $resolver();
    }

    /**
     * Kosongkan cache satu grup, atau seluruhnya bila grup tidak disebut.
     */
    public function forget(?string $group = null): void
    {
        if ($group === null) {
            $this->groups = [];

            return;
        }

        unset($this->groups[$group]);
    }
}
