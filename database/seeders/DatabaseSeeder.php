<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Track;
use App\Models\Playlist;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->create([
            'name' => 'test',
            'email' => 'test@gmail.com',
            'password' => Hash::make('test'),
            'admin' => false
        ]);

        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin'),
            'admin' => true
        ]);

        Track::factory()->create([
            'uuid' => 'trk-550e8400-e29b-41d4-a716-446655440000',
            'title' => 'Oath Sign',
            'artist' => 'Lisa',
            'music' => "tracks/musics/trk-550e8400-e29b-41d4-a716-446655440000.mp3",
            'image' => "tracks/images/trk-550e8400-e29b-41d4-a716-446655440000.webp",
            'display' => true,
            'plays_count' => 196,
        ]);

        Track::factory()->create([
            'uuid' => 'trk-660e8400-e29b-41d4-a716-446655440001',
            'title' => 'Clavar la Espada',
            'artist' => 'Shiro',
            'music' => "tracks/musics/trk-660e8400-e29b-41d4-a716-446655440001.mp3",
            'image' => "tracks/images/trk-660e8400-e29b-41d4-a716-446655440001.webp",
            'display' => true,
            'plays_count' => 23,
        ]);

        Track::factory()->create([
            'uuid' => 'trk-770e8400-e29b-41d4-a716-446655440002',
            'title' => 'Hitohira no hanabira',
            'artist' => 'Stereopony',
            'music' => "tracks/musics/trk-770e8400-e29b-41d4-a716-446655440002.mp3",
            'image' => "tracks/images/trk-770e8400-e29b-41d4-a716-446655440002.webp",
            'display' => true,
            'plays_count' => 4,
        ]);

    }
}
