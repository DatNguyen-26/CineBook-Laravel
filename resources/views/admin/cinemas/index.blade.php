@extends('layouts.site')
@section('title', 'Quản lý rạp')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="mb-0">Quản lý rạp chiếu</h4>
    <a href="{{ route('admin.cinemas.create') }}" class="btn btn-primary">+ Thêm rạp</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo tên hoặc địa chỉ..."></div>
    <div class="col-md-3">
        <select name="city" class="form-select">
            <option value="">Tất cả tỉnh/thành</option>
            @foreach($cities as $c)<option value="{{ $c->id }}" @selected(request('city') == $c->id)>{{ $c->name }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="brand" class="form-select">
            <option value="">Tất cả cụm rạp</option>
            @foreach(\App\Models\Cinema::BRANDS as $key => $b)<option value="{{ $key }}" @selected(request('brand') === $key)>{{ $b['name'] }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-dark w-100">Lọc</button></div>
</form>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Cụm rạp</th><th>Tên rạp</th><th>Tỉnh/thành</th><th>Địa chỉ</th><th>Phòng</th><th></th></tr></thead>
    <tbody>
    @forelse($cinemas as $c)
        <tr>
            <td>{{ $c->id }}</td>
            <td><span class="badge" style="background:{{ $c->brand_color }}">{{ $c->brand_name }}</span></td>
            <td>{{ $c->name }}</td>
            <td>{{ $c->city->name }}</td>
            <td style="max-width:280px" class="small">{{ $c->address }}</td>
            <td><a href="{{ route('admin.rooms.index', ['cinema' => $c->id]) }}">{{ $c->rooms_count }}</a></td>
            <td class="text-nowrap">
                <a href="{{ $c->map_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" title="Xem trên Google Maps"><i class="bi bi-geo-alt"></i></a>
                <a href="{{ route('admin.cinemas.edit', $c) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                <form class="d-inline" method="POST" action="{{ route('admin.cinemas.destroy', $c) }}" onsubmit="return confirm('Xóa rạp {{ $c->name }}?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Xóa</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Chưa có rạp nào.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $cinemas->links('pagination::bootstrap-5') }}
@endsection
