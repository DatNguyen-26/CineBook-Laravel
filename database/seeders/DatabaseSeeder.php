<?php

namespace Database\Seeders;

use App\Models\Genre;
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

        foreach (['Hành động', 'Tình cảm', 'Kinh dị', 'Hoạt hình', 'Hài', 'Khoa học viễn tưởng', 'Chiến tranh', 'Gia đình'] as $name) {
            Genre::firstOrCreate(['name' => $name]);
        }

        $this->call(CinemaSeeder::class);   // rạp + phòng chiếu mẫu (phim chưa có nên chưa tạo suất)
        $this->call(PromotionSeeder::class);

        if (! \App\Models\Movie::query()->exists()) {
            $this->call(DemoMovieSeeder::class);
        }
    }
}
