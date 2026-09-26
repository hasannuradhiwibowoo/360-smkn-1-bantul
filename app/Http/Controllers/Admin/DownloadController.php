<?php

namespace App\Http\Controllers\Admin;

use App\Models\Download;
use App\Support\Admin\ResourceField;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class DownloadController extends ResourceController
{
    public function model(): string
    {
        return Download::class;
    }

    public function singular(): string
    {
        return 'Dokumen Unduhan';
    }

    public function plural(): string
    {
        return 'Unduhan';
    }

    public function routePrefix(): string
    {
        return 'downloads';
    }

    public function indexRoute(): string
    {
        return 'admin.downloads';
    }

    protected function searchable(): array
    {
        return ['title', 'description'];
    }

    protected function sortable(): array
    {
        return ['uploaded_at', 'title'];
    }

    /**
     * @return list<ResourceField>
     */
    public function fields(): array
    {
        return [
            ResourceField::make('title', 'Judul Dokumen', 'text', ['required' => true, 'width' => 8]),
            ResourceField::select('category', 'Kategori', self::CATEGORIES, true),
            ResourceField::make('uploaded_at', 'Tanggal Upload', 'date', ['width' => 6]),
            ResourceField::select('status', 'Status', self::STATUSES, true),
            ResourceField::file('file_path', 'Berkas', 'pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar', 'Maksimal 10MB.'),
        ];
    }

    public const CATEGORIES = [
        'Berkas SPMB' => 'Berkas SPMB',
        'Formulir' => 'Formulir',
        'Pengumuman' => 'Pengumuman',
        'Panduan' => 'Panduan',
        'Dokumen Sekolah' => 'Dokumen Sekolah',
        'Berkas Informasi' => 'Berkas Informasi',
        'Lainnya' => 'Lainnya',
    ];

    public const STATUSES = ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip'];

    protected function slugSource(): string
    {
        return 'title';
    }

    public function options(): array
    {
        return [
            'category' => self::CATEGORIES,
            'status' => self::STATUSES,
        ];
    }

    protected function afterWrite(Model $record, Request $request): void
    {
        $file = $request->file('file_path');

        if ($file) {
            $record->forceFill([
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ])->save();
        }
    }
}
