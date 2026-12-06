<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Cinema;
use App\Models\City;
use App\Models\Genre;
use App\Models\Movie;
use App\Support\CurrentCity;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Tìm kiếm + lọc thể loại + phân trang (giữ từ khóa khi chuyển trang)
    public function index(Request $request)
    {
        $featuredMovie = Movie::with('genre')
            ->whereHas('showtimes', fn ($query) => $query->where('start_time', '>', now()))
            ->whereNotNull('poster')
            ->latest()->first()
            ?? Movie::with('genre')
                ->whereHas('showtimes', fn ($query) => $query->where('start_time', '>', now()))
            ->latest()->first() ?? Movie::with('genre')->latest()->first();
        $featuredShowtime = $featuredMovie?->showtimes()
            ->where('start_time', '>', now())->orderBy('start_time')->first();

        $movies = Movie::with('genre')
            ->withAvg('reviews', 'rating')
            ->when($request->input('period') === 'showing', fn ($q) => $q->whereHas('showtimes', fn ($s) => $s->where('start_time', '>', now())))
            ->when($request->input('period') === 'coming', fn ($q) => $q->whereDate('release_date', '>', today()))
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($request->genre, fn ($q, $g) => $q->where('genre_id', $g))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('home', [
            'movies' => $movies,
            'genres' => Genre::orderBy('name')->get(),
            'featuredMovie' => $featuredMovie,
            'featuredShowtime' => $featuredShowtime,
        ]);
    }

    public function show(Request $request, Movie $movie)
    {
        $city = CurrentCity::get();
        $brand = $request->input('brand');
        $brand = is_string($brand) && isset(Cinema::BRANDS[$brand]) ? $brand : null;

        // Suất chiếu sắp tới tại khu vực đang chọn (có thể lọc theo cụm rạp)
        $showtimes = $movie->showtimes()
            ->with('room.cinema')
            ->where('start_time', '>', now())
            ->whereHas('room.cinema', fn ($q) => $q
                ->where('city_id', $city?->id)
                ->when($brand, fn ($q, $b) => $q->where('brand', $b)))
            ->orderBy('start_time')
            ->get();

        // Gom theo rạp, rồi theo ngày
        $cinemaGroups = $showtimes
            ->groupBy(fn ($s) => $s->room->cinema_id)
            ->map(fn ($g) => [
                'cinema' => $g->first()->room->cinema,
                'days' => $g->groupBy(fn ($s) => $s->start_time->format('Y-m-d')),
            ]);

        // Cụm rạp có trong khu vực (làm nút lọc) và các khu vực khác đang chiếu phim này
        $brandsInCity = Cinema::where('city_id', $city?->id)->distinct()->pluck('brand')->all();
        $otherCities = City::where('id', '!=', $city?->id)
            ->whereHas('cinemas.rooms.showtimes', fn ($q) => $q->where('movie_id', $movie->id)->where('start_time', '>', now()))
            ->orderBy('name')->get();

        $reviews = $movie->reviews()->with('user')->latest()->take(10)->get();
        $reviewCount = $movie->reviews()->count();
        $avg = (float) $movie->reviews()->avg('rating');

        // Chỉ khách đã thanh toán vé phim này mới được đánh giá
        $canReview = false;
        $myReview = null;
        if (auth()->check()) {
            $myReview = $movie->reviews()->where('user_id', auth()->id())->first();
            $canReview = Booking::where('user_id', auth()->id())
                ->where('payment_status', 'paid')
                ->where('movie_id_snapshot', $movie->id)
                ->exists();
        }

        return view('movies.show', compact(
            'movie', 'city', 'brand', 'cinemaGroups', 'brandsInCity', 'otherCities',
            'reviews', 'reviewCount', 'avg', 'canReview', 'myReview'
        ));
    }
}
