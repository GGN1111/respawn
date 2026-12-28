<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // A ready-made admin so you don't have to promote one in tinker after a reset
        if (! User::where('email', 'admin@respawn.test')->exists()) {
            User::factory()->create([
                'name'  => 'Respawn Admin',
                'email' => 'admin@respawn.test',
                'role'  => 'admin',
            ]);
        }

        $this->call(GameSeeder::class);
    }
}