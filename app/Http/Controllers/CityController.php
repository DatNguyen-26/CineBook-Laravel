<?php

namespace App\Http\Controllers;

use App\Models\City;

class CityController extends Controller
{
    // Chọn khu vực: lưu vào session rồi quay lại trang trước
    public function select(City $city)
    {
        session(['city_id' => $city->id]);

        return redirect()->back(fallback: route('home'));
    }
}
