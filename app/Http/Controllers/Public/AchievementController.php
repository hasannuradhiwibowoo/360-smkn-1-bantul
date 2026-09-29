<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'level']);

        $achievements = Achievement::query()
            ->filter($filters)
            ->terbaru()
            ->paginate(12)
            ->withQueryString();

        return view('pages.informasi.prestasi', [
            'achievements' => $achievements,
            'filters' => $filters,
            'levels' => Achievement::query()
                ->select('level')
                ->whereNotNull('level')
                ->distinct()
                ->orderBy('level')
                ->pluck('level')
                ->filter()
                ->values(),
        ]);
    }

    public function show(Achievement $achievement): View
    {
        return view('pages.informasi.prestasi-detail', [
            'achievement' => $achievement,
        ]);
    }
}
