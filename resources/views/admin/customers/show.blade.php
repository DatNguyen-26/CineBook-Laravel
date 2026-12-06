@extends('layouts.site')
@section('title', 'Khách hàng: '.$customer->name)
@section('content')
@include('admin._nav')
<h4>{{ $customer->name }}</h4>
<p class="text-muted">{{ $customer->email }} · Đăng ký ngày {{ $customer->created_at->format('d/m/Y') }}
    · {{ $bookings->count() }} đơn · Đã thanh toán {{ number_format($bookings->where('payment_status', 'paid')->sum('total_price')) }}đ</p>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Mã</th><th>Phim</th><th>Suất chiếu</th><th>Ghế</th><th>Tổng tiền</th><th>Thanh toán</th><th></th></tr></thead>
    <tbody>
    @forelse($bookings as $b)
        <tr>
            <td>#{{ $b->id }}</td>
            <td>{{ $b->movie_title_snapshot }}</td>
            <td>{{ $b->showtime_start_snapshot->format('d/m/Y H:i') }} · {{ $b->cinema_name_snapshot }} · {{ $b->room_name_snapshot }}</td>
            <td>{{ $b->seats->pluck('seat_code')->join(', ') }}</td>
            <td>{{ number_format($b->total_price) }}đ</td>
            <td>@include('partials.payment_badge', ['booking' => $b])</td>
            <td><a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Khách hàng chưa đặt vé nào.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<a href="{{ route('admin.customers.index') }}" class="btn btn-light">Quay lại</a>
@endsection
