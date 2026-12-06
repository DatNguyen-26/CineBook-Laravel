<?php

namespace App\Support;

use App\Models\City;

// Khu vực đang chọn của người dùng (lưu trong session). Mặc định: TP. Hồ Chí Minh nếu có rạp.
class CurrentCity
{
    private static ?City $city = null;

    public static function get(): ?City
    {
        if (self::$city) {
            return self::$city;
        }

        $id = session('city_id');
        $city = $id ? City::has('cinemas')->find($id) : null;

        $city ??= City::has('cinemas')->where('name', 'TP. Hồ Chí Minh')->first()
            ?? City::has('cinemas')->orderBy('name')->first();

        return self::$city = $city;
    }

    public static function id(): ?int
    {
        return self::get()?->id;
    }
}
