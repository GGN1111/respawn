<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['RPG', 'Action', 'Indie', 'Souls-like', 'Strategy', 'Adventure', 'Simulation', 'Horror'];

        $categories = collect($names)->map(fn ($name) => Category::firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        ));

        Game::factory()->count(100)->recycle($categories)->create();
    }
}