<?php

namespace Database\Factories;

use App\Models\Playlist;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlaylistFactory extends Factory
{
    public function definition(): array
    {
        return [
            'uuid' => 'ply-' . $this->faker->uuid(),
            'user_id' => $this->faker->numberBetween(1, 10),
            'title' => $this->faker->sentence(),
        ];
    }
}
