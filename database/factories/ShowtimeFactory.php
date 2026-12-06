<?php

namespace Database\Factories;

use App\Models\Movie;
use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShowtimeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'movie_id' => Movie::factory(),
            'room_id' => Room::inRandomOrder()->value('id'),
            'start_time' => fake()->dateTimeBetween('+1 day', '+10 days'),
            'price' => fake()->randomElement([70000, 90000, 110000]),
        ];
    }
}
