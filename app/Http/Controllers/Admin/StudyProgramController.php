<?php

namespace App\Http\Controllers\Admin;

use App\Models\StudyProgram;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * CRUD jurusan (program keahlian).
 *
 * Rute admin untuk study_programs dulu sengaja tidak ada — lihat
 * AdminAccessTest::test_static_content_admin_routes_are_removed, yang masih
 * menyebut 'admin.study-programs.index' sebagai rute yang harus absen.
 * Keputusan itu dibalik di sini: isi kartu jurusan di halaman Join Us
 * (deskripsi, daftar yang dipelajari, prospek karier, foto) kini harus bisa
 * diubah admin, dan controller ini yang menyediakannya.
 */
class StudyProgramController extends ResourceController
{
    public function model(): string
    {
        return StudyProgram::class;
    }

    public function singular(): string
    {
        return 'Jurusan';
    }

    public function plural(): string
    {
        return 'Jurusan';
    }

    public function routePrefix(): string
    {
        return 'study-programs';
    }

    public function indexRoute(): string
    {
        return 'admin.study-programs';
    }

    protected function searchable(): array
    {
        return ['name', 'short_name', 'description'];
    }

    protected function sortable(): array
    {
        return ['sort_order', 'name', 'created_at'];
    }

    protected function defaultSortDirection(): string
    {
        return 'asc';
    }

    protected function applyFilters(Builder $query, Request $request): void
    {
        $query->when(
            $request->query('is_active'),
            fn (Builder $q, string $value) => $q->where('is_active', $value === '1'),
        );
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::make('name', 'Nama Jurusan', 'text', ['required' => true, 'width' => 8]),
            ResourceField::make('short_name', 'Kode Singkat', 'text', [
                'required' => false,
                'width' => 4,
                'help' => 'Tampil sebagai label pada kartu, contoh: RPL.',
            ]),
            ResourceField::make('slug', 'Slug URL', 'slug', ['required' => false, 'width' => 6, 'help' => 'Kosongkan untuk otomatis dari nama.']),
            ResourceField::make('sort_order', 'Urutan Kartu', 'integer', [
                'required' => false,
                'width' => 6,
                'help' => 'Kartu di halaman Join Us diurutkan dari angka terkecil.',
            ]),
            ResourceField::icon('icon', 'Ikon Kartu', 'Ikon di kartu jurusan pada halaman Join Us.'),
            ResourceField::checkbox('is_active', 'Tampilkan di halaman publik', true),
            ResourceField::image('image', 'Foto Kartu', 'Rasio 16:9, maksimal 2MB. Kosongkan untuk placeholder abu-abu.'),
            ResourceField::list('gallery', 'Dokumentasi Foto', 5, 'Satu URL atau path foto per baris. Foto pertama tampil paling besar.'),
            ResourceField::textarea('description', 'Deskripsi Singkat', false, 3),
            ResourceField::list('what_is_learned', 'Garis Besar Yang Dipelajari', 5, 'Satu poin per baris.'),
            ResourceField::list('career_prospects', 'Prospek Profesi & Karir', 5, 'Satu tag per baris.'),
        ];
    }

    public function options(): array
    {
        return ['is_active' => ['1' => 'Aktif', '0' => 'Nonaktif']];
    }

    protected function slugSource(): string
    {
        return 'name';
    }
}
