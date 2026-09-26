<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'year']);

        $downloads = Download::query()
            ->published()
            ->filter($filters)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pages.informasi.download', [
            'downloads' => $downloads,
            'filters' => $filters,
            'categories' => Download::query()->published()
                ->select('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
                ->filter()
                ->values(),
            'years' => Download::query()->published()
                ->whereNotNull('uploaded_at')
                ->orderByDesc('uploaded_at')
                ->pluck('uploaded_at')
                ->map(fn ($date) => $date instanceof \DateTimeInterface ? (int) $date->format('Y') : null)
                ->filter()
                ->unique()
                ->values(),
        ]);
    }

    public function download(Request $request, Download $download): BinaryFileResponse
    {
        abort_unless($download->status === 'published', 404);

        $disk = Storage::disk('public');

        if (! $download->file_path || ! $disk->exists($download->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        $download->increment('download_count');

        return response()->download(
            $disk->path($download->file_path),
            $download->original_name ?: basename($download->file_path),
        );
    }
}
