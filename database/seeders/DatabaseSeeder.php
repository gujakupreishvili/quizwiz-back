<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            DifficultySeeder::class,
        ]);

        User::factory()->count(10)->create();

        $this->call([
            QuizSeeder::class,
        ]);
    }
}