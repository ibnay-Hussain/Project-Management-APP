<?php

namespace Database\Seeders;

use App\Models\Project;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'ibnay',
                'password' => '12345678',
                'email_verified_at' => now(),
            ]
        );

        Project::factory()
        ->count(30)
        ->hasTasks(5)
        ->create();

    }
}
