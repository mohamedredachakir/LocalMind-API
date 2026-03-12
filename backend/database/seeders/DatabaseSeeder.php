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
        // Create Admin
        User::firstOrCreate(
            ['email' => 'admin@amine.com'],
            [
                'name' => 'Admin User',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create Editor
        User::firstOrCreate(
            ['email' => 'editor@amine.com'],
            [
                'name' => 'Editor User',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'editor',
            ]
        );

        // Create Regular User (Amine)
        User::firstOrCreate(
            ['email' => 'amine@amine.com'],
            [
                'name' => 'Amine Resident',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'user',
            ]
        );

        // Create some random questions
        \App\Models\Question::factory(20)->create();

        // Call the new TestDataSeeder for comprehensive testing
        $this->call(TestDataSeeder::class);
    }
}
