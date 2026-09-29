<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $news = News::query()
            ->when($search !== '', fn ($query) => $query->where(function ($inner) use ($search) {
                $inner->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('involved', 'like', "%{$search}%");
            }))
            ->terbaru()
            ->paginate(9)
            ->withQueryString();

        return view('pages.informasi.berita', [
            'news' => $news,
            'search' => $search,
        ]);
    }

    public function show(News $news): View
    {
        return view('pages.informasi.berita-detail', [
            'news' => $news,
        ]);
    }
}
