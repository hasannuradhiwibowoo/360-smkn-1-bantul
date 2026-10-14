<?php

namespace App\Http\Controllers\Admin;

use App\Models\PklPartner;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Model;

/**
 * CRUD dudi PKL.
 *
 * Daftar dudi di halaman /informasi/pkl sebelumnya berasal dari dokumen
 * Excel. Dengan controller ini, isinya dikelola dari tabel pkl_partners.
 */
class PklPartnerController extends ResourceController
{
    /**
     * Folder upload di dalam disk publik. Harus sama dengan folder yang
     * dipakai PklPartnerSeeder supaya gambar hasil seeder dan unggahan admin
     * bercampur di satu tempat.
     */
    private const IMAGE_DIRECTORY = 'pkl';

    public function model(): string
    {
        return PklPartner::class;
    }

    public function singular(): string
    {
        return 'Dudi PKL';
    }

    public function plural(): string
    {
        return 'Dudi PKL';
    }

    public function routePrefix(): string
    {
        return 'pkl-partners';
    }

    public function indexRoute(): string
    {
        return 'admin.pkl-partners';
    }

    protected function searchable(): array
    {
        return ['name', 'category', 'address', 'description'];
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
            ResourceField::image('image', 'Logo / Gambar Dudi', 'Rasio 4:3, maksimal 2MB. Biarkan kosong untuk memakai gambar dummy.')
                ->withAttributes(['directory' => self::IMAGE_DIRECTORY]),
            ResourceField::make('name', 'Nama Dudi', 'text', [
                'required' => true,
                'width' => 8,
            ]),
            ResourceField::combobox('category', 'Kategori', $this->categoryOptions()),
            ResourceField::make('address', 'Alamat', 'text', [
                'required' => false,
                'width' => 6,
                'help' => 'Alamat singkat, tampil kecil di bawah nama pada kartu.',
            ]),
            ResourceField::make('leader', 'Nama Pimpinan', 'text', [
                'required' => false,
                'width' => 6,
            ]),
            ResourceField::make('website', 'Situs Web', 'url', [
                'required' => false,
                'width' => 12,
                'help' => 'Opsional. Boleh URL lengkap, path seperti /kontak, atau anchor.',
            ]),
            ResourceField::textarea('description', 'Deskripsi Singkat', false, 3)
                ->withHelp('Satu kalimat, tampil di bawah alamat pada kartu.'),
            ResourceField::make('image_alt', 'Teks Alternatif Gambar', 'text', [
                'required' => false,
                'width' => 12,
                'help' => 'Deskripsi singkat gambar untuk pembaca layar.',
            ]),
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

    /**
     * @return array<string, string>
     */
    private function categoryOptions(): array
    {
        $options = ['PT', 'CV', 'Perusahaan', 'Instansi Pemerintah', 'Lembaga Pendidikan', 'Perbankan'];

        return array_combine($options, $options);
    }
}
