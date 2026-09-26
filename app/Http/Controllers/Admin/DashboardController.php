<?php

namespace App\Http\Controllers\Admin;

use App\Models\Achievement;
use App\Models\Download;
use App\Models\News;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => $this->counts(),
            'latestNews' => $this->latestNews(),
            'latestAchievements' => $this->latestAchievements(),
            'latestDownloads' => $this->latestDownloads(),
            'recentUsers' => $this->recentUsers(),
        ]);
    }

    /**
     * @return list<array{label: string, icon: string, value: int, route: string, tone: string}>
     */
    private function counts(): array
    {
        return [
            ['label' => 'Berita', 'icon' => 'document-text', 'value' => News::query()->count(), 'route' => 'admin.news.index', 'tone' => 'brand'],
            ['label' => 'Prestasi', 'icon' => 'trophy', 'value' => Achievement::query()->count(), 'route' => 'admin.achievements.index', 'tone' => 'amber'],
            ['label' => 'Berkas Download', 'icon' => 'download', 'value' => Download::query()->count(), 'route' => 'admin.downloads.index', 'tone' => 'emerald'],
            ['label' => 'Draf Berita', 'icon' => 'pencil', 'value' => News::query()->where('status', 'draft')->count(), 'route' => 'admin.news.index', 'tone' => 'violet'],
        ];
    }

    /**
     * @return Collection<int, News>
     */
    private function latestNews()
    {
        return News::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();
    }

    /**
     * @return Collection<int, Achievement>
     */
    private function latestAchievements()
    {
        return Achievement::query()
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(5)
            ->get(['id', 'student_name', 'competition_name', 'level', 'date']);
    }

    /**
     * @return Collection<int, Download>
     */
    private function latestDownloads()
    {
        return Download::query()
            ->orderByDesc('uploaded_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get(['id', 'title', 'category', 'uploaded_at']);
    }

    /**
     * @return Collection<int, User>
     */
    private function recentUsers()
    {
        return User::query()
            ->orderByDesc('last_login_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get(['id', 'name', 'email', 'role', 'last_login_at']);
    }
}
