<?php

namespace Database\Factories;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

class MovieFactory extends Factory
{
    public function definition(): array
    {
        return [
            'genre_id' => Genre::inRandomOrder()->value('id'),
            'title' => ucwords(fake()->unique()->words(3, true)),
            'description' => fake()->paragraph(4),
            'duration' => fake()->numberBetween(80, 170),
            'release_date' => fake()->dateTimeBetween('-3 months', '+1 month'),
        ];
    }
}
