@extends('layouts.site')
@section('title', 'Quản lý đánh giá')
@section('content')
<h4 class="mb-3">Quản lý đánh giá</h4>
<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="card card-body"><small class="text-muted">Tổng số đánh giá</small><h3 class="mb-0">{{ $stats['count'] }}</h3></div></div>
    <div class="col-md-3"><div class="card card-body"><small class="text-muted">Điểm trung bình</small><h3 class="mb-0 text-warning">★ {{ $stats['avg'] }}</h3></div></div>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo nội dung, tên khách hoặc tên phim..."></div>
    <div class="col-md-3">
        <select name="rating" class="form-select">
            <option value="">Tất cả số sao</option>
            @foreach([5, 4, 3, 2, 1] as $s)<option value="{{ $s }}" @selected(request('rating') == $s)>{{ $s }} sao</option>@endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-dark w-100">Lọc</button></div>
</form>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Phim</th><th>Khách hàng</th><th>Số sao</th><th>Nội dung</th><th>Ngày</th><th></th></tr></thead>
    <tbody>
    @forelse($reviews as $r)
        <tr>
            <td>{{ $r->id }}</td>
            <td>{{ $r->movie->title }}</td>
            <td>{{ $r->user->name }}</td>
            <td class="text-warning text-nowrap">{{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }}</td>
            <td style="max-width:320px">{{ \Illuminate\Support\Str::limit($r->comment, 100) }}</td>
            <td>{{ $r->created_at->format('d/m/Y') }}</td>
            <td>
                <form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" onsubmit="return confirm('Xóa đánh giá này?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Xóa</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Chưa có đánh giá nào.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $reviews->links('pagination::bootstrap-5') }}
@endsection
