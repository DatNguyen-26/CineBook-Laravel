@extends('layouts.site')
@section('title', 'Quản lý phòng chiếu')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="mb-0">Quản lý phòng chiếu</h4>
    <a href="{{ route('admin.rooms.create', ['cinema' => request('cinema')]) }}" class="btn btn-primary">+ Thêm phòng</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm tên phòng..."></div>
    <div class="col-md-5">
        <select name="cinema" class="form-select">
            <option value="">Tất cả rạp</option>
            @foreach($cinemas as $c)<option value="{{ $c->id }}" @selected(request('cinema') == $c->id)>{{ $c->name }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-dark w-100">Lọc</button></div>
</form>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Rạp</th><th>Tên phòng</th><th>Sơ đồ ghế</th><th>Sức chứa</th><th>Số suất chiếu</th><th></th></tr></thead>
    <tbody>
    @forelse($rooms as $r)
        <tr>
            <td>{{ $r->id }}</td>
            <td>@if($r->cinema)<span class="badge" style="background:{{ $r->cinema->brand_color }}">{{ $r->cinema->brand_name }}</span> {{ $r->cinema->name }}@else<span class="text-muted">Chưa gán rạp</span>@endif</td>
            <td>{{ $r->name }}</td>
            <td>{{ $r->seat_rows }} hàng × {{ $r->seats_per_row }} ghế</td>
            <td>{{ $r->capacity }} ghế</td>
            <td>{{ $r->showtimes_count }}</td>
            <td class="text-nowrap">
                <a href="{{ route('admin.rooms.edit', $r) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                <form class="d-inline" method="POST" action="{{ route('admin.rooms.destroy', $r) }}" onsubmit="return confirm('Xóa phòng chiếu này?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Xóa</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Chưa có phòng chiếu.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $rooms->links('pagination::bootstrap-5') }}
@endsection
