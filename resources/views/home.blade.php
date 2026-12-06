@extends('layouts.site')
@section('content')
<form class="row g-2 mb-4" method="GET">
    <div class="col-md-6"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm phim theo tên..."></div>
    <div class="col-md-3">
        <select name="genre" class="form-select">
            <option value="">Tất cả thể loại</option>
            @foreach($genres as $g)<option value="{{ $g->id }}" @selected(request('genre') == $g->id)>{{ $g->name }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-3"><button class="btn btn-dark w-100">Tìm kiếm</button></div>
</form>
<div class="row row-cols-2 row-cols-md-4 g-3">
    @forelse($movies as $m)
        <div class="col">
            <div class="card h-100 shadow-sm">
                <img src="{{ $m->poster_url }}" class="card-img-top poster" alt="{{ $m->title }}">
                <div class="card-body">
                    <span class="badge text-bg-secondary mb-1">{{ $m->genre->name }}</span>
                    <h6 class="card-title">{{ $m->title }}</h6>
                    <small class="text-muted">{{ $m->duration }} phút</small>
                    @if($m->reviews_avg_rating)
                        <small class="text-warning ms-2">★ {{ number_format($m->reviews_avg_rating, 1) }}</small>
                    @endif
                </div>
                <a href="{{ route('movies.show', $m) }}" class="btn btn-danger rounded-0 rounded-bottom">Xem suất chiếu</a>
            </div>
        </div>
    @empty
        <p class="text-muted">Không tìm thấy phim phù hợp.</p>
    @endforelse
</div>
<div class="mt-4">{{ $movies->links('pagination::bootstrap-5') }}</div>
@endsection
