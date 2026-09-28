<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\Setting;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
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
}
