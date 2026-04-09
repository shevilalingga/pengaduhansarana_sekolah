<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Admin account
        User::firstOrCreate(
            ['email' => 'admin@sekolah.com'],
            [
                'name' => 'Admin Sekolah',
                'password' => bcrypt('Admin12345'),
                'role' => 'admin',
            ]
        );

        // Regular user account
        User::firstOrCreate(
            ['email' => 'user@sekolah.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('User12345'),
                'role' => 'user',
            ]
        );
    }
}