<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\News;
use App\Models\Teacher;
use App\Support\SchoolContent;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return $this->index();
    }

    public function index(): View
    {
        $news = News::query()
            ->terbaru()
            ->take(5)
            ->get();

        return view('pages.home', [
            'hero' => config('school.hero'),
            'greeting' => config('school.greeting'),
            'featuredNews' => $news->first(),
            'sideNews' => $news->slice(1),
            'achievements' => Achievement::query()
                ->terbaru()
                ->take(3)
                ->get(),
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
            'alur' => SchoolContent::joinUsAlur(),
            'benefits' => SchoolContent::joinUsBenefits(),
            'faq' => SchoolContent::joinUsFaq(),
            'organisasi' => SchoolContent::joinUsOrganizations(),
            // Kartu guru normada diambil dari tabel teachers supaya bisa
            // diubah lewat admin.teachers. Urutannya sort_order lalu nama,
            // sama dengan urutan kartu pada desain aslinya.
            'teachers' => Teacher::query()
                ->normada()
                ->active()
                ->ordered()
                ->with('subject:id,name')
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
