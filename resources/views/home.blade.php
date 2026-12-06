@extends('layouts.site')
@section('title', 'Phim hay, vé nhanh')
@section('content')
<section class="hero-feature mb-4" aria-label="Phim nổi bật">
    @if($featuredMovie?->poster_url)
        <img class="hero-image" src="{{ $featuredMovie->poster_url }}" alt="" fetchpriority="high" onerror="this.hidden=true">
    @endif
    <div class="hero-content">
        <span class="hero-kicker"><i class="bi bi-stars"></i> Điện ảnh, theo cách của bạn</span>
        @if($featuredMovie)
            <h1 class="hero-title">{{ $featuredMovie->title }}</h1>
            <div class="hero-meta">
                @if($featuredMovie->genre)<span><i class="bi bi-film me-1"></i>{{ $featuredMovie->genre->name }}</span>@endif
                <span><i class="bi bi-clock me-1"></i>{{ $featuredMovie->duration }} phút</span>
                @if($featuredMovie->release_date)<span><i class="bi bi-calendar3 me-1"></i>{{ $featuredMovie->release_date->format('d/m/Y') }}</span>@endif
            </div>
            <p class="hero-copy">{{ $featuredMovie->description ?: 'Khám phá bộ phim, chọn suất chiếu phù hợp và đặt ghế yêu thích tại CineBook.' }}</p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-danger btn-lg" href="{{ route('movies.show', $featuredMovie) }}"><i class="bi bi-play-fill me-1"></i>Xem chi tiết</a>
                @if($featuredShowtime)
                    <a class="btn btn-outline-light btn-lg" href="{{ route('bookings.create', $featuredShowtime) }}"><i class="bi bi-ticket-perforated me-1"></i>Đặt vé ngay</a>
                @endif
            </div>
        @else
            <h1 class="hero-title">Rạp chiếu phim<br>trong tầm tay</h1>
            <p class="hero-copy">Tìm phim yêu thích, chọn suất chiếu và giữ chỗ dễ dàng cùng CineBook.</p>
            <a class="btn btn-danger btn-lg" href="#danh-sach-phim">Khám phá phim</a>
        @endif
    </div>
</section>

<div class="section-heading" id="danh-sach-phim">
    <div><span class="eyebrow">Chọn phim, chọn cảm xúc</span><h2>Khám phá phim</h2></div>
    <a class="btn btn-sm btn-outline-light" href="{{ route('cinemas.index') }}"><i class="bi bi-geo-alt me-1"></i>Tìm rạp gần bạn</a>
</div>
<form class="row g-2 mb-4" method="GET" action="{{ route('home') }}">
    <div class="col-12 col-md-6">
        <label for="movie-search" class="visually-hidden">Tìm phim</label>
        <input id="movie-search" name="q" value="{{ request('q') }}" class="form-control form-control-lg" placeholder="Tìm theo tên phim...">
    </div>
    <div class="col-8 col-md-3">
        <label for="genre-filter" class="visually-hidden">Lọc thể loại</label>
        <select id="genre-filter" name="genre" class="form-select form-select-lg">
            <option value="">Tất cả thể loại</option>
            @foreach($genres as $g)<option value="{{ $g->id }}" @selected(request('genre') == $g->id)>{{ $g->name }}</option>@endforeach
        </select>
    </div>
    <div class="col-8 col-md-2">
        <label for="period-filter" class="visually-hidden">Trạng thái phim</label>
        <select id="period-filter" name="period" class="form-select form-select-lg">
            <option value="">Mọi thời điểm</option>
            <option value="showing" @selected(request('period') === 'showing')>Đang chiếu</option>
            <option value="coming" @selected(request('period') === 'coming')>Sắp chiếu</option>
        </select>
    </div>
    <div class="col-4 col-md-1"><button class="btn btn-danger btn-lg w-100" aria-label="Tìm phim"><i class="bi bi-search"></i></button></div>
</form>

<div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-3">
    @forelse($movies as $m)
        <div class="col">
            <article class="movie-card">
                <a href="{{ route('movies.show', $m) }}" aria-label="Xem {{ $m->title }}">
                    @include('partials.movie-poster', ['movie' => $m])
                </a>
                <div class="movie-card-body">
                    <div class="d-flex justify-content-between gap-2 align-items-center mb-2">
                        <span class="badge text-bg-dark border border-secondary-subtle">{{ $m->genre->name }}</span>
                        @if($m->reviews_avg_rating)<span class="text-warning small"><i class="bi bi-star-fill"></i> {{ number_format($m->reviews_avg_rating, 1) }}</span>@endif
                    </div>
                    <a class="movie-card-title" href="{{ route('movies.show', $m) }}">{{ $m->title }}</a>
                    <div class="movie-card-meta mt-2"><i class="bi bi-clock me-1"></i>{{ $m->duration }} phút</div>
                    <a href="{{ route('movies.show', $m) }}" class="btn btn-sm btn-outline-danger w-100 mt-3">Xem suất chiếu</a>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12"><div class="cinema-strip text-center py-5"><i class="bi bi-film fs-1 text-danger"></i><h3 class="h5 mt-3">Chưa tìm thấy phim phù hợp</h3><p class="text-muted mb-0">Hãy thử từ khóa khác hoặc chọn thể loại khác.</p></div></div>
    @endforelse
</div>
<div class="mt-4">{{ $movies->links('pagination::bootstrap-5') }}</div>

<section class="cinema-strip mt-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div><span class="eyebrow">Gần bạn, đúng giờ</span><h2 class="h4 mb-1">Tìm suất chiếu tại hệ thống rạp</h2><p class="text-muted mb-0">Khám phá cụm rạp và lịch chiếu theo khu vực.</p></div>
    <a class="btn btn-danger" href="{{ route('cinemas.index') }}">Xem hệ thống rạp <i class="bi bi-arrow-right ms-1"></i></a>
</section>
@endsection
