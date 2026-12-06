<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Showtime;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    // Lịch sử đặt vé của người dùng đang đăng nhập
    public function index()
    {
        Booking::releaseExpired();

        $bookings = auth()->user()->bookings()
            ->with('showtime.movie', 'seats')
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Showtime $showtime)
    {
        abort_if($showtime->start_time->isPast(), 404);

        Booking::releaseExpired(); // trả lại ghế của các đơn hết hạn giữ chỗ
        $takenSeats = $showtime->seats()->where('seat_claim_key', 1)->pluck('seat_code')->all();

        return view('bookings.create', compact('showtime', 'takenSeats'));
    }

    public function store(BookingRequest $request, Showtime $showtime)
    {
        abort_if($showtime->start_time->isPast(), 404);
        $seats = $request->validated()['seats'];

        Booking::releaseExpired();

        if ($showtime->seats()->where('seat_claim_key', 1)->whereIn('seat_code', $seats)->exists()) {
            return back()->withInput()->withErrors(['seats' => 'Một số ghế vừa có người đặt, vui lòng chọn lại.']);
        }

        try {
            $booking = DB::transaction(function () use ($showtime, $seats) {
                $booking = Booking::create([
                    'user_id' => auth()->id(),
                    'showtime_id' => $showtime->id,
                    'total_price' => $showtime->price * count($seats),
                ]);
                foreach ($seats as $code) {
                    $booking->seats()->create(['showtime_id' => $showtime->id, 'seat_code' => $code]);
                }

                return $booking;
            });
        } catch (QueryException $e) { // trùng ghế do 2 người đặt cùng lúc
            return back()->withInput()->withErrors(['seats' => 'Ghế vừa được người khác đặt, vui lòng chọn lại.']);
        }

        return redirect()->route('bookings.payment', $booking)
            ->with('success', 'Đã giữ chỗ thành công! Vui lòng chọn phương thức thanh toán trước '
                .$booking->expiresAt()->format('H:i d/m/Y').'.');
    }

    // Trang thanh toán của một đơn
    public function payment(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        if ($expired = $this->releaseIfExpired($booking)) {
            return $expired;
        }
        $booking->load('showtime.movie', 'seats', 'paymentEvents');

        return view('bookings.payment', [
            'booking' => $booking,
            'bank' => config('cinema.bank'),
            'deadline' => $booking->showtime_start_snapshot->copy()->subMinutes(config('cinema.counter_deadline_minutes')),
        ]);
    }

    // Chọn phương thức thanh toán: transfer | counter
    public function pay(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        abort_if($booking->isPaid() || $booking->isCancelled(), 403, 'Đơn này không còn chờ thanh toán.');
        if ($expired = $this->releaseIfExpired($booking)) {
            return $expired;
        }

        $data = $request->validate([
            'payment_method' => 'required|in:transfer,counter',
        ], [
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in' => 'Phương thức thanh toán không hợp lệ.',
        ]);
        $booking->update($data);

        return redirect()->route('bookings.payment', $booking)->with('success', 'Đã lưu phương thức thanh toán.');
    }

    public function destroy(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        abort_if($booking->isPaid(), 403, 'Vé đã thanh toán, vui lòng liên hệ quầy để được hỗ trợ hủy.');
        abort_if($booking->isCancelled(), 403, 'Vé này đã được hủy.');
        abort_if($booking->showtime_start_snapshot->isPast(), 403, 'Không thể hủy vé của suất đã chiếu.');
        abort_unless($booking->cancel(), 409, 'Không thể hủy vé này.');

        return back()->with('success', 'Đã hủy vé.');
    }

    // Đơn quá hạn giữ ghế: đánh dấu hủy và trả quyền giữ ghế, vẫn giữ lại vé.
    private function releaseIfExpired(Booking $booking): ?RedirectResponse
    {
        if (! $booking->isExpired()) {
            return null;
        }

        $booking->cancel();

        return redirect()->route('bookings.index')
            ->withErrors(['booking' => 'Đơn #'.$booking->id.' đã quá hạn giữ ghế nên bị hủy. Vui lòng đặt lại.']);
    }
}
