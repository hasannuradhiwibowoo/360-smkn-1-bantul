<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\BusinessUnit;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\Teacher;
use App\Models\TeachingFactory;
use App\Support\SchoolContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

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

        // Kartu guru normada diambil dari tabel teachers supaya bisa diubah
        // lewat admin.teachers. Urutannya sort_order lalu nama, sama dengan
        // urutan kartu pada desain aslinya.
        $teachers = Teacher::query()
            ->normada()
            ->active()
            ->ordered()
            ->with('subject:id,name')
            ->get();

        return view('pages.join-us', [
            'joinUs' => config('school.join_us'),
            'content' => $content,
            'stats' => SchoolContent::joinUsStats($content),
            'alur' => SchoolContent::joinUsAlur(),
            'benefits' => SchoolContent::joinUsBenefits(),
            'faq' => SchoolContent::joinUsFaq(),
            // Kartu organisasi kini dibaca dari tabel organizations supaya
            // bisa diubah lewat admin.organizations. Sebelumnya dibaca dari
            // config, dan itu yang membuat menu admin Organisasi tidak
            // berpengaruh apa pun ke halaman ini.
            'organisasi' => SchoolContent::joinUsOrganizations(),
            // Kartu jurusan beserta guru pengajarnya. Relasi teachers dibatasi
            // ke guru aktif dan diurutkan, supaya urutan kartu di dalam dek
            // tidak bergantung pada urutan id di database.
            'programs' => StudyProgram::query()
                ->active()
                ->ordered()
                ->with(['teachers' => fn ($query) => $query->active()->ordered()])
                ->get(),
            'teachers' => $teachers,
            // Chip filter mata pelajaran, dibaca dari tabel subjects. Dihitung
            // dari koleksi guru di atas supaya chip dan kartu tidak mungkin
            // berbeda sumber.
            'subjectChips' => SchoolContent::joinUsSubjects($teachers),
        ]);
    }

    public function schoolMap(): View
    {
        return view('pages.school-map');
    }

    public function blud(): View
    {
        // Kartu unit BLUD dibaca dari tabel business_units supaya bisa diubah
        // lewat admin.business-units. Sebelumnya dikunci di sini sebagai
        // array PHP, sehingga satu-satunya cara mengubahnya adalah menyentuh
        // kode dan deploy ulang.
        return view('pages.blud', [
            'businessUnits' => BusinessUnit::query()->ordered()->get(),
        ]);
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

    public function saranaPrasarana(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));
        $programId = $request->query('program');

        // Cast ke ?int supaya query parameter "abc" tidak jadi error SQL di
        // klausa whereHas.
        $programId = is_numeric($programId) ? (int) $programId : null;

        $facilities = Facility::query()
            ->available()
            ->with('studyPrograms')
            ->filtered($search, $category, $programId)
            ->ordered()
            ->paginate(9)
            ->withQueryString();

        return view('pages.profil.sarana-prasarana', [
            'facilities' => $facilities,
            'categories' => Facility::categoryList(),
            'programs' => StudyProgram::query()->active()->ordered()->get(['id', 'name', 'short_name']),
            'filters' => [
                'search' => $search,
                'category' => $category,
                'program' => $programId,
            ],
        ]);
    }

    public function teachingFactory(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $programId = $request->query('program');

        // Cast ke ?int supaya query parameter "abc" tidak jadi error SQL.
        $programId = is_numeric($programId) ? (int) $programId : null;

        $partners = TeachingFactory::query()
            ->active()
            ->with('studyPrograms')
            ->ordered()
            ->when($search !== '', fn ($query) => $query->where(
                fn ($inner) => $inner
                    ->where('partner_name', 'like', "%{$search}%")
                    ->orWhere('cooperation_type', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%"),
            ))
            ->when($programId, fn ($query) => $query->whereHas(
                'studyPrograms',
                fn ($inner) => $inner->where('study_programs.id', $programId),
            ))
            ->get();

        return view('pages.profil.teaching-factory', [
            'partners' => $partners,
            'programs' => StudyProgram::query()->active()->ordered()->get(['id', 'name', 'short_name']),
            'filters' => [
                'search' => $search,
                'program' => $programId,
            ],
        ]);
    }

    public function kontak(): View
    {
        return view('pages.kontak', [
            'contact' => SchoolContent::contact(),
            'socials' => SchoolContent::socials(),
        ]);
    }
}
