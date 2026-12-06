<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoomRequest;
use App\Models\Cinema;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::withCount('showtimes')
            ->when($request->q, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->cinema, fn ($q, $c) => $q->where('cinema_id', $c))
            ->orderBy('cinema_id')->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.rooms.index', ['rooms' => $rooms, 'cinemas' => Cinema::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.rooms.form', [
            'room' => new Room(['seat_rows' => 5, 'seats_per_row' => 8, 'cinema_id' => request('cinema')]),
            'cinemas' => Cinema::orderBy('name')->get(),
        ]);
    }

    public function store(RoomRequest $request)
    {
        Room::create($request->validated());

        return redirect()->route('admin.rooms.index')->with('success', 'Đã thêm phòng chiếu.');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.form', ['room' => $room, 'cinemas' => Cinema::orderBy('name')->get()]);
    }

    public function update(RoomRequest $request, Room $room)
    {
        $data = $request->validated();

        // Đổi sang rạp khác sẽ kéo theo các suất chiếu của phòng, nên chỉ cho đổi khi phòng chưa có suất
        if ((int) $data['cinema_id'] !== (int) $room->cinema_id && $room->showtimes()->exists()) {
            return back()->withInput()->withErrors(['cinema_id' => 'Không thể chuyển rạp: phòng này đang có suất chiếu.']);
        }

        $layoutChanged = (int) $data['seat_rows'] !== $room->seat_rows
            || (int) $data['seats_per_row'] !== $room->seats_per_row;

        // Không đổi sơ đồ ghế nếu phòng đã có vé đặt (sẽ làm sai mã ghế)
        if ($layoutChanged && $room->showtimes()->whereHas('seats')->exists()) {
            return back()->withInput()->withErrors(['seat_rows' => 'Không thể đổi sơ đồ ghế: phòng này đã có vé được đặt.']);
        }

        $room->update($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Đã cập nhật phòng chiếu.');
    }

    public function destroy(Room $room)
    {
        if ($room->showtimes()->exists()) {
            return back()->withErrors(['room' => 'Không thể xóa: phòng này đang có suất chiếu.']);
        }
        $room->delete();

        return back()->with('success', 'Đã xóa phòng chiếu.');
    }
}
