<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AlumniAchievement;
use App\Models\DistinguishedAlumni;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DistinguishedAlumniController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('kategori')->toString();

        $alumni = DistinguishedAlumni::query()
            ->published()
            ->ordered()
            ->with('achievements')
            ->withCategory($category)
            ->get();

        /* Kategori filter = kategori pencapaian + tingkat (Nasional/Internasional). */
        $levels = AlumniAchievement::query()
            ->whereNotNull('level')
            ->distinct()
            ->orderBy('level')
            ->pluck('level')
            ->filter()
            ->values();

        $categories = collect(AlumniAchievement::CATEGORIES)
            ->merge($levels)
            ->unique()
            ->values();

        return view('pages.informasi.lulusan-terbaik', [
            'alumni' => $alumni,
            'categories' => $categories,
            'activeCategory' => $category,
        ]);
    }

    public function show(DistinguishedAlumni $alumni): View
    {
        abort_unless($alumni->status === 'published', 404);

        $alumni->load(['achievements' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')]);

        return view('pages.informasi.lulusan-terbaik-detail', [
            'alumni' => $alumni,
        ]);
    }
}
