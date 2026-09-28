<?php

namespace App\Http\Controllers\Admin;

use App\Models\Teacher;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TeacherController extends ResourceController
{
    public function model(): string
    {
        return Teacher::class;
    }

    public function singular(): string
    {
        return 'Guru';
    }

    public function plural(): string
    {
        return 'Guru';
    }

    public function routePrefix(): string
    {
        return 'teachers';
    }

    public function indexRoute(): string
    {
        return 'admin.teachers';
    }

    protected function indexRelations(): array
    {
        return ['subject'];
    }

    protected function searchable(): array
    {
        return ['name', 'nip', 'position', 'description'];
    }

    protected function sortable(): array
    {
        return ['sort_order', 'name', 'created_at'];
    }

    protected function applyFilters(Builder $query, Request $request): void
    {
        $query->when($request->query('category'), fn (Builder $q, string $value) => $q->where('category', $value))
            ->when($request->query('subject'), fn (Builder $q, string $value) => $q->where('subject_id', $value));
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::make('name', 'Nama Lengkap & Gelar', 'text', ['required' => true, 'width' => 6]),
            ResourceField::make('nip', 'NIP', 'text', ['required' => false, 'width' => 6]),
            ResourceField::select('category', 'Kategori', self::CATEGORIES, null, true),
            ResourceField::select('subject_id', 'Mata Pelajaran', [], 'subject', false),
            ResourceField::make('position', 'Jabatan / Keterangan', 'text', ['required' => false, 'width' => 6]),
            ResourceField::make('sort_order', 'Urutan Tampil', 'integer', ['required' => false, 'width' => 6]),
            ResourceField::checkbox('is_active', 'Tampilkan di halaman publik', true),
            ResourceField::image('photo', 'Foto', 'Rasio 3:4, maksimal 2MB. Kosongkan untuk placeholder abu-abu.'),
            ResourceField::textarea('description', 'Deskripsi Singkat', false, 4),
        ];
    }

    public const CATEGORIES = [
        Teacher::CATEGORY_NORMADA => 'Normada (Mapel Umum)',
        Teacher::CATEGORY_KEJURUAN => 'Kejuruan',
        Teacher::CATEGORY_TATA_USAHA => 'Tata Usaha',
    ];

    public function options(): array
    {
        return ['category' => self::CATEGORIES];
    }

    protected function afterWrite(Model $record, Request $request): void
    {
        // Checkbox yang tidak dicentang mengirim nilai "0"/kosong. Untuk guru,
        // ketidakhadiran field ini pada form pembuatan dianggap aktif agar
        // data hasil seeder tidak ikut hilang karena form tidak mengirim apa pun.
        if (! $request->has('is_active') && ! $record->is_active) {
            $record->forceFill(['is_active' => true])->save();
        }
    }
}
