<?php

namespace App\Http\Controllers\Admin;

use App\Models\News;
use App\Support\Admin\ResourceField;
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
        return ['title', 'description', 'location', 'involved', 'content'];
    }

    protected function sortable(): array
    {
        return ['created_at', 'event_date', 'title'];
    }

    /**
     * Form 5W1H: apa, mengapa, di mana, kapan, siapa, bagaimana + gambar.
     *
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::image('image', 'Gambar Berita', 'Rasio 16:9, maksimal 2MB.'),
            ResourceField::make('title', 'Judul Berita', 'text', ['required' => true, 'width' => 12]),
            ResourceField::textarea('description', 'Mengapa / Ringkasan', false, 3),
            ResourceField::make('location', 'Lokasi', 'text', ['required' => false, 'width' => 12, 'inTable' => false, 'help' => 'Tempat kejadian, contoh: Yogyakarta.']),
            ResourceField::make('event_date', 'Tanggal', 'date', ['required' => true, 'width' => 12, 'help' => 'Cukup tanggal, bulan, dan tahun.']),
            ResourceField::make('involved', 'Siapa yang Terlibat', 'text', ['required' => false, 'width' => 12, 'inTable' => false, 'help' => 'Nama siswa, guru, kelas, atau pihak yang berkaitan.']),
            ResourceField::textarea('content', 'Isi Berita', true, 6),
        ];
    }

    public function describe(Model $record): string
    {
        return (string) ($record->title ?: 'ID '.$record->getKey());
    }

    public function rowActions(Model $record): array
    {
        if (blank($record->slug)) {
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
