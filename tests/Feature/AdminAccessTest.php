<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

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
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }

    public function test_inactive_editor_cannot_access_admin(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => false]);

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_editor_can_access_dashboard(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => true]);

        $this->actingAs($editor)->get(route('admin.dashboard'))->assertOk();
    }

    /**
     * Situs publik hanya menyajikan beranda dan school-map, jadi tidak ada lagi
     * rute admin untuk mengelola konten.
     */
    public function test_content_admin_routes_are_removed(): void
    {
        $removed = [
            'admin.settings.index',
            'admin.users.index',
            'admin.news.index',
            'admin.achievements.index',
            'admin.downloads.index',
            'admin.business-units.index',
            'admin.pkl-partners.index',
            'admin.distinguished-alumni.index',
            'admin.facilities.index',
            'admin.teaching-factories.index',
            'admin.join-us.index',
            'admin.study-programs.index',
            'admin.subjects.index',
            'admin.organizations.index',
            'admin.teachers.index',
        ];

        foreach ($removed as $route) {
            $this->assertFalse(Route::has($route), "Route {$route} seharusnya tidak ada.");
        }
    }
}
