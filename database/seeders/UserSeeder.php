<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the default admin and guest accounts.
     *
     * Passwords are hashed automatically by the User model's "hashed" cast.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'guest@example.com'],
            [
                'name' => 'Guest',
                'password' => 'password',
                'role' => User::ROLE_GUEST,
                'email_verified_at' => now(),
            ]
        );
    }
}
