<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShowtimeRequest;
use App\Models\Movie;
use App\Models\Room;
use App\Models\Showtime;

class ShowtimeController extends Controller
{
    public function index()
    {
        $showtimes = Showtime::with('movie', 'room')->withCount('seats')->orderByDesc('start_time')->paginate(10);

        return view('admin.showtimes.index', compact('showtimes'));
    }

    public function create()
    {
        return view('admin.showtimes.form', [
            'showtime' => new Showtime,
            'movies' => Movie::orderBy('title')->get(),
            'rooms' => Room::orderBy('name')->get(),
        ]);
    }

    public function store(ShowtimeRequest $request)
    {
        Showtime::create($request->validated());

        return redirect()->route('admin.showtimes.index')->with('success', 'Đã thêm suất chiếu.');
    }

    public function edit(Showtime $showtime)
    {
        return view('admin.showtimes.form', [
            'showtime' => $showtime,
            'movies' => Movie::orderBy('title')->get(),
            'rooms' => Room::orderBy('name')->get(),
        ]);
    }

    public function update(ShowtimeRequest $request, Showtime $showtime)
    {
        $showtime->update($request->validated());

        return redirect()->route('admin.showtimes.index')->with('success', 'Đã cập nhật suất chiếu.');
    }

    public function destroy(Showtime $showtime)
    {
        if ($showtime->bookings()->exists()) {
            return back()->withErrors(['showtime' => 'Không thể xóa suất chiếu đã có lịch sử đặt vé.']);
        }

        $showtime->delete();

        return back()->with('success', 'Đã xóa suất chiếu.');
    }
}
