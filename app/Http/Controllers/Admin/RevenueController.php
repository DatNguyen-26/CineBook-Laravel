<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSeat;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RevenueController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ], [
            'from.date' => 'Ngày bắt đầu không hợp lệ.',
            'to.date' => 'Ngày kết thúc không hợp lệ.',
            'to.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
        ]);

        $from = Carbon::parse($request->input('from') ?: now()->subDays(29)->toDateString())->startOfDay();
        $to = Carbon::parse($request->input('to') ?: now()->toDateString())->endOfDay();

        if ($from->diffInDays($to) > 366) {
            return back()->withInput()->withErrors(['from' => 'Khoảng thời gian tối đa là 1 năm.']);
        }

        // Chỉ tính đơn đã thanh toán, theo ngày thu tiền
        $paid = Booking::where('payment_status', 'paid')->whereBetween('paid_at', [$from, $to]);

        $daily = (clone $paid)
            ->selectRaw('DATE(paid_at) as day, COUNT(*) as orders, SUM(total_price) as revenue')
            ->groupBy('day')->orderBy('day')->get()->keyBy('day');

        $byMovie = DB::table('bookings')
            ->where('bookings.payment_status', 'paid')
            ->whereBetween('bookings.paid_at', [$from, $to])
            ->select('bookings.movie_title_snapshot as title', DB::raw('count(*) as orders'), DB::raw('sum(bookings.total_price) as revenue'))
            ->groupBy('bookings.movie_title_snapshot')
            ->orderByDesc('revenue')
            ->get();

        $labels = [];
        $values = [];
        foreach (CarbonPeriod::create($from->copy()->startOfDay(), $to->copy()->startOfDay()) as $day) {
            $labels[] = $day->format('d/m');
            $values[] = (int) ($daily->get($day->toDateString())?->revenue ?? 0);
        }

        $summary = [
            'revenue' => (int) $daily->sum('revenue'),
            'orders' => (int) $daily->sum('orders'),
            'tickets' => BookingSeat::whereIn('booking_id', (clone $paid)->select('id'))->count(),
        ];

        return view('admin.revenue', [
            'from' => $from, 'to' => $to, 'summary' => $summary,
            'labels' => $labels, 'values' => $values,
            'daily' => $daily->reverse(), 'byMovie' => $byMovie,
        ]);
    }
}
