<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\News;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\SchoolContent;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return $this->index();
    }

    public function index(): View
    {
        $news = News::query()
            ->published()->latest()
            ->take(5)
            ->get();

        $achievements = Achievement::query()
            ->published()->latest()
            ->with('studyProgram:id,name,short_name')
            ->take(3)
            ->get();

        return view('pages.home', [
            'hero' => config('school.hero'),
            'greeting' => config('school.greeting'),
            'featuredNews' => $news->take(1),
            'sideNews' => $news->slice(1),
            'achievements' => $achievements,
            'partners' => SchoolContent::partners(),
            'socials' => SchoolContent::socials(),
        ]);
    }

    public function joinUs(): View
    {
        $content = SchoolContent::joinUs();

        return view('pages.join-us', [
            'joinUs' => config('school.join_us'),
            'content' => $content,
            'stats' => SchoolContent::joinUsStats($content),
            'benefits' => SchoolContent::joinUsBenefits(),
            'organizations' => SchoolContent::joinUsOrganizations(),
            'programs' => SchoolContent::programs(),
            'extracurriculars' => SchoolContent::extracurriculars(),
            'teachers' => Teacher::query()
                ->normada()->active()->ordered()
                ->with('subject:id,name')
                ->get(),
            'subjects' => Subject::query()
                ->ordered()
                ->whereHas('teachers', fn (Builder $query) => $query
                    ->where('category', Teacher::CATEGORY_NORMADA)
                    ->where('is_active', true))
                ->get(),
        ]);
    }

    public function schoolMap(): View
    {
        return view('pages.school-map');
    }

    public function sejarah(): View
    {
        return view('pages.profil.sejarah', [
            'history' => config('school.history'),
        ]);
    }

    public function visiMisi(): View
    {
        return view('pages.profil.visi-misi', [
            'vision' => config('school.vision'),
            'pillars' => config('school.pillars', []),
        ]);
    }

    public function strukturOrganisasi(): View
    {
        return view('pages.profil.struktur-organisasi');
    }

    public function saranaPrasarana(): View
    {
        return view('pages.profil.sarana-prasarana');
    }

    public function teachingFactory(): View
    {
        return view('pages.profil.teaching-factory');
    }

    public function kontak(): View
    {
        return view('pages.kontak', [
            'contact' => SchoolContent::contact(),
            'socials' => SchoolContent::socials(),
        ]);
    }
}
