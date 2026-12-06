<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CinemaRequest;
use App\Models\Cinema;
use App\Models\City;
use Illuminate\Http\Request;

class CinemaController extends Controller
{
    public function index(Request $request)
    {
        $cinemas = Cinema::with('city')->withCount('rooms')
            ->when($request->q, fn ($q, $s) => $q->where(function ($w) use ($s) {
                $w->where('name', 'like', "%{$s}%")->orWhere('address', 'like', "%{$s}%");
            }))
            ->when($request->city, fn ($q, $c) => $q->where('city_id', $c))
            ->when($request->brand, fn ($q, $b) => $q->where('brand', $b))
            ->orderBy('city_id')->orderBy('brand')->orderBy('name')
            ->paginate(10)->withQueryString();

        return view('admin.cinemas.index', ['cinemas' => $cinemas, 'cities' => City::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.cinemas.form', ['cinema' => new Cinema(['brand' => 'CGV']), 'cities' => City::orderBy('name')->get()]);
    }

    public function store(CinemaRequest $request)
    {
        Cinema::create($request->validated());

        return redirect()->route('admin.cinemas.index')->with('success', 'Đã thêm rạp.');
    }

    public function edit(Cinema $cinema)
    {
        return view('admin.cinemas.form', ['cinema' => $cinema, 'cities' => City::orderBy('name')->get()]);
    }

    public function update(CinemaRequest $request, Cinema $cinema)
    {
        $cinema->update($request->validated());

        return redirect()->route('admin.cinemas.index')->with('success', 'Đã cập nhật rạp.');
    }

    public function destroy(Cinema $cinema)
    {
        if ($cinema->rooms()->exists()) {
            return back()->withErrors(['cinema' => 'Không thể xóa: rạp này còn phòng chiếu. Hãy xóa hoặc chuyển phòng sang rạp khác trước.']);
        }
        $cinema->delete();

        return back()->with('success', 'Đã xóa rạp.');
    }
}
