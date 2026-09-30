<?php

namespace App\Http\Controllers\Admin;

use App\Models\Organization;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrganizationController extends ResourceController
{
    public function model(): string
    {
        return Organization::class;
    }

    public function singular(): string
    {
        return 'Organisasi';
    }

    public function plural(): string
    {
        return 'Organisasi';
    }

    public function routePrefix(): string
    {
        return 'organizations';
    }

    public function indexRoute(): string
    {
        return 'admin.organizations';
    }

    protected function searchable(): array
    {
        return ['name', 'abbreviation', 'description'];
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
        $query->when($request->query('status'), fn (Builder $q, string $value) => $q->where('status', $value));
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::make('name', 'Nama Lengkap', 'text', ['required' => true, 'width' => 8]),
            ResourceField::make('abbreviation', 'Singkatan', 'text', ['required' => false, 'width' => 4, 'help' => 'Contoh: OSIS.']),
            ResourceField::make('slug', 'Slug URL', 'slug', ['required' => false, 'width' => 6, 'help' => 'Kosongkan untuk otomatis dari nama.']),
            ResourceField::make('category', 'Kategori', 'text', ['required' => false, 'width' => 6, 'help' => 'Contoh: siswa, keagamaan.']),
            ResourceField::select('status', 'Status', self::STATUSES, null, true),
            ResourceField::make('sort_order', 'Urutan Tampil', 'integer', ['required' => false, 'width' => 6]),

            // Tiga field di bawah hanya dipakai kartu organisasi di halaman
            // Join Us. Organisasi dengan urutan tampil paling kecil otomatis
            // jadi kartu lebar di baris pertama, jadi urutan itu menentukan
            // organisasi mana yang ditonjolkan.
            ResourceField::make('badge', 'Label Kecil di Kartu', 'text', [
                'required' => false,
                'width' => 6,
                'help' => 'Tampil di bawah nama, contoh: Organisasi Induk.',
            ]),
            ResourceField::icon('icon', 'Ikon Kartu', 'Ikon di kartu organisasi pada halaman Join Us.'),
            ResourceField::list('points', 'Poin Benefit di Kartu', 5, 'Satu poin per baris.'),

            ResourceField::textarea('description', 'Deskripsi', false, 5),
        ];
    }

    public const STATUSES = [
        Organization::STATUS_ACTIVE => 'Aktif',
        Organization::STATUS_INACTIVE => 'Nonaktif',
    ];

    protected function slugSource(): string
    {
        return 'name';
    }

    protected function afterWrite(Model $record, Request $request): void
    {
        if (blank($record->slug)) {
            $record->forceFill(['slug' => Str::slug($record->name)])->save();
        }
    }
}
