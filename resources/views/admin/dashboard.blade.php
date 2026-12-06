@extends('layouts.site')
@section('title', 'Tổng quan')
@section('content')
<div class="mb-4"><span class="eyebrow">CineBook · Quản trị</span><h1 class="h3 mb-1">Tổng quan</h1><p class="text-muted mb-0">Tình hình hoạt động của hệ thống rạp.</p></div>

<div class="row row-cols-2 row-cols-xl-4 g-3 mb-4">
    <div class="col"><div class="card card-body h-100"><small class="text-muted">Doanh thu hôm nay</small><h4 class="mb-0 text-success">{{ number_format($stats['revenue_today']) }}đ</h4></div></div>
    <div class="col"><div class="card card-body h-100"><small class="text-muted">Doanh thu tháng này</small><h4 class="mb-0 text-success">{{ number_format($stats['revenue_month']) }}đ</h4></div></div>
    <div class="col"><div class="card card-body h-100"><small class="text-muted">Vé đã thanh toán</small><h4 class="mb-0">{{ number_format($stats['tickets_sold']) }}</h4></div></div>
    <div class="col"><div class="card card-body h-100"><small class="text-muted">Đơn đặt hôm nay</small><h4 class="mb-0">{{ $stats['bookings_today'] }}</h4></div></div>
    <div class="col">
        <a class="text-decoration-none text-reset" href="{{ route('admin.bookings.index', ['payment' => 'unpaid']) }}">
            <div class="card card-body h-100"><small class="text-muted">Đơn chờ thanh toán</small><h4 class="mb-0 text-warning">{{ $stats['unpaid'] }}</h4></div>
        </a>
    </div>
    <div class="col"><div class="card card-body h-100"><small class="text-muted">Phim</small><h4 class="mb-0">{{ $stats['movies'] }}</h4></div></div>
    <div class="col"><div class="card card-body h-100"><small class="text-muted">Suất chiếu sắp tới</small><h4 class="mb-0">{{ $stats['upcoming'] }}</h4></div></div>
    <div class="col"><div class="card card-body h-100"><small class="text-muted">Khách hàng</small><h4 class="mb-0">{{ $stats['customers'] }}</h4></div></div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between"><strong>Đơn đặt vé mới nhất</strong>
                <a href="{{ route('admin.bookings.index') }}">Xem tất cả</a></div>
            <div class="table-responsive">
            <table class="table table-sm mb-0 align-middle">
                <thead><tr><th>Mã</th><th>Khách</th><th>Phim</th><th>Tổng tiền</th><th>Thanh toán</th></tr></thead>
                <tbody>
                @forelse($latest as $b)
                    <tr>
                        <td><a href="{{ route('admin.bookings.show', $b) }}">#{{ $b->id }}</a></td>
                        <td>{{ $b->customer_name_snapshot }}</td>
                        <td>{{ $b->movie_title_snapshot }}</td>
                        <td>{{ number_format($b->total_price) }}đ</td>
                        <td>@include('partials.payment_badge', ['booking' => $b])</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Chưa có đơn nào.</td></tr>
                @endforelse
                </tbody>
            </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><strong>Top phim bán chạy</strong></div>
            <ul class="list-group list-group-flush">
                @forelse($topMovies as $i => $m)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $i + 1 }}. {{ $m->title }}</span><span class="badge text-bg-danger">{{ $m->tickets }} vé</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Chưa có dữ liệu.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
