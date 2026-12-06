<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Hành động', 'Tình cảm', 'Kinh dị', 'Hoạt hình', 'Hài',
            'Khoa học viễn tưởng', 'Phiêu lưu', 'Tâm lý', 'Hình sự',
            'Chiến tranh', 'Gia đình', 'Âm nhạc', 'Lịch sử',
            'Thần thoại', 'Tài liệu', 'Thể thao', 'Giật gân', 'Bí ẩn','Chính kịch',
        ];

        foreach ($genres as $name) {
            Genre::firstOrCreate(['name' => $name]); // đã có thì bỏ qua
        }
    }
}