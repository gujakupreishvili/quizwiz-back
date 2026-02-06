<?php

namespace Database\Seeders;

use App\Models\Difficulty;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DifficultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Difficulty::insertOrIgnore([
            ['name' => 'Very high', 'color' => '#C11574'],
            ['name' => 'middle', 'color' => '#6941C6'],
            ['name' => 'Starter', 'color' => '#026AA2'],
            ['name' => 'High', 'color' => '#B54708'],
            ['name' => 'Dangerously high', 'color' => '#C01048'],
            ['name' => 'Beginner', 'color' => '#175CD3'],
        ]);
    }
}
