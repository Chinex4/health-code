<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@healthcode.com'],
            [
                'name' => 'Health Code Admin',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('Admin@12345'),
                'email_verified_at' => now(),
            ]
        );
    }
}
