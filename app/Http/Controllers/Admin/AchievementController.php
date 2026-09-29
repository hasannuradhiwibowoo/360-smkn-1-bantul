<?php

namespace App\Http\Controllers\Admin;

use App\Models\Achievement;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AchievementController extends ResourceController
{
    public function model(): string
    {
        return Achievement::class;
    }

    public function singular(): string
    {
        return 'Prestasi';
    }

    public function plural(): string
    {
        return 'Prestasi';
    }

    public function routePrefix(): string
    {
        return 'achievements';
    }

    public function indexRoute(): string
    {
        return 'admin.achievements';
    }

    protected function indexRelations(): array
    {
        return [];
    }

    protected function searchable(): array
    {
        return ['student_name', 'competition_name', 'level', 'location'];
    }

    protected function sortable(): array
    {
        return ['date', 'created_at', 'level'];
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::image('image', 'Gambar Prestasi', 'Rasio 16:9, maksimal 2MB.'),
            ResourceField::make('level', 'Tingkat Lomba', 'text', [
                'required' => true,
                'width' => 12,
                'help' => 'Contoh: Kecamatan, Kabupaten, Provinsi, Nasional, Internasional.',
            ]),
            ResourceField::make('competition_name', 'Judul Lomba', 'text', ['required' => true, 'width' => 12]),
            ResourceField::make('student_name', 'Nama Peserta / Kelompok', 'text', ['required' => true, 'width' => 12]),
            ResourceField::textarea('description', 'Penjelasan Lomba', false, 3),
            ResourceField::make('location', 'Lokasi', 'text', ['required' => false, 'width' => 12, 'inTable' => false, 'help' => 'Tempat perlombaan, contoh: Yogyakarta.']),
            ResourceField::make('date', 'Tanggal', 'date', ['required' => true, 'width' => 12, 'help' => 'Cukup tanggal, bulan, dan tahun.']),
        ];
    }

    public function describe(Model $record): string
    {
        return (string) ($record->competition_name ?: 'ID '.$record->getKey());
    }

    public function rowActions(Model $record): array
    {
        return [[
            'url' => route('informasi.prestasi.show', $record),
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
