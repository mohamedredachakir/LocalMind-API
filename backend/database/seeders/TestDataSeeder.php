<?php

namespace Database\Seeders;

use App\Models\Favorite;
use App\Models\Question;
use App\Models\Response;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create a few specific accounts for easy testing
        $testUsers = [
            [
                'name' => 'Alice Resident',
                'email' => 'alice@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
            [
                'name' => 'Bob Helper',
                'email' => 'bob@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
            [
                'name' => 'Charlie Admin',
                'email' => 'charlie@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
        ];

        foreach ($testUsers as $userData) {
            User::firstOrCreate(['email' => $userData['email']], $userData);
        }

        // 2. Create some more random users
        $users = User::factory(10)->create();
        $allUsers = User::all();

        // 3. Create questions for each user
        foreach ($allUsers as $user) {
            Question::factory(rand(2, 5))->create([
                'user_id' => $user->id,
            ]);
        }

        $allQuestions = Question::all();

        // 4. Create responses for questions
        foreach ($allQuestions as $question) {
            // Randomly decide how many responses each question gets (0-4)
            $numResponses = rand(0, 4);
            if ($numResponses > 0) {
                Response::factory($numResponses)->create([
                    'question_id' => $question->id,
                    'user_id' => $allUsers->random()->id,
                ]);
            }
        }

        // 5. Create favorites
        foreach ($allUsers as $user) {
            // Each user has 2-5 favorite questions
            $favQuestions = $allQuestions->random(rand(2, 5));
            foreach ($favQuestions as $question) {
                Favorite::firstOrCreate([
                    'user_id' => $user->id,
                    'question_id' => $question->id,
                ]);
            }
        }
    }
}
