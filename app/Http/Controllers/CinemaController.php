<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\City;
use App\Support\CurrentCity;
use Illuminate\Http\Request;

class CinemaController extends Controller
{
    // Hệ thống rạp theo khu vực + lọc theo cụm rạp, kèm bản đồ Google Maps
    public function index(Request $request)
    {
        if ($request->filled('city') && City::has('cinemas')->whereKey($request->city)->exists()) {
            session(['city_id' => (int) $request->city]);
        }

        $city = CurrentCity::get();
        $brand = $request->input('brand');
        $brand = is_string($brand) && isset(Cinema::BRANDS[$brand]) ? $brand : null;

        $cinemas = Cinema::with('city')
            ->withCount('rooms')
            ->when($city, fn ($q) => $q->where('city_id', $city->id))
            ->when($brand, fn ($q, $b) => $q->where('brand', $b))
            ->orderBy('brand')->orderBy('name')
            ->get();

        return view('cinemas.index', [
            'cinemas' => $cinemas,
            'cities' => City::has('cinemas')->orderBy('name')->get(),
            'city' => $city,
            'brand' => $brand,
        ]);
    }
}
