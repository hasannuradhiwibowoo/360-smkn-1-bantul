<?php

namespace App\Http\Controllers\Admin;

use App\Models\StudyProgram;
use App\Models\TeachingFactory;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Model;

/**
 * CRUD mitra Teaching Factory.
 *
 * Halaman /profil/teaching-factory sebelumnya hanya menampilkan keadaan
 * kosong. Dengan controller ini, isinya dikelola dari tabel teaching_factories
 * supaya daftar mitra bisa disunting tanpa menyentuh kode.
 */
class TeachingFactoryController extends ResourceController
{
    /**
     * Folder upload di dalam disk publik. Harus unik per resource supaya
     * berkas Teaching Factory tidak bercampur dengan gambar halaman lain.
     */
    private const IMAGE_DIRECTORY = 'tefa';

    public function model(): string
    {
        return TeachingFactory::class;
    }

    public function singular(): string
    {
        return 'Mitra Teaching Factory';
    }

    public function plural(): string
    {
        return 'Teaching Factory';
    }

    public function routePrefix(): string
    {
        return 'teaching-factories';
    }

    public function indexRoute(): string
    {
        return 'admin.teaching-factories';
    }

    /**
     * Dipakai form agar pilihan jurusan langsung terisi.
     */
    protected function indexRelations(): array
    {
        return ['studyPrograms'];
    }

    protected function searchable(): array
    {
        return ['partner_name', 'cooperation_type', 'description'];
    }

    protected function sortable(): array
    {
        return ['sort_order', 'partner_name', 'year', 'created_at'];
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
            ResourceField::image('image', 'Foto Kegiatan', 'Rasio 4:3, maksimal 2MB. Boleh dikosongkan.')
                ->withAttributes(['directory' => self::IMAGE_DIRECTORY]),
            ResourceField::make('partner_name', 'Nama Mitra', 'text', [
                'required' => true,
                'width' => 8,
            ]),
            ResourceField::multiselect('study_program_ids', 'Jurusan Pengelola', 'studyPrograms', [], false)
                ->withHelp('Bisa pilih lebih dari satu jurusan. Kosongkan bila belum ditentukan.'),
            ResourceField::combobox('cooperation_type', 'Jenis Kerja Sama', $this->cooperationOptions())
                ->withHelp('Pilih dari daftar, atau ketik jenis baru bila belum ada.'),
            ResourceField::make('year', 'Tahun Mulai', 'integer', [
                'required' => false,
                'width' => 4,
            ]),
            ResourceField::make('website', 'Situs Web', 'url', [
                'required' => false,
                'width' => 12,
                'help' => 'Opsional. Boleh URL lengkap, path seperti /kontak, atau anchor.',
            ]),
            ResourceField::textarea('description', 'Deskripsi Kerja Sama', false, 3)
                ->withHelp('Satu atau dua kalimat singkat, tampil di bawah nama mitra pada kartu.'),
            ResourceField::image('logo', 'Logo Mitra', 'Opsional. Rasio 1:1, maksimal 2MB.')
                ->withAttributes(['directory' => self::IMAGE_DIRECTORY]),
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
            ResourceField::select('status', 'Status', TeachingFactory::STATUSES, null, true, true)
                ->withHelp('Hanya mitra "Aktif" yang tampil di halaman publik.'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function options(): array
    {
        return [
            'cooperation_type' => $this->cooperationOptions(),
            'status' => TeachingFactory::STATUSES,
        ];
    }

    public function describe(Model $record): string
    {
        return (string) ($record->partner_name ?: 'ID '.$record->getKey());
    }

    /**
     * Jurusan mengikuti urutan kartu jurusan di halaman Join Us.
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

    /**
     * @return array<string, string>
     */
    private function cooperationOptions(): array
    {
        $options = ['Kelas industri', 'Praktik kerja lapangan', 'Proyek bersama', 'Guru tamu', 'Pelatihan'];

        return array_combine($options, $options);
    }
}
