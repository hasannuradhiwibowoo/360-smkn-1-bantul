<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\Teacher;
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
        return view('pages.blud', [
            'businessUnits' => [
                [
                    'name' => 'Skansaba IT Solution',
                    'program' => 'Teknik Komputer & Jaringan (TKJ)',
                    'description' => 'Layanan teknisi dan servis komputer yang menerima pesanan perbaikan laptop/PC, instalasi jaringan Wi-Fi, perawatan perangkat keras, hingga konfigurasi server.',
                    'image' => 'foto-blud/skansaba_it_sol.jpeg',
                    'image_alt' => 'Ruang teaching factory Teknik Komputer dan Jaringan',
                ],
                [
                    'name' => 'Skansaba.DEV',
                    'program' => 'Rekayasa Perangkat Lunak (RPL)',
                    'description' => 'Layanan pembuatan software dan website, termasuk aplikasi web, aplikasi Android/mobile, serta sistem data untuk klien luar.',
                    'image' => 'foto-blud/Skansaba.dev.jpeg',
                    'image_alt' => 'Ruang kerja Skansaba.DEV dengan komputer dan perangkat jaringan',
                ],
                [
                    'name' => 'K-Tuba Digital Printing',
                    'program' => 'Desain Komunikasi Visual (DKV)',
                    'description' => 'Usaha percetakan digital yang menerima pesanan desain grafis, banner/spanduk, brosur, stiker, hingga sablon.',
                    'image' => 'foto-blud/foto-ktuba.jpeg',
                    'image_alt' => 'Layanan K-Tuba Digital Printing',
                ],
                [
                    'name' => 'Skansaba Store',
                    'program' => 'Bisnis Ritel & Digital Marketing',
                    'description' => 'Toko ritel dan e-commerce sekolah yang menjual kebutuhan sekolah, Alat Tulis Kantor (ATK), serta produk wirausaha karya siswa.',
                    'image' => 'panoramas/optimized/kopsis.jpg',
                    'image_alt' => 'Koperasi sekolah SMK Negeri 1 Bantul',
                ],
                [
                    'name' => 'SPOIN',
                    'program' => 'Manajemen Perkantoran dan Layanan Bisnis (MPLB)',
                    'description' => 'Unit layanan praktik perkantoran yang membantu kebutuhan administrasi, penataan dokumen, pengarsipan, dan layanan perkantoran lainnya.',
                    'image' => 'panoramas/optimized/ruangarsip.jpg',
                    'image_alt' => 'Ruang arsip SMK Negeri 1 Bantul',
                ],
                [
                    'name' => 'LKM Mitra Siswa Abadi / Bank Mini',
                    'program' => 'Akuntansi & Perbankan Syariah',
                    'description' => 'Bank mini atau lembaga keuangan mikro sekolah sebagai tempat praktik transaksi keuangan, tabungan siswa, dan pengelolaan uang berbasis syariah.',
                    'image' => 'panoramas/optimized/ruangbankmini.jpg',
                    'image_alt' => 'Ruang Bank Mini SMK Negeri 1 Bantul',
                ],
                [
                    'name' => 'Bank BPD',
                    'program' => 'Akuntansi (AKL)',
                    'description' => 'Layanan perbankan untuk berbagai kebutuhan transaksi, pembayaran, simpan pinjam, dan layanan bank lainnya.',
                    'image' => 'panoramas/optimized/bankbantul.jpg',
                    'image_alt' => 'Layanan Bank BPD',
                ],
                [
                    'name' => 'Cafetaria / Kantin Sekolah',
                    'program' => null,
                    'description' => 'Unit bisnis yang mengelola penyediaan makanan dan minuman, serta tata kelola kantin sehat di lingkungan sekolah.',
                    'image' => 'foto-blud/foto-cafet.jpeg',
                    'image_alt' => 'Area kafetaria SMK Negeri 1 Bantul',
                ],
                [
                    'name' => 'Remen Coffee',
                    'program' => 'siswa-siswi SMK Negeri 1 Bantul',
                    'description' => 'Kedai kopi milik sekolah yang terbuka untuk umum, sebagai tempat menikmati minuman kopi dan berkumpul.',
                    'image' => 'panoramas/optimized/ruangdak-kafetaria-tanggaruang16.jpg',
                    'image_alt' => 'Area Remen Coffee di SMK Negeri 1 Bantul',
                ],
            ],
        ]);
    }

    public function pklTerpercaya(): View
    {
        return view('pages.lainnya.pkl-terpercaya');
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
