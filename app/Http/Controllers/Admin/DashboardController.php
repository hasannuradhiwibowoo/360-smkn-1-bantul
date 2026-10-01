<?php

namespace App\Http\Controllers\Admin;

use App\Models\Achievement;
use App\Models\DistinguishedAlumni;
use App\Models\Download;
use App\Models\Facility;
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
            'joinUsShortcuts' => $this->joinUsShortcuts(),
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
            ['label' => 'Lulusan Terbaik', 'icon' => 'award', 'value' => DistinguishedAlumni::query()->count(), 'route' => 'admin.distinguished-alumni.index', 'tone' => 'violet'],
            ['label' => 'Sarana Prasarana', 'icon' => 'cube', 'value' => Facility::query()->count(), 'route' => 'admin.facilities.index', 'tone' => 'sky'],
        ];
    }

    /**
     * Pintasan ke seluruh isi halaman Join Us.
     *
     * Sengaja bukan kartu angka seperti counts(): isi halaman Join Us adalah
     * 85 baris settings tanpa "jumlah" yang bermakna, jadi kartu berisi angka
     * tidak akan berarti apa-apa bagi staf. Yang dibutuhkan di sini adalah
     * jalan masuk, karena dashboard adalah halaman pertama yang dibuka.
     *
     * @return list<array{label: string, description: string, icon: string, route: string}>
     */
    private function joinUsShortcuts(): array
    {
        return [
            ['label' => 'Konten Halaman', 'description' => 'Hero, statistik, alur, tanya jawab, ajakan', 'icon' => 'pencil', 'route' => 'admin.join-us.index'],
            ['label' => 'Jurusan', 'description' => 'Kartu jurusan, materi, prospek karier', 'icon' => 'academic-cap', 'route' => 'admin.study-programs.index'],
            ['label' => 'Mata Pelajaran', 'description' => 'Chip filter guru normada', 'icon' => 'book', 'route' => 'admin.subjects.index'],
            ['label' => 'Guru', 'description' => 'Guru normada & guru kejuruan', 'icon' => 'users', 'route' => 'admin.teachers.index'],
            ['label' => 'Organisasi', 'description' => 'Kartu organisasi siswa', 'icon' => 'building', 'route' => 'admin.organizations.index'],
        ];
    }

    /**
     * @return Collection<int, News>
     */
    private function latestNews()
    {
        return News::query()
            ->terbaru()
            ->limit(5)
            ->get();
    }

    /**
     * @return Collection<int, Achievement>
     */
    private function latestAchievements()
    {
        return Achievement::query()
            ->terbaru()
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
