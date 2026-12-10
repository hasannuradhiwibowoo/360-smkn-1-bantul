<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Menyapu seluruh halaman admin yang bisa dibuka.
 *
 * Tujuannya menangkap halaman yang gagal dirender. Panel admin kini hanya
 * menyisakan dashboard, jadi cakupannya pun sesempit itu.
 */
class AdminSmokeTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    }

    public function test_halaman_admin_terbuka(): void
    {
        $this->seed();

        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk();
    }
}
