<?php

namespace App\Http\Controllers\Admin;

use App\Models\Achievement;
use App\Support\Admin\ResourceField;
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
        return ['studyProgram:id,name,short_name'];
    }

    protected function searchable(): array
    {
        return ['student_name', 'competition_name', 'rank'];
    }

    protected function sortable(): array
    {
        return ['date', 'level'];
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::make('student_name', 'Nama Siswa', 'text', ['required' => true, 'width' => 6]),
            ResourceField::make('class_name', 'Kelas', 'text', ['required' => false, 'width' => 6]),
            ResourceField::select('study_program_id', 'Program keahlian', [], 'studyProgram', false),
            ResourceField::make('competition_name', 'Nama Lomba', 'text', ['required' => true, 'width' => 8]),
            ResourceField::make('competition_type', 'Jenis Lomba', 'text', ['required' => false, 'width' => 6]),
            ResourceField::make('rank', 'Peringkat', 'text', ['required' => false, 'width' => 6, 'help' => 'Contoh: 1, 2, 3, Harapan 1.']),
            ResourceField::select('level', 'Tingkat', self::LEVELS, true),
            ResourceField::make('date', 'Tanggal', 'date', ['width' => 6, 'required' => true]),
            ResourceField::select('status', 'Status', self::STATUSES, true),
            ResourceField::image('image', 'Foto Dokumentasi', ''),
            ResourceField::checkbox('is_featured', 'Tampilkan sebagai prestasi unggulan'),
            ResourceField::textarea('description', 'Keterangan', false, 4),
        ];
    }

    public const LEVELS = [
        'Kecamatan' => 'Kecamatan',
        'Kabupaten' => 'Kabupaten',
        'Provinsi' => 'Provinsi',
        'Nasional' => 'Nasional',
        'Internasional' => 'Internasional',
    ];

    public const STATUSES = ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip'];

    protected function slugSource(): string
    {
        return 'competition_name';
    }

    public function options(): array
    {
        return [
            'level' => self::LEVELS,
            'status' => self::STATUSES,
        ];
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
