<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@cinema.test'],
            ['name' => 'Admin', 'password' => 'admin1234', 'role' => 'admin']
        );
        User::updateOrCreate(
            ['email' => 'user@cinema.test'],
            ['name' => 'Khách hàng', 'password' => 'user1234', 'role' => 'user']
        );

        foreach (['Hành động', 'Tình cảm', 'Kinh dị', 'Hoạt hình', 'Hài', 'Khoa học viễn tưởng'] as $name) {
            Genre::firstOrCreate(['name' => $name]);
        }

        $this->call(CinemaSeeder::class);   // rạp + phòng chiếu mẫu (phim chưa có nên chưa tạo suất)
        $this->call(PromotionSeeder::class);

        if (Movie::query()->doesntExist()) {
            Movie::factory(12)->create()->each(
                fn (Movie $m) => Showtime::factory(3)->create(['movie_id' => $m->id])
            );
        }
    }
}
