<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Movie;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Gửi hoặc cập nhật đánh giá của chính mình cho phim
    public function store(Request $request, Movie $movie)
    {
        $hasPaid = Booking::where('user_id', auth()->id())
            ->where('payment_status', 'paid')
            ->where('movie_id_snapshot', $movie->id)
            ->exists();

        if (! $hasPaid) {
            return back()->withErrors(['rating' => 'Chỉ khách đã thanh toán vé phim này mới được đánh giá.']);
        }

        $data = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string|max:1000',
        ], [
            'rating.required' => 'Vui lòng chọn số sao.',
            'rating.between' => 'Số sao phải từ 1 đến 5.',
            'comment.max' => 'Nhận xét tối đa 1000 ký tự.',
        ]);

        Review::updateOrCreate(
            ['user_id' => auth()->id(), 'movie_id' => $movie->id],
            $data
        );

        return redirect()->route('movies.show', $movie)->with('success', 'Cảm ơn bạn đã đánh giá phim!');
    }

    public function destroy(Review $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);
        $review->delete();

        return back()->with('success', 'Đã xóa đánh giá của bạn.');
    }
}
