<?php

namespace Tests\Concerns;

use App\Models\Booking;
use App\Models\Cinema;
use App\Models\City;
use App\Models\Genre;
use App\Models\Movie;
use App\Models\Promotion;
use App\Models\Room;
use App\Models\Showtime;
use App\Models\User;

// Tạo nhanh dữ liệu mẫu cho các bài test (không dùng seeder để test độc lập, dễ đọc).
trait BuildsCinemaData
{
    protected function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    protected function makeShowtime(array $attributes = [], int $duration = 100): Showtime
    {
        $genre = Genre::firstOrCreate(['name' => 'Hành động']);
        $movie = Movie::create(['genre_id' => $genre->id, 'title' => 'Phim thử nghiệm', 'duration' => $duration]);
        $city = City::firstOrCreate(['name' => 'TP. Hồ Chí Minh']);
        $cinema = Cinema::firstOrCreate(
            ['name' => 'Rạp thử nghiệm'],
            ['brand' => 'CGV', 'city_id' => $city->id, 'address' => '1 Đường Thử Nghiệm']
        );
        $room = Room::firstOrCreate(
            ['cinema_id' => $cinema->id, 'name' => 'Phòng 1'],
            ['seat_rows' => 5, 'seats_per_row' => 8]
        );

        return Showtime::create($attributes + [
            'movie_id' => $movie->id,
            'room_id' => $room->id,
            'start_time' => now()->addDays(2)->setTime(10, 0),
            'price' => 90000,
        ]);
    }

    /** Tạo đơn kèm ghế, tổng tiền = giá vé x số ghế. */
    protected function makeBooking(User $user, Showtime $showtime, array $seats = ['A1'], array $attributes = []): Booking
    {
        $booking = Booking::create($attributes + [
            'user_id' => $user->id,
            'showtime_id' => $showtime->id,
            'total_price' => $showtime->price * count($seats),
        ]);

        foreach ($seats as $code) {
            $booking->seats()->create(['showtime_id' => $showtime->id, 'seat_code' => $code]);
        }

        return $booking;
    }

    protected function makePromotion(array $attributes = []): Promotion
    {
        return Promotion::create($attributes + [
            'code' => 'CINE10',
            'type' => 'percent',
            'value' => 10,
            'max_discount' => 50000,
            'is_active' => true,
        ]);
    }
}
