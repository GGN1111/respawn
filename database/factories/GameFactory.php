<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class GameFactory extends Factory
{
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));

        return [
            'category_id' => Category::factory(),
            'title'       => $title,
            'slug'        => Str::slug($title),
            'developer'   => fake()->company(),
            'year'        => fake()->numberBetween(1995, 2026),
            'status'      => fake()->randomElement(['Published', 'Pending Review', 'Draft']),
            'description' => fake()->paragraph(3),
        ];
    }
}