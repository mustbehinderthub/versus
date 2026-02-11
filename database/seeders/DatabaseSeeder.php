<?php

namespace Database\Seeders;

use App\Models\User;
use App\Services\ScoringService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        // Create test users with varying scores/levels
        $scoringService = new ScoringService();
        $testUsers = [
            ['name' => 'Alice Chen', 'email' => 'alice@example.com', 'username' => 'alice', 'total_xp' => 5000],
            ['name' => 'Bob Smith', 'email' => 'bob@example.com', 'username' => 'bob', 'total_xp' => 12000],
            ['name' => 'Carol Davis', 'email' => 'carol@example.com', 'username' => 'carol', 'total_xp' => 800],
            ['name' => 'Dan Wilson', 'email' => 'dan@example.com', 'username' => 'dan', 'total_xp' => 25000],
            ['name' => 'Eva Martinez', 'email' => 'eva@example.com', 'username' => 'eva', 'total_xp' => 3200],
            ['name' => 'Frank Lee', 'email' => 'frank@example.com', 'username' => 'frank', 'total_xp' => 150],
            ['name' => 'Grace Kim', 'email' => 'grace@example.com', 'username' => 'grace', 'total_xp' => 9500],
            ['name' => 'Hank Brown', 'email' => 'hank@example.com', 'username' => 'hank', 'total_xp' => 42000],
            ['name' => 'Ivy Patel', 'email' => 'ivy@example.com', 'username' => 'ivy', 'total_xp' => 1800],
            ['name' => 'Jack Turner', 'email' => 'jack@example.com', 'username' => 'jack', 'total_xp' => 7200],
        ];

        foreach ($testUsers as $data) {
            $level = $scoringService->calculateLevel($data['total_xp']);
            User::factory()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'username' => $data['username'],
                'total_score' => $data['total_xp'],
                'total_xp' => $data['total_xp'],
                'level' => $level,
                'bio' => 'Competitive battler on Versus!',
            ]);
        }
    }
}
