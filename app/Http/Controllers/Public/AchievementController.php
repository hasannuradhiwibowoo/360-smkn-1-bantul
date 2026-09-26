<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'year', 'study_program', 'level', 'type']);

        $achievements = Achievement::query()
            ->published()
            ->filter($filters)
            ->with('studyProgram:id,name,short_name')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('pages.informasi.prestasi', [
            'achievements' => $achievements,
            'filters' => $filters,
            'programs' => StudyProgram::query()->active()->ordered()->get(['id', 'name', 'short_name']),
            'levels' => Achievement::LEVELS,
            'years' => Achievement::query()->published()
                ->whereNotNull('date')
                ->orderByDesc('date')
                ->pluck('date')
                ->map(fn ($date) => $date instanceof \DateTimeInterface ? (int) $date->format('Y') : null)
                ->filter()
                ->unique()
                ->values(),
            'types' => Achievement::query()->published()
                ->select('competition_type')
                ->distinct()
                ->orderBy('competition_type')
                ->pluck('competition_type')
                ->filter()
                ->values(),
        ]);
    }
}
