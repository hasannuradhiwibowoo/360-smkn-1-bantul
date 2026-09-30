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
     * update() menyimpan seluruh JoinUsSetting::keys() dan mengirim string
     * kosong untuk key yang tidak ada di request. Kalau satu field saja tidak
     * dirender, menyimpan formulir akan menghapus isinya tanpa peringatan.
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
        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), ['alur_0_desc' => 'Keterangan langkah.']);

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
     */
    public function test_field_tautan_menerima_anchor_dan_path_relatif(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.join-us.update', 'konten'), [
                'hero_cta_primary_url' => 'https://spmb.jogjaprov.go.id',
                'hero_cta_secondary_url' => '#join-jurusan',
                'cta_primary_url' => '/kontak',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.join-us.edit', 'konten'));

        $this->assertSame('#join-jurusan', Setting::get('join_us.hero_cta_secondary_url'));
        $this->assertSame('/kontak', Setting::get('join_us.cta_primary_url'));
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
}
