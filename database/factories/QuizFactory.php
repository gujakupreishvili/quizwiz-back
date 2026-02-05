<?php

namespace Database\Factories;

use App\Models\Difficulty;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Quiz>
 */
class QuizFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => 36,
            'difficulty_id' => Difficulty::inRandomOrder()->first()->id,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'duration' => fake()->numberBetween(1,5),
            'image' => null,
        ];
    }
}
