<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::with('user', 'movie')
            ->when($request->q, function ($query, $s) {
                $query->where(function ($w) use ($s) {
                    $w->where('comment', 'like', "%{$s}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%"))
                      ->orWhereHas('movie', fn ($m) => $m->where('title', 'like', "%{$s}%"));
                });
            })
            ->when($request->rating, fn ($q, $r) => $q->where('rating', $r))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $stats = ['count' => Review::count(), 'avg' => round((float) Review::avg('rating'), 1)];

        return view('admin.reviews.index', compact('reviews', 'stats'));
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Đã xóa đánh giá.');
    }
}
