@extends('layouts.site')
@section('title', 'Quản lý suất chiếu')
@section('content')
@include('admin._nav')
<div class="d-flex justify-content-between mb-3">
    <h4 class="mb-0">Quản lý lịch chiếu</h4>
    <a href="{{ route('admin.showtimes.create') }}" class="btn btn-primary">+ Thêm suất chiếu</a>
</div>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Phim</th><th>Phòng</th><th>Giờ chiếu</th><th>Giá vé</th><th>Đã đặt</th><th></th></tr></thead>
    <tbody>
    @forelse($showtimes as $s)
        <tr>
            <td>{{ $s->id }}</td>
            <td>{{ $s->movie->title }}</td>
            <td>{{ $s->room }}</td>
            <td>{{ $s->start_time->format('d/m/Y H:i') }}</td>
            <td>{{ number_format($s->price) }}đ</td>
            <td>{{ $s->seats_count }}/{{ $s->room?->capacity ?? 0 }}</td>
            <td class="text-nowrap">
                <a href="{{ route('admin.showtimes.edit', $s) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                <form class="d-inline" method="POST" action="{{ route('admin.showtimes.destroy', $s) }}" onsubmit="return confirm('Xóa suất chiếu? Vé đã đặt cũng bị xóa.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Xóa</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Chưa có suất chiếu.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $showtimes->links('pagination::bootstrap-5') }}
@endsection
