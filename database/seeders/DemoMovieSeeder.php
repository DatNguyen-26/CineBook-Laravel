<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Movie;
use App\Models\Showtime;
use Illuminate\Database\Seeder;

class DemoMovieSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'title' => 'Mai',
                'genre' => 'Tình cảm',
                'duration' => 131,
                'poster' => 'https://media.lottecinemavn.com/Media/MovieFile/MovieImg/202401/11323_103_100002.jpg',
                'description' => 'Câu chuyện về Mai, một người phụ nữ tìm cách bước qua định kiến và những ngã rẽ trong tình yêu.',
            ],
            [
                'title' => 'Lật Mặt 7: Một Điều Ước',
                'genre' => 'Gia đình',
                'duration' => 138,
                'poster' => 'https://media.lottecinemavn.com/Media/MovieFile/MovieImg/202404/11399_103_100004.jpg',
                'description' => 'Một câu chuyện gia đình xoay quanh tình thân, những lựa chọn và lời hứa giữa các thế hệ.',
            ],
            [
                'title' => 'Đào, Phở và Piano',
                'genre' => 'Chiến tranh',
                'duration' => 100,
                'description' => 'Tình yêu và cuộc sống của những con người ở Hà Nội trong những ngày đầu Toàn quốc kháng chiến.',
            ],
        ];

        foreach ($samples as $sample) {
            $genre = Genre::firstOrCreate(['name' => $sample['genre']]);
            $movie = Movie::firstOrCreate(
                ['title' => $sample['title']],
                [
                    'genre_id' => $genre->id,
                    'duration' => $sample['duration'],
                    'description' => $sample['description'],
                    'poster' => $sample['poster'] ?? null,
                ]
            );

            // Chỉ tạo lịch chiếu cho dữ liệu demo vừa được seed; không sửa phim đã có.
            if ($movie->wasRecentlyCreated) {
                Showtime::factory(3)->create(['movie_id' => $movie->id]);
            }
        }
    }
}
