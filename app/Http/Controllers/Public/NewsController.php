<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'category', 'year']);

        $news = News::query()
            ->published()
            ->filter($filters)
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('pages.informasi.berita', [
            'news' => $news,
            'filters' => $filters,
            'categories' => News::query()
                ->published()
                ->select('category')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
                ->filter()
                ->values(),
            'years' => News::query()
                ->published()
                ->whereNotNull('published_at')
                ->orderByDesc('published_at')
                ->pluck('published_at')
                ->map(fn ($date) => $date instanceof \DateTimeInterface ? (int) $date->format('Y') : null)
                ->filter()
                ->unique()
                ->values(),
        ]);
    }

    public function show(Request $request, News $news): View
    {
        abort_unless($news->isPublished(), 404);

        $news->increment('views');

        $related = News::query()
            ->published()
            ->whereKeyNot($news->id)
            ->when($news->category, fn (Builder $q) => $q->where('category', $news->category))
            ->latest()
            ->take(4)
            ->get();

        if ($related->isEmpty()) {
            $related = News::query()->published()->whereKeyNot($news->id)->latest()->take(4)->get();
        }

        return view('pages.informasi.berita-detail', [
            'news' => $news,
            'related' => $related,
        ]);
    }
}
