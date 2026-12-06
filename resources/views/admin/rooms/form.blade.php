@extends('layouts.site')
@section('title', $room->exists ? 'Sửa phòng chiếu' : 'Thêm phòng chiếu')
@section('content')
<h4 class="mb-3">{{ $room->exists ? 'Sửa phòng chiếu' : 'Thêm phòng chiếu' }}</h4>
<form method="POST" class="card card-body" style="max-width:520px"
      action="{{ $room->exists ? route('admin.rooms.update', $room) : route('admin.rooms.store') }}">
    @csrf
    @if($room->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Thuộc rạp</label>
        <select name="cinema_id" class="form-select">
            <option value="">-- Chọn rạp --</option>
            @foreach($cinemas as $c)
                <option value="{{ $c->id }}" @selected(old('cinema_id', $room->cinema_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @if($cinemas->isEmpty())<small class="text-danger">Chưa có rạp, hãy thêm ở mục Quản lý rạp.</small>@endif
    </div>
    <div class="mb-3"><label class="form-label">Tên phòng</label>
        <input name="name" class="form-control" value="{{ old('name', $room->name) }}" placeholder="VD: Phòng 1"></div>
    <div class="row">
        <div class="col-6 mb-3"><label class="form-label">Số hàng ghế (1-10)</label>
            <input type="number" name="seat_rows" min="1" max="10" class="form-control" value="{{ old('seat_rows', $room->seat_rows) }}"></div>
        <div class="col-6 mb-3"><label class="form-label">Số ghế mỗi hàng (1-20)</label>
            <input type="number" name="seats_per_row" min="1" max="20" class="form-control" value="{{ old('seats_per_row', $room->seats_per_row) }}"></div>
    </div>
    <p class="text-muted small">Hàng ghế đặt tên A, B, C... Ví dụ 5 hàng × 8 ghế là A1 đến E8 (40 ghế).</p>
    <div><button class="btn btn-primary">Lưu</button> <a href="{{ route('admin.rooms.index') }}" class="btn btn-light">Quay lại</a></div>
</form>
@endsection
