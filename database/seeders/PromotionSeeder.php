<?php

namespace Database\Seeders;

use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['code' => 'CINE10', 'description' => 'Giảm 10% mọi đơn, tối đa 50.000đ', 'type' => 'percent', 'value' => 10, 'max_discount' => 50000],
            ['code' => 'GIAM30K', 'description' => 'Giảm 30.000đ cho đơn từ 150.000đ', 'type' => 'fixed', 'value' => 30000, 'min_order' => 150000],
            ['code' => 'HOCSINH20', 'description' => 'Ưu đãi học sinh - sinh viên: giảm 20%, 100 lượt', 'type' => 'percent', 'value' => 20, 'max_discount' => 80000, 'usage_limit' => 100],
        ];
        foreach ($rows as $r) {
            Promotion::firstOrCreate(['code' => $r['code']], $r + ['is_active' => true]);
        }
    }
}
