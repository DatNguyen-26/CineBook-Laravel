<?php

namespace Database\Factories;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Factories\Factory;

class MovieFactory extends Factory
{
    public function definition(): array
    {
        $samples = [
            ['title' => 'Mai', 'genre' => 'Tình cảm', 'duration' => 131],
            ['title' => 'Lật Mặt 7: Một Điều Ước', 'genre' => 'Tình cảm', 'duration' => 138],
            ['title' => 'Đào, Phở và Piano', 'genre' => 'Chiến tranh', 'duration' => 100],
        ];
        $movie = fake()->randomElement($samples);

        return [
            'genre_id' => Genre::firstOrCreate(['name' => $movie['genre']])->id,
            'title' => $movie['title'],
            'description' => null,
            'duration' => $movie['duration'],
            'release_date' => null,
        ];
    }
}
