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
        $this->get(route('admin.news.index'))->assertRedirect(route('login'));
    }

    public function test_admin_login_alias_redirects_to_login_page(): void
    {
        $this->get('/admin/login')->assertRedirect(route('login'));
    }

    public function test_staff_is_logged_out_and_redirected_to_login(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF, 'is_active' => true]);

        $this->actingAs($staff)
            ->get(route('admin.news.index'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_inactive_editor_cannot_access_admin(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => false]);

        $this->actingAs($editor)
            ->get(route('admin.news.index'))
            ->assertRedirect(route('login'));
    }

    public function test_editor_can_manage_content(): void
    {
        $editor = User::factory()->create(['role' => User::ROLE_EDITOR, 'is_active' => true]);

        $this->actingAs($editor)->get(route('admin.news.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.news.create'))->assertOk();
        $this->actingAs($editor)->get(route('admin.achievements.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.downloads.index'))->assertOk();
    }

    public function test_static_content_admin_routes_are_removed(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);

        foreach (['admin.settings.index', 'admin.users.index', 'admin.study-programs.index', 'admin.teachers.index', 'admin.partners.index'] as $route) {
            $this->assertFalse(Route::has($route), "Route {$route} seharusnya tidak ada.");
        }
    }
}
