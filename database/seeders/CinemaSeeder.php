<?php

namespace Database\Seeders;

use App\Models\Cinema;
use App\Models\City;
use App\Models\Movie;
use App\Models\Room;
use App\Models\Showtime;
use Illuminate\Database\Seeder;

// DỮ LIỆU MẪU: tên rạp, địa chỉ, tọa độ nên được kiểm tra/chỉnh lại trong Admin -> Quản lý rạp.
class CinemaSeeder extends Seeder
{
    public function run(): void
    {
        $cinemas = [
            // TP. Hồ Chí Minh
            ['CGV', 'CGV Vincom Center Landmark 81', 'TP. Hồ Chí Minh', '720A Điện Biên Phủ, Phường 22, Quận Bình Thạnh'],
            ['CGV', 'CGV Aeon Mall Tân Phú', 'TP. Hồ Chí Minh', '30 Bờ Bao Tân Thắng, Phường Sơn Kỳ, Quận Tân Phú'],
            ['Lotte', 'Lotte Cinema Nam Sài Gòn', 'TP. Hồ Chí Minh', '469 Nguyễn Hữu Thọ, Phường Tân Hưng, Quận 7'],
            ['Beta', 'Beta Cinemas Trần Quang Khải', 'TP. Hồ Chí Minh', 'Tầng 2, 3 Trung tâm Văn hóa Đa năng IMC, 62 Trần Quang Khải, Phường Tân Định'],
            ['Beta', 'Beta Cinemas Nowzone', 'TP. Hồ Chí Minh', 'Tầng 5, TTTM Nowzone, 235 Nguyễn Văn Cừ, Phường Cầu Ông Lãnh'],
            ['Cinestar', 'Cinestar Quốc Thanh', 'TP. Hồ Chí Minh', '271 Nguyễn Trãi, Phường Nguyễn Cư Trinh, Quận 1'],
            // Hà Nội
            ['CGV', 'CGV Vincom Bà Triệu', 'Hà Nội', 'Tầng 6, Vincom Center Bà Triệu, 191 Bà Triệu, Hai Bà Trưng'],
            ['Lotte', 'Lotte Cinema Hà Nội', 'Hà Nội', 'Tầng 3, Keangnam Hanoi Landmark Tower, Phạm Hùng, Nam Từ Liêm'],
            ['Beta', 'Beta Cinemas Mỹ Đình', 'Hà Nội', 'Tầng hầm B1, tòa nhà Golden Palace, đường Mễ Trì, Phường Mễ Trì, Nam Từ Liêm', 21.01191, 105.77526],
            ['Cinestar', 'Cinestar Hai Bà Trưng', 'Hà Nội', '135 Hai Bà Trưng, Hoàn Kiếm'],
            // Cà Mau
            ['Lotte', 'Lotte Cinema Cà Mau', 'Cà Mau', 'Tầng 4, TTTM Vincom Cà Mau, đường Lê Duẩn, Phường 1, TP. Cà Mau'],
            // Đà Nẵng
            ['CGV', 'CGV Vincom Đà Nẵng', 'Đà Nẵng', 'Vincom Plaza Ngô Quyền, 910A Ngô Quyền, Sơn Trà'],
            ['Lotte', 'Lotte Cinema Đà Nẵng', 'Đà Nẵng', 'Lotte Mart Đà Nẵng, 6 Nại Nam, Hải Châu'],
            // Cần Thơ, Huế
            ['CGV', 'CGV Sense City Cần Thơ', 'Cần Thơ', 'Sense City, 1 Hòa Bình, Ninh Kiều'],
            ['Cinestar', 'Cinestar Huế', 'Huế', '25 Hai Bà Trưng, Phường Vĩnh Ninh, TP. Huế'],
        ];

        foreach ($cinemas as $row) {
            [$brand, $name, $cityName, $address] = $row;
            $lat = $row[4] ?? null;
            $lng = $row[5] ?? null;
            $cityId = City::where('name', $cityName)->value('id');
            if (! $cityId) {
                continue;
            }
            $cinema = Cinema::firstOrCreate(
                ['name' => $name],
                ['brand' => $brand, 'city_id' => $cityId, 'address' => $address, 'latitude' => $lat, 'longitude' => $lng]
            );

            // Rạp mới chưa có phòng: tạo 2 phòng mẫu
            if (! $cinema->rooms()->exists()) {
                Room::create(['cinema_id' => $cinema->id, 'name' => 'Phòng 1', 'seat_rows' => 5, 'seats_per_row' => 8]);
                Room::create(['cinema_id' => $cinema->id, 'name' => 'Phòng 2', 'seat_rows' => 6, 'seats_per_row' => 10]);
            }
        }

        $this->seedDemoShowtimes();
    }

    // Phòng nào chưa có suất chiếu thì tạo vài suất cho 2 ngày tới (nếu đã có phim)
    private function seedDemoShowtimes(): void
    {
        $movies = Movie::pluck('id');
        if ($movies->isEmpty()) {
            return;
        }

        foreach (Room::doesntHave('showtimes')->get() as $room) {
            foreach ([1, 2] as $dayOffset) {
                foreach (['10:00', '14:30', '19:00'] as $time) {
                    Showtime::create([
                        'movie_id' => $movies->random(),
                        'room_id' => $room->id,
                        'start_time' => now()->addDays($dayOffset)->setTimeFromTimeString($time),
                        'price' => fake()->randomElement([70000, 90000, 110000]),
                    ]);
                }
            }
        }
    }
}
