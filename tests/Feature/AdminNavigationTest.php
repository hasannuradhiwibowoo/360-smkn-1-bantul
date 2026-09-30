<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\JoinUsSetting;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Kemudahan navigasi di panel admin.
 *
 * Dua hal yang diuji di sini punya sifat yang sama: rusaknya tidak terlihat
 * dari tes lain mana pun. Bilah lompatan yang tautannya menunjuk id yang tidak
 * ada tetap ter-render rapi dan tetap lolos seluruh tes render — yang gagal
 * hanya staf yang mengkliknya. Begitu pula pintasan dashboard: tautan yang
 * salah tujuan baru ketahuan saat dipakai.
 */
class AdminNavigationTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    private function formKonten(): string
    {
        return $this->actingAs($this->admin())
            ->get(route('admin.join-us.edit', 'konten'))
            ->assertOk()
            ->getContent();
    }

    /* ------------------------------------------------------------------ */
    /* Sidebar                                                             */
    /* ------------------------------------------------------------------ */

    /**
     * Sidebar tidak boleh disembunyikan oleh ekspresi x-show yang selalu salah.
     *
     * Ini pernah terjadi: `x-show="sidebar || undefined"` — `undefined` itu
     * falsy, jadi Alpine menulis display:none pada sidebar di SEMUA lebar
     * layar. Di desktop menu admin jadi tidak bisa dijangkau sama sekali,
     * karena tombol pembukanya `lg:hidden` sementara layout tetap
     * menyisakan ruangnya (`lg:pl-72`) — jadi halaman tampak baik-baik saja,
     * hanya menunya yang hilang. Tidak ada tes render yang bisa menangkapnya;
     * yang menangkap hanya pemeriksaan ekspresinya, seperti di bawah.
     */
    public function test_sidebar_tidak_memakai_ekspresi_tampil_yang_selalu_salah(): void
    {
        $html = $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->getContent();

        $this->assertStringNotContainsString(
            'sidebar || undefined',
            $html,
            'Ekspresi ini selalu falsy, sehingga sidebar hilang di desktop.',
        );

        // Sidebar harus terbuka bila state drawer aktif ATAU layar selebar
        // desktop. `wide` disediakan layout lewat x-data.
        $this->assertStringContainsString('x-show="sidebar || wide"', $html);
        $this->assertStringContainsString('wide:', $html);
    }

    /**
     * Overlay drawer harus tunduk pada lebar layar, bukan hanya state.
     *
     * x-show menulis display:block sebagai inline style, dan inline style
     * mengalahkan kelas `lg:hidden`. Tanpa penjaga `!wide`, membuka menu di
     * layar sempit lalu melebarkan jendela ke desktop meninggalkan lapisan
     * gelap yang menutupi seluruh halaman admin.
     */
    public function test_overlay_drawer_hanya_untuk_layar_sempit(): void
    {
        $html = $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('x-show="sidebar && !wide"', $html);
    }

    /* ------------------------------------------------------------------ */
    /* Bilah lompatan di formulir Konten Join Us                           */
    /* ------------------------------------------------------------------ */

    /**
     * Tiap tautan di bilah lompatan harus menunjuk bagian yang benar-benar ada.
     *
     * Diuji sebagai kesamaan dua himpunan, bukan sekadar "id-nya ada": tautan
     * yang menunjuk bagian yang tidak pernah dirender adalah tautan mati, dan
     * bagian yang tidak punya tautan berarti staf harus menggulir mencarinya —
     * persis dua hal yang bilah ini dibuat untuk mencegah.
     */
    public function test_bilah_lompatan_menautkan_setiap_bagian_formulir(): void
    {
        $html = $this->formKonten();

        preg_match_all('/href="#(grup-[a-z]+)"/', $html, $tautan);
        preg_match_all('/id="(grup-[a-z]+)"/', $html, $bagian);

        $this->assertSame(
            array_keys(JoinUsSetting::groups()),
            array_map(fn (string $id): string => substr($id, strlen('grup-')), $tautan[1]),
            'Tautan bilah lompatan tidak seurut dan sebanyak bagian formulir.',
        );

        $this->assertEqualsCanonicalizing(
            $tautan[1],
            $bagian[1],
            'Ada tautan lompatan tanpa bagiannya, atau bagian tanpa tautannya.',
        );
    }

    /**
     * Tiap bagian harus punya scroll-margin, kalau tidak judulnya tertutup.
     *
     * Bilah lompatan ini sticky dan topbar di atasnya juga sticky. Tanpa
     * scroll-mt, browser menggulir bagian yang dituju tepat ke tepi atas
     * viewport — dan judul bagian itu mendarat di balik kedua bilah tersebut.
     * Halaman tetap "bekerja", jadi tidak ada tes lain yang menangkapnya.
     */
    public function test_bagian_formulir_punya_scroll_margin(): void
    {
        $html = $this->formKonten();

        $this->assertSame(
            count(JoinUsSetting::groups()),
            substr_count($html, 'scroll-mt-32'),
            'Tiap bagian formulir harus punya scroll-mt-32.',
        );
    }

    /**
     * Bilah lompatan menempel tepat di bawah topbar, bukan menutupinya.
     */
    public function test_bilah_lompatan_menempel_di_bawah_topbar(): void
    {
        $html = $this->formKonten();

        $this->assertMatchesRegularExpression(
            '/<nav class="sticky top-16[^"]*"[^>]*aria-label="Lompat ke bagian"/',
            $html,
        );
    }

    /* ------------------------------------------------------------------ */
    /* Pintasan Join Us di dashboard                                       */
    /* ------------------------------------------------------------------ */

    /**
     * Kelima pintasan dashboard harus mendarat di halaman yang benar.
     *
     * Alamatnya dibaca dari HTML dashboard, bukan dari controller, supaya
     * tesnya ikut gagal bila tautannya salah tulis di view.
     */
    public function test_pintasan_dashboard_mendarat_di_halaman_yang_tepat(): void
    {
        $html = $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->getContent();

        $alamat = $this->alamatPintasan($html);

        $this->assertCount(5, $alamat, 'Dashboard harus punya lima pintasan Join Us.');

        foreach ($alamat as $href) {
            $response = $this->get($href);

            // Sebagian pintasan mendarat lewat pengalihan — index konten
            // mengalihkan ke formulir edit-nya.
            if ($response->isRedirect()) {
                $response = $this->get($response->headers->get('Location'));
            }

            $response->assertOk();
        }
    }

    /**
     * Alamat tiap kartu pintasan di blok "Kelola Halaman Join Us".
     *
     * Dicari lewat DOM, bukan regex pada seluruh halaman: dashboard penuh
     * tautan lain (berita, prestasi, berkas), dan mencocokkan seluruh href
     * akan ikut mengambilnya.
     *
     * @return list<string>
     */
    private function alamatPintasan(string $html): array
    {
        $dom = new DOMDocument();
        // Pesan parser dimatikan: markup Blade memuat entitas dan atribut
        // yang bukan urusan tes ini.
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);

        $xpath = new DOMXPath($dom);

        $judul = $xpath->query('//h2[contains(., "Kelola Halaman Join Us")]')->item(0);

        $this->assertNotNull($judul, 'Blok pintasan Join Us tidak ada di dashboard.');

        $tautan = $xpath->query('.//a[@href]', $judul->parentNode);

        return array_map(
            fn ($node): string => $node->getAttribute('href'),
            iterator_to_array($tautan),
        );
    }
}
