<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Track;
use App\Models\Playlist;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'test',
            'email' => 'test@gmail.com',
        ]);

        // Track::factory(50)->create();
        // Playlist::factory(10)->create();
    }
}
