<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_login_page_renders_username_field(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('name="username"', false)
            ->assertDontSee('name="email"', false)
            ->assertDontSee('Lupa kata sandi');
    }

    public function test_user_can_login_with_username(): void
    {
        $user = $this->activeAdmin();

        $this->post(route('admin.login.store'), [
            'username' => $user->username,
            'password' => 'rahasia-admin',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_username_is_matched_case_insensitively(): void
    {
        $user = $this->activeAdmin();

        $this->post(route('admin.login.store'), [
            'username' => strtoupper($user->username),
            'password' => 'rahasia-admin',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = $this->activeAdmin();

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'username' => $user->username,
                'password' => 'salah-total',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_login_rejects_username_with_invalid_characters(): void
    {
        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'username' => 'admin@mail.com',
                'password' => 'rahasia-admin',
            ])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = $this->activeAdmin(['is_active' => false]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'username' => $user->username,
                'password' => 'rahasia-admin',
            ])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_staff_role_is_rejected_from_admin_panel(): void
    {
        $user = $this->activeAdmin(['role' => User::ROLE_STAFF]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'username' => $user->username,
                'password' => 'rahasia-admin',
            ])
            ->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_repeated_failures_lock_the_username_out(): void
    {
        $user = $this->activeAdmin();

        foreach (range(1, 5) as $ignored) {
            $this->post(route('admin.login.store'), [
                'username' => $user->username,
                'password' => 'salah-total',
            ]);
        }

        $response = $this->post(route('admin.login.store'), [
            'username' => $user->username,
            'password' => 'rahasia-admin',
        ]);

        $response->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_password_reset_routes_are_removed(): void
    {
        $this->get('/forgot-password')->assertNotFound();
        $this->get('/reset-password/token')->assertNotFound();
        $this->post('/forgot-password')->assertNotFound();
        $this->post('/reset-password')->assertNotFound();
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function activeAdmin(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'password' => Hash::make('rahasia-admin'),
        ], $overrides));
    }
}
