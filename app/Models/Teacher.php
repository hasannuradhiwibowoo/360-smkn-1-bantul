<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'nip', 'photo', 'position', 'description', 'expertise',
    'study_program_id', 'subject_id', 'category', 'is_active', 'sort_order',
])]
class Teacher extends Model
{
    use HasImage;

    public const CATEGORY_KEJURUAN = 'kejuruan';

    public const CATEGORY_NORMADA = 'normada';

    public const CATEGORY_TATA_USAHA = 'tata_usaha';

    /**
     * Gelar yang tidak dipakai sebagai sumber inisial.
     *
     * @var array<int, string>
     */
    private const HONORIFICS = [
        'drs', 'dra', 'dr', 'ir', 'hj', 'h',
        's.pd', 's.t', 's.kom', 's.si', 's.e', 's.ag', 's.sn', 's.sos', 's.h', 's.ked', 's.st',
        'm.pd', 'm.t', 'm.kom', 'm.si', 'm.m', 'm.ds', 'm.sn', 'm.hum', 'm.ed', 'm.ag', 'm.pd.i', 'm.si',
        'a.md', 'ph.d',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $attributes = [
        'is_active' => true,
        'sort_order' => 0,
    ];

    protected static function booted(): void
    {
        static::saving(function (self $teacher): void {
            if (blank($teacher->category)) {
                $teacher->category = self::CATEGORY_KEJURUAN;
            }
        });
    }

    /** @return BelongsTo<StudyProgram, $this> */
    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    /** @return BelongsTo<Subject, $this> */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Inisial nama untuk placeholder foto abu-abu.
     * Gelar (Drs., S.Pd., M.Pd., dst.) diabaikan agar inisial tetap bermakna.
     */
    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->name)) ?: [];

        $names = collect($words)
            ->map(fn (string $word): string => trim($word, '.,;'))
            ->reject(fn (string $word): bool => $word === '' || in_array(Str::lower($word), self::HONORIFICS, true))
            ->values();

        $initials = $names->count() === 1
            ? Str::upper(Str::substr($names->first(), 0, 2))
            : $names->take(2)->map(fn (string $word): string => Str::upper(Str::substr($word, 0, 1)))->implode('');

        return $initials !== '' ? $initials : '?';
    }

    /**
     * Label kategori yang enak dibaca.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            self::CATEGORY_NORMADA => 'Normada',
            self::CATEGORY_TATA_USAHA => 'Tata Usaha',
            default => 'Kejuruan',
        };
    }

    public function isNormada(): bool
    {
        return $this->category === self::CATEGORY_NORMADA;
    }

    public function hasPhoto(): bool
    {
        return filled($this->photo);
    }

    /**
     * URL foto guru.
     *
     * HasImage::imageUrl() sudah menangani tiga bentuk isi kolom `photo`:
     * URL penuh (http/https), path storage ("teachers/abc.jpg"), dan kosong
     * (memakai $fallback). Itulah sebabnya foto contoh dari Unsplash bisa
     * dipakai apa adanya tanpa diunggah lebih dulu.
     */
    public function photoUrl(?string $fallback = null): string
    {
        if (Str::startsWith((string) $this->photo, 'guru-normada/')) {
            return asset($this->photo);
        }

        return $this->imageUrl('photo', $fallback);
    }

    /**
     * Jenjang pendidikan untuk kartu guru.
     *
     * Kolom `position` menyimpan jabatan dan pendidikan dalam satu kalimat,
     * contoh: "Guru Matematika — S2 Pendidikan Matematika, UNY". Bagian
     * setelah pemisah itulah yang tampil di kartu.
     *
     * Pemisahnya yang dipakai sebagai penanda, BUKAN nama mata pelajaran.
     * Alasannya dua kasus nyata pada data sekolah ini:
     *   "Guru PJOK — S1 ..."                  → mapelnya "Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)"
     *   "Guru Pendidikan Agama Islam — S2 ..." → mapelnya "Pendidikan Agama dan Budi Pekerti"
     * Keduanya tidak sama persis dengan nama mapel, jadi mencocokkan mapel
     * akan salah memotong ("Islam — S2 Pendidikan Islam, ...").
     *
     * Kalau pemisahnya tidak ada, seluruh isi position dikembalikan supaya
     * tidak ada yang hilang.
     */
    public function education(): ?string
    {
        $position = trim((string) $this->position);

        if ($position === '') {
            return null;
        }

        // Pemisah yang lazim dipakai: em dash, en dash, atau hyphen berdiri sendiri.
        $parts = preg_split('/\s+[—–]\s+|\s+-\s+/u', $position, 2);

        if (is_array($parts) && count($parts) === 2) {
            $candidate = trim($parts[1]);

            // Hanya dipakai kalau bentuknya memang jenjang pendidikan
            // (S1/S2/S3/D3/D4, atau gelar profesi). Ini yang mencegah
            // "Islam — S2 ..." lolos ketika pemisahnya tidak ada.
            if (preg_match('/^(S[123]|D[34])\b/u', $candidate) === 1) {
                return $candidate;
            }
        }

        return $position;
    }

    /**
     * Lama pengalaman mengajar dalam tahun, diambil dari kalimat penutup
     * deskripsi ("… Pengalaman mengajar 15 tahun.").
     *
     * Sengaja diturunkan, bukan kolom tersendiri: teksnya sudah ada di
     * deskripsi sehingga tidak ada dua sumber yang bisa saling bertentangan.
     * Mengubah angka berarti mengubah kalimat penutup deskripsi — dan kalau
     * kalimat itu dihapus, barisnya tidak ditampilkan sama sekali alih-alih
     * menampilkan angka basi.
     */
    public function experience(): ?int
    {
        $description = (string) $this->description;

        if (preg_match('/pengalaman\s+(?:mengajar\s+)?(\d+)\s*tahun/iu', $description, $matches) !== 1) {
            return null;
        }

        return (int) $matches[1];
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected function normada(Builder $query): Builder
    {
        return $query->where('category', self::CATEGORY_NORMADA);
    }

    #[Scope]
    protected function kejuruan(Builder $query): Builder
    {
        return $query->where('category', self::CATEGORY_KEJURUAN);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
