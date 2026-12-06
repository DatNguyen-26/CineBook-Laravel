<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingPromotionController extends Controller
{
    // Áp mã giảm giá vào đơn CHƯA THANH TOÁN của chính mình
    public function apply(Request $request, Booking $booking)
    {
        $this->authorizeBooking($booking);

        $request->validate(['code' => 'required|string|max:30'], ['code.required' => 'Vui lòng nhập mã khuyến mãi.']);
        $code = strtoupper(trim($request->input('code')));

        // Trả lại lượt dùng mã của các đơn đã hết hạn giữ ghế
        Booking::releaseExpired();
        if (! Booking::whereKey($booking->id)->whereNull('cancelled_at')->exists()) {
            return redirect()->route('bookings.index')
                ->withErrors(['booking' => 'Đơn #'.$booking->id.' đã quá hạn giữ ghế nên bị hủy. Vui lòng đặt lại.']);
        }

        // Khóa dòng mã khuyến mãi để 2 người không cùng lấy lượt cuối cùng
        $result = DB::transaction(function () use ($request, $booking, $code) {
            $promotion = Promotion::where('code', $code)->lockForUpdate()->first();
            if (! $promotion) {
                return ['error' => 'Mã khuyến mãi không tồn tại.'];
            }

            $booking->refresh();
            // Giá gốc = giá đang tính + phần đã giảm trước đó (cho phép đổi sang mã khác)
            $base = (int) $booking->total_price + (int) $booking->discount_amount;

            if ($error = $promotion->errorFor($request->user(), $base, $booking->id)) {
                return ['error' => $error];
            }

            $discount = $promotion->discountFor($base);
            $booking->forceFill([
                'promotion_id' => $promotion->id,
                'discount_amount' => $discount,
                'total_price' => $base - $discount,
            ])->save();

            return ['promotion' => $promotion, 'discount' => $discount];
        });

        if (isset($result['error'])) {
            return back()->withInput()->withErrors(['code' => $result['error']]);
        }

        return redirect()->route('bookings.payment', $booking)
            ->with('success', 'Đã áp mã '.$result['promotion']->code.', giảm '.number_format($result['discount']).'đ.');
    }

    // Gỡ mã, trả lại giá gốc
    public function remove(Booking $booking)
    {
        $this->authorizeBooking($booking);

        $booking->forceFill([
            'total_price' => (int) $booking->total_price + (int) $booking->discount_amount,
            'promotion_id' => null,
            'discount_amount' => 0,
        ])->save();

        return redirect()->route('bookings.payment', $booking)->with('success', 'Đã gỡ mã khuyến mãi.');
    }

    private function authorizeBooking(Booking $booking): void
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        abort_if($booking->isPaid(), 403, 'Đơn này đã thanh toán, không thể đổi mã khuyến mãi.');
        abort_if($booking->isCancelled(), 403, 'Đơn này đã hủy, không thể đổi mã khuyến mãi.');
    }
}
