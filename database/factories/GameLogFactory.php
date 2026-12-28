<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class GameLogFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'game_id' => null,
            'game_title' => Str::title(fake()->words(3, true)),
            'date_played' => fake()->dateTimeBetween('-1 year')->format('Y-m-d'),
            'status' => fake()->randomElement(['Completed', 'Playing', 'Abandoned', 'Backlog']),
            'rating' => fake()->numberBetween(1, 5),
            'review' => fake()->paragraph(),
            'tags' => null,
        ];
    }
}
