<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingSeat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        Booking::releaseExpired();

        $bookings = Booking::with('user', 'showtime.movie', 'seats')
            ->when($request->q, function ($query, $s) {
                $query->where(function ($w) use ($s) {
                    $w->where('customer_name_snapshot', 'like', "%{$s}%")
                        ->orWhere('customer_email_snapshot', 'like', "%{$s}%")
                        ->orWhere('movie_title_snapshot', 'like', "%{$s}%");
                });
            })
            ->when($request->status === 'upcoming', fn ($q) => $q->where('showtime_start_snapshot', '>', now()))
            ->when($request->status === 'past', fn ($q) => $q->where('showtime_start_snapshot', '<=', now()))
            ->when($request->payment === 'paid', fn ($q) => $q->where('payment_status', 'paid'))
            ->when($request->payment === 'unpaid', fn ($q) => $q->where('payment_status', 'unpaid'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'bookings' => Booking::count(),
            'tickets' => BookingSeat::whereHas('booking', fn ($query) => $query->whereNull('cancelled_at'))->count(),
            'revenue' => Booking::where('payment_status', 'paid')->sum('total_price'),
            'unpaid' => Booking::where('payment_status', 'unpaid')->whereNull('cancelled_at')->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'stats'));
    }

    public function show(Booking $booking)
    {
        $booking->load('user', 'showtime.movie', 'seats', 'paymentEvents.actor');

        return view('admin.bookings.show', compact('booking'));
    }

    // Admin xác nhận đã nhận tiền (chuyển khoản hoặc thu tại quầy)
    public function confirm(Booking $booking)
    {
        $result = DB::transaction(function () use ($booking): string {
            $booking = Booking::query()->lockForUpdate()->findOrFail($booking->id);

            if ($booking->isPaid()) {
                return 'already-paid';
            }

            if ($booking->isCancelled()) {
                return 'cancelled';
            }

            if ($booking->isExpired()) {
                if (! $booking->cancel()) {
                    return 'not-payable';
                }

                return 'expired';
            }

            $paidAt = now();
            $method = $booking->payment_method ?? 'counter';
            $booking->update(['payment_status' => 'paid', 'payment_method' => $method, 'paid_at' => $paidAt]);
            $booking->paymentEvents()->create([
                'performed_by' => auth()->id(), 'event_type' => 'confirmed',
                'amount' => $booking->total_price, 'payment_method' => $method, 'recorded_at' => $paidAt,
            ]);

            return 'confirmed';
        });

        if ($result !== 'confirmed') {
            $message = match ($result) {
                'expired' => 'Đơn đã hết hạn giữ ghế và đã bị hủy; ghế được giải phóng, không thể xác nhận thanh toán.',
                'already-paid' => 'Đơn này đã được xác nhận thanh toán trước đó.',
                'cancelled' => 'Đơn này đã bị hủy nên không thể xác nhận thanh toán.',
                default => 'Đơn không còn đủ điều kiện xác nhận thanh toán. Vui lòng tải lại trang để kiểm tra trạng thái.',
            };

            return back()->withErrors(['booking' => $message]);
        }

        return back()->with('success', 'Đã xác nhận thanh toán đơn #'.$booking->id.'.');
    }

    // Ghi nhận việc thu hồi xác nhận, không xóa dấu vết giao dịch trước đó.
    public function revoke(Booking $booking)
    {
        DB::transaction(function () use ($booking): void {
            $booking = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            abort_unless($booking->isPaid(), 403, 'Chỉ có thể thu hồi xác nhận của đơn đã thanh toán.');

            $booking->paymentEvents()->create([
                'performed_by' => auth()->id(), 'event_type' => 'revoked',
                'amount' => $booking->total_price, 'payment_method' => $booking->payment_method, 'recorded_at' => now(),
            ]);
            $booking->update(['payment_status' => 'unpaid', 'paid_at' => null]);
        });

        return back()->with('success', 'Đã hủy xác nhận thanh toán đơn #'.$booking->id.'.');
    }

    public function destroy(Booking $booking)
    {
        abort_if($booking->isPaid(), 403, 'Không thể hủy đơn đã thanh toán.');
        abort_unless($booking->cancel(), 409, 'Đơn này đã được hủy hoặc không thể hủy.');

        return redirect()->route('admin.bookings.index')->with('success', 'Đã hủy đơn đặt vé #'.$booking->id.'.');
    }
}
