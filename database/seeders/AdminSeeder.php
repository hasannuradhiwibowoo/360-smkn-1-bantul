<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('ADMIN_SEED_USERNAME', 'admin');
        $email = env('ADMIN_SEED_EMAIL') ?: null;

        $admin = User::query()->where('username', $username)->first()
            ?? User::query()->where('email', $email)->first()
            ?? new User;

        $admin->forceFill([
            'name' => 'Administrator',
            'username' => $username,
            'email' => $email,
            'password' => Hash::make(env('ADMIN_SEED_PASSWORD', 'admin1234')),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'email_verified_at' => now(),
        ])->save();
    }
}
