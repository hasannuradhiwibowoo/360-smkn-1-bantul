<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.news.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_dashboard_requires_login_first(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('url.intended', route('admin.dashboard'));
    }

    public function test_legacy_login_paths_are_gone(): void
    {
        $this->get('/login')->assertNotFound();
        $this->get('/admin/login')->assertNotFound();
        $this->post('/login')->assertNotFound();
    }

    public function test_admin_responses_are_not_cacheable(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('noindex', (string) $response->headers->get('X-Robots-Tag'));
    }

    public function test_login_page_is_not_indexable_and_not_cacheable(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertOk();
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('noindex', (string) $response->headers->get('X-Robots-Tag'));
    }

    public function test_staff_is_logged_out_and_redirected_to_login(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF, 'is_active' => true]);

        $this->actingAs($staff)
            ->get(route('admin.news.index'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_inactive_editor_cannot_access_admin(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => false]);

        $this->actingAs($editor)
            ->get(route('admin.news.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_editor_can_manage_content(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => true]);

        $this->actingAs($editor)->get(route('admin.news.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.news.create'))->assertOk();
        $this->actingAs($editor)->get(route('admin.achievements.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.downloads.index'))->assertOk();
    }

    /**
     * Rute admin untuk konten yang memang masih statis.
     *
     * 'admin.study-programs.index' dulu ada di daftar ini. Dikeluarkan karena
     * isi kartu jurusan di halaman Join Us sekarang dikelola lewat admin —
     * lihat test_join_us_admin_routes_are_available().
     */
    public function test_static_content_admin_routes_are_removed(): void
    {
        foreach (['admin.settings.index', 'admin.users.index', 'admin.partners.index'] as $route) {
            $this->assertFalse(Route::has($route), "Route {$route} seharusnya tidak ada.");
        }
    }

    /**
     * Route admin halaman Join Us (konten, jurusan, mata pelajaran,
     * organisasi, guru) memang disediakan karena informasi pada halaman publik
     * Join Us harus bisa diubah dari CMS.
     */
    public function test_join_us_admin_routes_are_available(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => true]);

        $this->actingAs($editor)->get(route('admin.join-us.index'))->assertRedirect(route('admin.join-us.edit', 'konten'));
        $this->actingAs($editor)->get(route('admin.join-us.edit', 'konten'))->assertOk();
        $this->actingAs($editor)->get(route('admin.study-programs.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.subjects.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.organizations.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.teachers.index'))->assertOk();
    }

    public function test_guest_cannot_open_join_us_admin_pages(): void
    {
        $this->get(route('admin.join-us.edit', 'konten'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.organizations.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.subjects.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.teachers.index'))->assertRedirect(route('admin.login'));
    }
}
