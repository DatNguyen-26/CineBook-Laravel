<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSeat;
use App\Models\Movie;
use App\Models\Showtime;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $paid = fn () => Booking::where('payment_status', 'paid');

        $stats = [
            'movies' => Movie::count(),
            'upcoming' => Showtime::where('start_time', '>', now())->count(),
            'customers' => User::where('role', 'user')->count(),
            'tickets_sold' => BookingSeat::whereHas('booking', fn ($query) => $query
                ->where('payment_status', 'paid')->whereNull('cancelled_at'))->count(),
            'bookings_today' => Booking::where('created_at', '>=', now()->startOfDay())->count(),
            'unpaid' => Booking::where('payment_status', 'unpaid')->whereNull('cancelled_at')->count(),
            'revenue_today' => $paid()->where('paid_at', '>=', now()->startOfDay())->sum('total_price'),
            'revenue_month' => $paid()->where('paid_at', '>=', now()->startOfMonth())->sum('total_price'),
        ];

        $latest = Booking::with('seats')->latest()->take(5)->get();

        // Top 5 phim bán nhiều vé nhất
        $topMovies = DB::table('bookings')
            ->join('booking_seats', 'bookings.id', '=', 'booking_seats.booking_id')
            ->where('bookings.payment_status', 'paid')
            ->whereNull('bookings.cancelled_at')
            ->select('bookings.movie_title_snapshot as title', DB::raw('count(*) as tickets'))
            ->groupBy('bookings.movie_title_snapshot')
            ->orderByDesc('tickets')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'latest', 'topMovies'));
    }
}
