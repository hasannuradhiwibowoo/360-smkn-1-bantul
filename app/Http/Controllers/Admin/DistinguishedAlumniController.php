<?php

namespace App\Http\Controllers\Admin;

use App\Models\DistinguishedAlumni;
use App\Models\StudyProgram;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Model;

/**
 * CRUD alumni untuk halaman Lulusan Terbaik.
 *
 * Halaman publiknya sudah membaca dari tabel distinguished_alumni (lihat
 * Public\DistinguishedAlumniController), tetapi tidak ada satu pun jalan untuk
 * menambah atau mengubah isinya — satu-satunya cara mengedit alumni adalah
 * menulis langsung ke database. Controller ini yang menutup celah itu.
 */
class DistinguishedAlumniController extends ResourceController
{
    public const STATUSES = ['draft' => 'Draf', 'published' => 'Terbit'];

    public function model(): string
    {
        return DistinguishedAlumni::class;
    }

    public function singular(): string
    {
        return 'Lulusan';
    }

    public function plural(): string
    {
        return 'Lulusan Terbaik';
    }

    public function routePrefix(): string
    {
        return 'distinguished-alumni';
    }

    public function indexRoute(): string
    {
        return 'admin.distinguished-alumni';
    }

    protected function indexRelations(): array
    {
        return ['studyProgram'];
    }

    protected function searchable(): array
    {
        return ['name', 'major', 'current_position', 'current_company'];
    }

    protected function sortable(): array
    {
        return ['sort_order', 'name', 'graduation_year', 'created_at'];
    }

    /**
     * Urutan tampil ditentukan staf lewat kolom sort_order, jadi arah
     * bawaannya menaik — sama seperti Subject dan StudyProgram.
     */
    protected function defaultSortDirection(): string
    {
        return 'asc';
    }

    protected function slugSource(): string
    {
        return 'name';
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::image('photo', 'Foto Alumni', 'Rasio 4:3, maksimal 2MB. Boleh dikosongkan.'),
            ResourceField::make('name', 'Nama Alumni', 'text', [
                'required' => true,
                'width' => 8,
            ]),
            ResourceField::make('graduation_year', 'Tahun Lulus', 'number', [
                'required' => false,
                'width' => 4,
                'help' => 'Contoh: 2024.',
            ]),
            ResourceField::make('slug', 'Slug URL', 'slug', [
                'required' => false,
                'width' => 6,
                'help' => 'Kosongkan untuk otomatis dari nama.',
            ]),
            ResourceField::select('study_program_id', 'Program Keahlian', [], 'studyProgram'),
            ResourceField::make('major', 'Nama Jurusan (Teks)', 'text', [
                'required' => false,
                'width' => 6,
                'help' => 'Kosongkan untuk memakai nama program keahlian di atas.',
            ]),
            ResourceField::make('current_position', 'Posisi Saat Ini', 'text', [
                'required' => false,
                'width' => 6,
            ]),
            ResourceField::make('current_company', 'Perusahaan / Instansi', 'text', [
                'required' => false,
                'width' => 6,
            ]),
            ResourceField::textarea('short_description', 'Ringkasan Profil', false, 3)
                ->withHelp('Satu paragraf singkat, tampil di kartu pada halaman daftar.'),
            ResourceField::make('sort_order', 'Urutan Tampil', 'integer', [
                'required' => false,
                'width' => 6,
                'help' => 'Angka paling kecil tampil paling dulu di halaman publik.',
            ]),
            ResourceField::select('status', 'Status', self::STATUSES, null, true)
                ->withHelp('Hanya "Terbit" yang tampil di halaman publik.'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function options(): array
    {
        return ['status' => self::STATUSES];
    }

    public function describe(Model $record): string
    {
        return (string) ($record->name ?: 'ID '.$record->getKey());
    }

    public function rowActions(Model $record): array
    {
        return [
            [
                'url' => route('admin.distinguished-alumni.achievements.index', ['alumni' => $record->getKey()]),
                'icon' => 'trophy',
                'title' => 'Kelola pencapaian',
                'class' => 'bg-slate-100 text-slate-600 hover:bg-slate-200',
            ],
            [
                'url' => route('informasi.lulusan-terbaik.show', $record),
                'icon' => 'eye',
                'title' => 'Lihat di website',
                'class' => 'bg-slate-100 text-slate-600 hover:bg-slate-200',
                'target' => 'blank',
            ],
        ];
    }

    /**
     * Pilihan program keahlian mengikuti urutan tampil di halaman publik.
     *
     * Bawaan ResourceController mengurutkan berdasarkan kolom label pertama
     * yang ditemukan, yaitu `name`, sehingga urutannya bisa berbeda dengan
     * urutan kartu jurusan pada halaman Join Us.
     */
    protected function relationOptions(string $relation, ?string $labelColumn = null): array
    {
        if ($relation !== 'studyProgram') {
            return parent::relationOptions($relation, $labelColumn);
        }

        return StudyProgram::query()
            ->active()
            ->ordered()
            ->pluck('name', 'id')
            ->all();
    }
}
