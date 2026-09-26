<?php

namespace App\Http\Controllers\Admin;

use App\Models\News;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NewsController extends ResourceController
{
    public function model(): string
    {
        return News::class;
    }

    public function singular(): string
    {
        return 'Berita';
    }

    public function plural(): string
    {
        return 'Berita';
    }

    public function routePrefix(): string
    {
        return 'news';
    }

    public function indexRoute(): string
    {
        return 'admin.news';
    }

    protected function indexRelations(): array
    {
        return [];
    }

    protected function searchable(): array
    {
        return ['title', 'description', 'author'];
    }

    protected function sortable(): array
    {
        return ['published_at', 'title', 'created_at'];
    }

    protected function applyFilters(Builder $query, Request $request): void
    {
        $query->when($request->query('status'), fn (Builder $q, $value) => $q->where('status', $value))
            ->when($request->query('category'), fn (Builder $q, $value) => $q->where('category', $value));
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::make('title', 'Judul Berita', 'text', ['required' => true, 'width' => 8]),
            ResourceField::make('slug', 'Slug URL', 'slug', ['required' => false, 'width' => 4, 'help' => 'Kosongkan untuk otomatis.']),
            ResourceField::make('category', 'Kategori', 'text', ['required' => false, 'width' => 6, 'help' => 'Contoh: Prestasi, Kegiatan, Pengumuman.']),
            ResourceField::make('author', 'Penulis', 'text', ['required' => false, 'width' => 6, 'help' => 'Kosongkan untuk memakai nama akun.']),
            ResourceField::make('published_at', 'Tanggal Terbit', 'datetime', ['width' => 6]),
            ResourceField::select('status', 'Status', self::STATUSES, true),
            ResourceField::image('image', 'Gambar Utama', 'Rasio 16:9, maksimal 2MB.'),
            ResourceField::textarea('description', 'Ringkasan', false, 3),
            ResourceField::textarea('content', 'Isi Berita', true, 4),
            ResourceField::textarea('meta_description', 'Meta Description (SEO)', false, 2),
            ResourceField::make('meta_title', 'Meta Title (SEO)', 'text', ['required' => false, 'width' => 6, 'inTable' => false]),
            ResourceField::make('views', 'Jumlah Dilihat', 'integer', ['required' => false, 'width' => 6, 'inTable' => false]),
        ];
    }

    public const STATUSES = ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip'];

    protected function slugSource(): string
    {
        return 'title';
    }

    public function options(): array
    {
        return ['status' => self::STATUSES];
    }

    protected function afterWrite(Model $record, Request $request): void
    {
        if (blank($record->author)) {
            $record->forceFill(['author' => $request->user()?->name])->save();
        }
    }

    public function rowActions(Model $record): array
    {
        if ($record->status !== 'published' || blank($record->slug)) {
            return [];
        }

        return [[
            'url' => route('informasi.show', $record->slug),
            'icon' => 'eye',
            'title' => 'Lihat di website',
            'class' => 'bg-slate-100 text-slate-600 hover:bg-slate-200',
            'target' => 'blank',
        ]];
    }

    public function destroy(Request $request, string $id): RedirectResponse
    {
        $record = $this->findModel($id);

        if ($record->image && Storage::disk('public')->exists($record->image)) {
            Storage::disk('public')->delete($record->image);
        }

        $record->delete();

        return back()->with('success', $this->singular().' berhasil dihapus.');
    }
}
