<?php

namespace App\Support\Assistant;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use SplFileInfo;

/**
 * Membaca seluruh dokumen pengetahuan asisten dari resources/knowledge.
 *
 * Hasil gabungan di-cache sampai berkas sumber berubah, sehingga tiap chat
 * tidak perlu membaca ulang puluhan file.
 */
class KnowledgeBase
{
    /**
     * Teks gabungan semua dokumen siap disisipkan ke prompt.
     */
    public static function text(): string
    {
        return static::load()['text'];
    }

    /**
     * Jumlah dokumen yang berhasil dimuat (untuk pemeriksaan/uji).
     */
    public static function documentCount(): int
    {
        return static::load()['count'];
    }

    /**
     * Kosongkan cache — dipakai seeder/uji setelah berkas diubah.
     */
    public static function flush(): void
    {
        Cache::forget(config('assistant.knowledge.cache_key'));
    }

    /**
     * @return array{text: string, count: int}
     */
    private static function load(): array
    {
        $path = config('assistant.knowledge.path');
        $key = config('assistant.knowledge.cache_key');
        $cached = Cache::get($key);

        if (is_array($cached) && ($cached['signature'] ?? null) === static::signature($path)) {
            return $cached;
        }

        $data = static::read($path);
        Cache::forever($key, $data);

        return $data;
    }

    /**
     * Cap waktu modifikasi terbaru — penanda kapan cache harus diperbarui.
     */
    private static function signature(string $path): int
    {
        if (! File::isDirectory($path)) {
            return 0;
        }

        return collect(File::allFiles($path))
            ->max(fn (SplFileInfo $file): int => $file->getMTime()) ?? 0;
    }

    /**
     * @return array{text: string, count: int, signature: int}
     */
    private static function read(string $path): array
    {
        $treeDir = $path.'/'.config('assistant.knowledge.tree');
        $documents = [];

        foreach (static::markdownFiles($treeDir) as $file) {
            $content = File::get($file->getPathname());
            [$frontmatter, $body] = static::splitFrontmatter($content);

            $title = $frontmatter['title'] ?? pathinfo($file->getFilename(), PATHINFO_FILENAME);
            $header = '## Dokumen: '.$title;

            if (! empty($frontmatter['source'])) {
                $header .= "\nSumber: ".$frontmatter['source'];
            }

            $documents[] = $header."\n\n".$body;
        }

        $supplement = static::supplementText($path);

        if ($supplement !== '') {
            $documents[] = "## Dokumen: Informasi Tambahan dari Admin\n\n".$supplement;
        }

        return [
            'text' => implode("\n\n---\n\n", $documents),
            'count' => count($documents),
            'signature' => static::signature($path),
        ];
    }

    /**
     * Semua .md kecuali README (hanya panduan, bukan fakta sekolah),
     * diurutkan agar urutan dokumen stabil.
     *
     * @return list<SplFileInfo>
     */
    private static function markdownFiles(string $directory): array
    {
        if (! File::isDirectory($directory)) {
            return [];
        }

        return collect(File::allFiles($directory))
            ->filter(fn (SplFileInfo $file): bool => $file->getExtension() === 'md')
            ->reject(fn (SplFileInfo $file): bool => $file->getFilename() === 'README.md')
            ->sortBy(fn (SplFileInfo $file): string => $file->getRelativePathname())
            ->values()
            ->all();
    }

    /**
     * Blok tambahan dari admin, dikosongkan bila hanya berisi judul/panduan.
     */
    private static function supplementText(string $path): string
    {
        $file = $path.'/'.config('assistant.knowledge.supplement');

        if (! File::isFile($file)) {
            return '';
        }

        [, $body] = static::splitFrontmatter(File::get($file));

        $plain = trim(preg_replace('~^#.*$~m', '', $body) ?? $body);
        $plain = trim(preg_replace('~^>.*$~m', '', $plain) ?? $plain);

        return $plain;
    }

    /**
     * Pisahkan frontmatter YAML sederhana (--- ... ---) dari isi dokumen.
     *
     * @return array{0: array<string, string>, 1: string}
     */
    private static function splitFrontmatter(string $content): array
    {
        $lines = preg_split('#\r\n|\r|\n#', $content) ?: [];

        if (trim($lines[0] ?? '') !== '---') {
            return [[], trim($content)];
        }

        $end = null;

        for ($i = 1, $count = count($lines); $i < $count; $i++) {
            if (trim($lines[$i]) === '---') {
                $end = $i;
                break;
            }
        }

        if ($end === null) {
            return [[], trim($content)];
        }

        $frontmatter = [];

        foreach (array_slice($lines, 1, $end - 1) as $line) {
            if (! str_contains($line, ':')) {
                continue;
            }

            [$key, $value] = explode(':', $line, 2);
            $frontmatter[strtolower(trim($key))] = trim(trim($value), '\'"');
        }

        return [$frontmatter, trim(implode("\n", array_slice($lines, $end + 1)))];
    }
}
