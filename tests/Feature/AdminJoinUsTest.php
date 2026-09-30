<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Setting;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Support\JoinUsSetting;
use App\Support\SchoolContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminJoinUsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    public function test_form_konten_menampilkan_seluruh_field(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.join-us.edit', 'konten'));

        $response->assertOk()
            ->assertSee('Bagian Atas (Hero)')
            ->assertSee('Bagian Guru')
            ->assertSee('Ajakan di Bagian Bawah');

        foreach (['hero_title', 'hero_subtitle', 'cta_title', 'teachers_empty_message'] as $field) {
            $response->assertSee('name="'.$field.'"', false);
        }
    }

    /**
     * Formulir harus memuat SETIAP key yang ditulis controller.
     *
     * Field yang tidak dikirim formulir dilewati update(), jadi field yang
     * tidak dirender tidak akan terhapus — tapi nilainya juga tidak akan
     * pernah bisa diubah staf. Karena itu kelengkapan render tetap diuji:
     * satu field yang hilang dari formulir berarti satu isi halaman publik
     * yang tidak bisa disunting lagi dari admin.
     */
    public function test_form_konten_merender_seluruh_key_yang_disimpan_controller(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.join-us.edit', 'konten'));

        $response->assertOk();

        foreach (JoinUsSetting::keys() as $key) {
            $response->assertSee('name="'.$key.'"', false);
        }
    }

    public function test_field_berulang_tampil_dan_tersimpan(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.join-us.edit', 'konten'));

        foreach (['alur_0_title', 'alur_4_desc', 'benefit_0_icon', 'faq_3_answer'] as $key) {
            $response->assertSee('name="'.$key.'"', false);
        }

        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), [
                'alur_0_title' => 'Langkah Pertama Versi Admin',
                'faq_0_question' => 'Pertanyaan Baru?',
                'faq_0_answer' => 'Jawaban baru dari administrator.',
                'benefit_0_title' => 'Keunggulan Baru',
            ])
            ->assertRedirect(route('admin.join-us.edit', 'konten'));

        $this->get(route('join-us'))
            ->assertOk()
            ->assertSee('Langkah Pertama Versi Admin')
            ->assertSee('Pertanyaan Baru?')
            ->assertSee('Keunggulan Baru');
    }

    public function test_deskripsi_field_berulang_disimpan_sebagai_textarea(): void
    {
        // Kedua key dikirim dengan isi yang berbeda dari bawaan, supaya
        // keduanya benar-benar ditulis dan kolom `type`-nya bisa diperiksa.
        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), [
                'alur_0_title' => 'Langkah Pertama',
                'alur_0_desc' => 'Keterangan langkah.',
            ]);

        $this->assertSame(
            'textarea',
            Setting::query()->where('key', 'join_us.alur_0_desc')->value('type'),
        );

        $this->assertSame(
            'text',
            Setting::query()->where('key', 'join_us.alur_0_title')->value('type'),
        );
    }

    public function test_admin_dapat_mengubah_teks_dan_langsung_tampil_di_halaman_publik(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), [
                'hero_title' => 'Judul Baru Dari Admin',
                'hero_subtitle' => 'Paragraf baru yang diisi administrator.',
                'cta_title' => 'Ayo Daftar Sekarang',
            ])
            ->assertRedirect(route('admin.join-us.edit', 'konten'))
            ->assertSessionHas('success');

        $this->assertSame('Judul Baru Dari Admin', Setting::get('join_us.hero_title'));
        $this->assertSame('Judul Baru Dari Admin', SchoolContent::joinUs()['hero_title']);

        $this->get(route('join-us'))->assertOk()->assertSee('Judul Baru Dari Admin');
    }

    public function test_field_url_menolak_tautan_tidak_valid(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), [
                'hero_cta_primary_url' => 'bukan-url',
            ])
            ->assertSessionHasErrors('hero_cta_primary_url');
    }

    /**
     * Anchor dalam halaman dan path relatif harus diterima.
     *
     * Tombol hero memakai "#join-jurusan". Aturan `url` bawaan Laravel menolak
     * nilai itu, dan karena formulir admin memuat input type="url", browser
     * memblokir submit SELURUH formulir tanpa pesan — akibatnya tidak satu pun
     * field tersimpan.
     *
     * Nilai yang diuji sengaja BUKAN nilai bawaan config. update() tidak
     * menulis field yang isinya sama dengan bawaan, jadi memakai "#join-jurusan"
     * (persis nilai bawaan) akan lulus validasi tanpa pernah menyentuh
     * database — dan tes berhenti membuktikan bahwa tautan semacam ini
     * benar-benar bisa disimpan.
     */
    public function test_field_tautan_menerima_anchor_dan_path_relatif(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), [
                'hero_cta_primary_url' => 'https://spmb.jogjaprov.go.id',
                'hero_cta_secondary_url' => '#join-alur',
                'cta_primary_url' => '/kontak',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.join-us.edit', 'konten'));

        $this->assertSame('#join-alur', Setting::get('join_us.hero_cta_secondary_url'));
        $this->assertSame('/kontak', Setting::get('join_us.cta_primary_url'));

        // Yang dibaca halaman publik harus ikut berubah, bukan hanya barisnya.
        $values = SchoolContent::joinUs();

        $this->assertSame('#join-alur', $values['hero_cta_secondary_url']);
        $this->assertSame('/kontak', $values['cta_primary_url']);
    }

    /**
     * Formulir tidak boleh memakai input type="url".
     *
     * type="url" menolak anchor dan path relatif di sisi browser, dan
     * kegagalannya senyap: tombol simpan seolah tidak bereaksi.
     */
    public function test_form_tidak_memakai_input_type_url(): void
    {
        $response = $this->actingAs($this->admin())->get(route('admin.join-us.edit', 'konten'));

        $response->assertOk()->assertDontSee('type="url"', false);
    }

    public function test_admin_dapat_menambah_dan_mengubah_organisasi(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.organizations.store'), [
                'name' => 'Klub Robotik',
                'abbreviation' => 'ROBOT',
                'description' => 'Klub robotika sekolah.',
                'status' => Organization::STATUS_ACTIVE,
                'sort_order' => 9,
            ])
            ->assertRedirect(route('admin.organizations.index'));

        $organization = Organization::where('abbreviation', 'ROBOT')->first();

        $this->assertNotNull($organization);
        $this->assertSame('klub-robotik', $organization->slug);
        $this->assertSame(Organization::STATUS_ACTIVE, $organization->status);

        $this->actingAs($this->admin())
            ->get(route('admin.organizations.index'))
            ->assertOk()
            ->assertSee('Klub Robotik');
    }

    public function test_admin_dapat_menambah_guru_dengan_kategori_dan_subject(): void
    {
        $subject = Subject::create(['name' => 'Fisika', 'category' => 'normada']);

        $this->actingAs($this->admin())
            ->post(route('admin.teachers.store'), [
                'name' => 'Budi Santoso, S.Pd.',
                'nip' => '198001012005011001',
                'category' => Teacher::CATEGORY_NORMADA,
                'subject_id' => $subject->id,
                'position' => 'Guru Fisika',
                'description' => 'Pengajar fisika.',
                'is_active' => '1',
                'sort_order' => 11,
            ])
            ->assertRedirect(route('admin.teachers.index'));

        $teacher = Teacher::where('nip', '198001012005011001')->first();

        $this->assertNotNull($teacher);
        $this->assertSame(Teacher::CATEGORY_NORMADA, $teacher->category);
        $this->assertTrue($teacher->is_active);
        $this->assertSame('Fisika', $teacher->subject->name);
        $this->assertTrue($teacher->isNormada());
    }

    public function test_guru_baru_tanpa_centang_tetap_aktif_secara_default(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.teachers.store'), [
                'name' => 'Tanpa Centang, S.Pd.',
                'category' => Teacher::CATEGORY_NORMADA,
            ])
            ->assertRedirect(route('admin.teachers.index'));

        $this->assertTrue(Teacher::where('name', 'Tanpa Centang, S.Pd.')->first()->is_active);
    }

    public function test_halaman_index_guru_dan_organisasi_menampilkan_data_terkait(): void
    {
        $subject = Subject::create(['name' => 'Kimia', 'category' => 'normada']);
        Teacher::create(['name' => 'Siti Aminah, S.Pd.', 'category' => Teacher::CATEGORY_NORMADA, 'subject_id' => $subject->id]);
        Organization::create(['name' => 'Klub Musik', 'slug' => 'klub-musik', 'status' => Organization::STATUS_ACTIVE]);

        $this->actingAs($this->admin())
            ->get(route('admin.teachers.index'))
            ->assertOk()
            ->assertSee('Siti Aminah, S.Pd.');

        $this->actingAs($this->admin())
            ->get(route('admin.organizations.index'))
            ->assertOk()
            ->assertSee('Klub Musik');
    }

    /**
     * Kartu guru di halaman publik dibaca dari tabel teachers, jadi mengubah
     * guru lewat admin harus langsung terlihat di kartunya — termasuk
     * pendidikan dan lama pengalaman yang diturunkan dari kolom position
     * dan description.
     */
    public function test_perubahan_guru_dari_admin_langsung_tampil_di_kartu_publik(): void
    {
        $this->seed();

        $teacher = Teacher::query()->normada()->ordered()->first();
        $subject = Subject::query()->where('name', 'Matematika')->firstOrFail();

        $this->actingAs($this->admin())
            ->put(route('admin.teachers.update', $teacher), [
                'name' => 'Nama Baru Dari Admin, S.Pd.',
                'category' => Teacher::CATEGORY_NORMADA,
                'subject_id' => $subject->id,
                'position' => 'Guru Matematika — S2 Pendidikan Matematika, UGM',
                'description' => 'Deskripsi baru dari admin. Pengalaman mengajar 21 tahun.',
                'is_active' => '1',
                'sort_order' => 1,
            ])
            ->assertRedirect(route('admin.teachers.index'));

        $this->get(route('join-us'))
            ->assertOk()
            ->assertSee('Nama Baru Dari Admin, S.Pd.')
            ->assertSee('S2 Pendidikan Matematika, UGM')
            ->assertSee('Pengalaman: 21 Tahun')
            ->assertSee('Deskripsi baru dari admin.');
    }

    /**
     * Guru yang dinonaktifkan lewat centang "Tampilkan di halaman publik"
     * harus hilang dari kartu, bukan tetap tampil.
     */
    public function test_guru_yang_dinonaktifkan_hilang_dari_kartu_publik(): void
    {
        $this->seed();

        $teacher = Teacher::query()->normada()->ordered()->firstOrFail();

        $this->get(route('join-us'))->assertOk()->assertSee($teacher->name);

        $this->actingAs($this->admin())
            ->put(route('admin.teachers.update', $teacher), [
                'name' => $teacher->name,
                'category' => Teacher::CATEGORY_NORMADA,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.teachers.index'));

        $this->get(route('join-us'))->assertOk()->assertDontSee($teacher->name);
    }

    /**
     * Field yang isinya sama dengan bawaan tidak ditulis ke database.
     *
     * Dua alasan: nilai bawaan cukup dibaca dari config sehingga barisnya mubazir,
     * dan formulir menandai "sudah diubah" berdasarkan ada tidaknya baris —
     * kalau semua field ditulis, seluruh 85 field tampak sudah disunting staf.
     */
    public function test_field_yang_sama_dengan_bawaan_tidak_disimpan(): void
    {
        $bawaan = JoinUsSetting::defaultValues();

        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), [
                'hero_title' => $bawaan['hero_title'],
                'hero_subtitle' => 'Paragraf yang benar-benar baru.',
            ])
            ->assertRedirect(route('admin.join-us.edit', 'konten'));

        $this->assertNull(
            Setting::get('join_us.hero_title'),
            'Field yang sama dengan bawaan seharusnya tidak punya baris sendiri.',
        );
        $this->assertSame('Paragraf yang benar-benar baru.', Setting::get('join_us.hero_subtitle'));

        // Halaman publik tetap menampilkan nilai bawaan untuk field itu.
        $this->get(route('join-us'))->assertOk()->assertSee($bawaan['hero_title']);

        // Penanda "sudah diubah" hanya menyala untuk field yang benar-benar beda.
        $this->assertSame(['hero_subtitle'], JoinUsSetting::overriddenKeys());
    }

    /**
     * Field berulang harus membaca nilai bawaan config saat belum pernah disunting.
     *
     * Nilai bawaan kartu keunggulan/alur/FAQ tinggal di config, bukan di tabel
     * settings. Sebelum ini values() hanya jatuh ke nilai bawaan field biasa,
     * sehingga seluruh field berulang terbaca kosong — dan menyimpan formulir
     * apa adanya akan mengosongkan halaman publik.
     */
    public function test_field_berulang_membaca_bawaan_config_saat_belum_disunting(): void
    {
        $values = SchoolContent::joinUs();

        foreach (['benefit_0_title', 'alur_0_title', 'faq_0_question'] as $key) {
            $this->assertNotEmpty(
                $values[$key] ?? null,
                "Field berulang {$key} tidak boleh kosong saat belum pernah disunting.",
            );
        }

        // Menyimpan formulir tanpa mengubah apa pun tidak boleh mengosongkan isi.
        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), $values)
            ->assertRedirect(route('admin.join-us.edit', 'konten'));

        $this->assertSame($values['benefit_0_title'], SchoolContent::joinUs()['benefit_0_title']);
        $this->get(route('join-us'))->assertOk()->assertSee($values['benefit_0_title']);
    }

    /**
     * "Kembalikan ke bawaan" hanya membatalkan satu field.
     *
     * Halaman ini menyimpan 85 field sekaligus, jadi tombolnya harus bisa
     * membatalkan satu isian tanpa menyentuh perubahan staf di isian lain.
     */
    public function test_reset_field_hanya_membatalkan_satu_field(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), [
                'hero_title' => 'Judul Suntingan',
                'hero_subtitle' => 'Subjudul Suntingan',
            ])
            ->assertRedirect(route('admin.join-us.edit', 'konten'));

        $this->assertSame(['hero_title', 'hero_subtitle'], JoinUsSetting::overriddenKeys());

        $this->actingAs($this->admin())
            ->delete(route('admin.join-us.reset-field', ['konten', 'hero_title']))
            ->assertRedirect(route('admin.join-us.edit', 'konten'))
            ->assertSessionHas('success');

        $this->assertNull(Setting::get('join_us.hero_title'));
        $this->assertSame('Subjudul Suntingan', Setting::get('join_us.hero_subtitle'));
        $this->assertSame(['hero_subtitle'], JoinUsSetting::overriddenKeys());
    }

    /**
     * Key yang bukan bagian dari Join Us tidak boleh bisa dihapus lewat rute ini.
     */
    public function test_reset_field_menolak_key_yang_tidak_dikenal(): void
    {
        $this->actingAs($this->admin())
            ->delete(route('admin.join-us.reset-field', ['konten', 'site_name']))
            ->assertNotFound();
    }

    /**
     * Field yang TIDAK dikirim formulir tidak boleh dianggap kosong.
     *
     * Ini membedakan "dikosongkan staf" dari "tidak diurus formulir ini".
     * Memperlakukan keduanya sama berbahaya: satu POST sebagian — atau satu
     * field yang gagal dirender — akan menulis string kosong ke puluhan key
     * sekaligus dan mengosongkan halaman publik tanpa peringatan.
     */
    public function test_field_yang_tidak_dikirim_tidak_dianggap_kosong(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), [
                'hero_title' => 'Hanya Judul Yang Dikirim',
            ])
            ->assertRedirect(route('admin.join-us.edit', 'konten'));

        $this->assertSame('Hanya Judul Yang Dikirim', Setting::get('join_us.hero_title'));

        // Field yang tidak ikut dikirim tidak punya baris sama sekali.
        $this->assertNull(Setting::get('join_us.cta_title'));
        $this->assertSame(['hero_title'], JoinUsSetting::overriddenKeys());

        // Halaman publik tetap menampilkan nilai bawaan untuk field lain.
        $bawaan = JoinUsSetting::defaultValues();

        $this->get(route('join-us'))->assertOk()->assertSee($bawaan['cta_title']);
    }

    /**
     * Field yang sengaja dikosongkan staf TETAP tersimpan kosong.
     *
     * Kebalikan dari tes di atas: key yang dikirim dengan isi "" memang harus
     * menghapus teksnya dari halaman publik, bukan dikembalikan ke bawaan.
     */
    public function test_field_yang_dikirim_kosong_tetap_disimpan_kosong(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), [
                'hero_subtitle' => '',
            ])
            ->assertRedirect(route('admin.join-us.edit', 'konten'));

        $this->assertSame('', Setting::get('join_us.hero_subtitle'));
        $this->assertContains('hero_subtitle', JoinUsSetting::overriddenKeys());
        $this->assertSame('', SchoolContent::joinUs()['hero_subtitle']);
    }
}
