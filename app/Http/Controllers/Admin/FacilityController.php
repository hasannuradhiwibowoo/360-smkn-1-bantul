<?php

namespace App\Http\Controllers\Admin;

use App\Models\Facility;
use App\Models\StudyProgram;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * CRUD sarana dan prasarana.
 *
 * Halaman publik memakai tabel facilities yang sudah ada sejak awal
 * (see HomeController::saranaPrasarana), tetapi tabelnya tidak pernah diisi.
 */
class FacilityController extends ResourceController
{
    /**
     * Kategori yang disarankan di form admin.
     *
     * Ini hanya saran, bukan daftar tertutup. Fieldnya memakai `combobox`,
     * jadi staf bisa mengetik kategori baru yang tidak ada di daftar ini —
     * kategori di sekolah memang terus bertambah dan memaksa memilih dari
     * daftar tetap membuat mereka asal memilih agar field terisi.
     *
     * Catatan soal duplikasi: kolom `category` memakai collation
     * `utf8mb4_unicode_ci`, jadi MySQL sendiri sudah menyamakan "Ruang kelas"
     * dan "Ruang Kelas" saat `DISTINCT` dan `WHERE`. Yang tidak diurus database
     * adalah spasi, jadi `ResourceController` meratakan spasi ganda dan spasi
     * di ujung sebelum disimpan.
     */
    public const CATEGORIES = [
        'Ruang kelas' => 'Ruang kelas',
        'Laboratorium' => 'Laboratorium',
        'Perpustakaan' => 'Perpustakaan',
        'Lapangan' => 'Lapangan',
        'Fasilitas program keahlian' => 'Fasilitas program keahlian',
        'Ruang umum' => 'Ruang umum',
    ];

    public function model(): string
    {
        return Facility::class;
    }

    public function singular(): string
    {
        return 'Fasilitas';
    }

    public function plural(): string
    {
        return 'Sarana Prasarana';
    }

    public function routePrefix(): string
    {
        return 'facilities';
    }

    public function indexRoute(): string
    {
        return 'admin.facilities';
    }

    /**
     * Dipakai form edit agar pilihan program keahlian langsung terisi.
     */
    protected function indexRelations(): array
    {
        return ['studyPrograms'];
    }

    protected function searchable(): array
    {
        return ['name', 'description', 'location', 'category'];
    }

    protected function sortable(): array
    {
        return ['sort_order', 'name', 'category', 'created_at'];
    }

    /**
     * Urutan tampil ditentukan lewat sort_order, sama seperti halaman publik.
     */
    protected function defaultSortDirection(): string
    {
        return 'asc';
    }

    protected function applyFilters(Builder $query, Request $request): void
    {
        $query->when(
            $request->query('status'),
            fn (Builder $q, string $value) => $q->where('status', $value)
        );
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::image('image', 'Foto Fasilitas', 'Rasio 4:3, maksimal 2MB. Boleh dikosongkan.'),
            ResourceField::make('name', 'Nama Fasilitas', 'text', [
                'required' => true,
                'width' => 8,
            ]),
            ResourceField::make('location', 'Lokasi', 'text', [
                'required' => false,
                'width' => 4,
                'help' => 'Contoh: Gedung A.',
            ]),
            ResourceField::combobox('category', 'Kategori', self::CATEGORIES, true, true)
                ->withHelp('Pilih dari daftar, atau ketik kategori baru bila belum ada.'),
            ResourceField::textarea('description', 'Deskripsi', false, 3)
                ->withHelp('Satu atau dua kalimat singkat, tampil di bawah nama pada kartu.'),
            ResourceField::multiselect('study_program_ids', 'Program Keahlian yang Memakai', 'studyPrograms', [], false)
                ->withHelp('Kosongkan bila fasilitas dipakai semua jurusan, seperti ruang kelas.'),
            ResourceField::make('sort_order', 'Urutan Tampil', 'integer', [
                'required' => false,
                'width' => 6,
                'help' => 'Angka paling kecil tampil paling dulu.',
            ]),
            ResourceField::select('status', 'Status', Facility::STATUSES, null, true, true)
                ->withHelp('Hanya "Tersedia" yang tampil di halaman publik.'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function options(): array
    {
        return [
            'category' => self::CATEGORIES,
            'status' => Facility::STATUSES,
        ];
    }

    public function describe(Model $record): string
    {
        return (string) ($record->name ?: 'ID '.$record->getKey());
    }

    /**
     * Program keahlian mengikuti urutan kartu jurusan di halaman Join Us.
     */
    protected function relationOptions(string $relation, ?string $labelColumn = null): array
    {
        if ($relation !== 'studyPrograms') {
            return parent::relationOptions($relation, $labelColumn);
        }

        return StudyProgram::query()
            ->active()
            ->ordered()
            ->pluck('name', 'id')
            ->all();
    }
}
