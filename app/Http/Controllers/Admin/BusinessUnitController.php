<?php

namespace App\Http\Controllers\Admin;

use App\Models\BusinessUnit;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Model;

/**
 * CRUD unit BLUD.
 *
 * Kartu unit di halaman /blud sebelumnya dikunci di HomeController::blud()
 * sebagai array PHP, jadi satu-satunya cara mengubahnya adalah menyentuh
 * kode. Controller ini memindahkannya ke tabel business_units.
 */
class BusinessUnitController extends ResourceController
{
    /**
     * Folder upload di dalam disk publik.
     *
     * Default ResourceField memakai nama field sebagai folder, sehingga semua
     * foto di situs inibertumpuk di image/. Folder sendiri lebih mudah
     * dicadangkan dan dibersihkan.
     */
    private const IMAGE_DIRECTORY = 'blud';

    public function model(): string
    {
        return BusinessUnit::class;
    }

    public function singular(): string
    {
        return 'Unit BLUD';
    }

    public function plural(): string
    {
        return 'Unit BLUD';
    }

    public function routePrefix(): string
    {
        return 'business-units';
    }

    public function indexRoute(): string
    {
        return 'admin.business-units';
    }

    protected function searchable(): array
    {
        return ['name', 'program', 'description'];
    }

    protected function sortable(): array
    {
        return ['sort_order', 'name', 'created_at'];
    }

    /**
     * Urutan tampil ditentukan lewat sort_order, sama seperti halaman publik.
     */
    protected function defaultSortDirection(): string
    {
        return 'asc';
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::image('image', 'Foto Unit', 'Rasio 16:9, maksimal 2MB.')
                ->withAttributes(['directory' => self::IMAGE_DIRECTORY]),
            ResourceField::make('name', 'Nama Unit', 'text', [
                'required' => true,
                'width' => 6,
            ]),
            ResourceField::make('program', 'Program / Jurusan', 'text', [
                'required' => false,
                'width' => 6,
                'help' => 'Tampil sebagai "Dikelola oleh …". Kosongkan bila unit tidak dikelola jurusan.',
            ]),
            ResourceField::make('image_alt', 'Teks Alternatif Foto', 'text', [
                'required' => false,
                'width' => 12,
                'help' => 'Deskripsi singkat foto untuk pembaca layar.',
            ]),
            ResourceField::textarea('description', 'Deskripsi', false, 3)
                ->withHelp('Satu atau dua kalimat, tampil di bawah nama pada kartu.'),
            ResourceField::make('sort_order', 'Urutan Tampil', 'integer', [
                'required' => false,
                'width' => 6,
                'help' => 'Angka paling kecil tampil paling dulu.',
            ]),
        ];
    }

    public function describe(Model $record): string
    {
        return (string) ($record->name ?: 'ID '.$record->getKey());
    }
}
