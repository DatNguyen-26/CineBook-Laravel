@extends('layouts.site')
@section('title', 'Quản lý đơn đặt vé')
@section('content')
@include('admin._nav')

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card card-body"><small class="text-muted">Tổng số đơn</small><h3 class="mb-0">{{ $stats['bookings'] }}</h3></div></div>
    <div class="col-md-3"><div class="card card-body"><small class="text-muted">Tổng số vé (ghế)</small><h3 class="mb-0">{{ $stats['tickets'] }}</h3></div></div>
    <div class="col-md-3"><div class="card card-body"><small class="text-muted">Đơn chờ thanh toán</small><h3 class="mb-0 text-warning">{{ $stats['unpaid'] }}</h3></div></div>
    <div class="col-md-3"><div class="card card-body"><small class="text-muted">Doanh thu (đã thu)</small><h3 class="mb-0 text-success">{{ number_format($stats['revenue']) }}đ</h3></div></div>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo tên/email khách hoặc tên phim..."></div>
    <div class="col-md-2">
        <select name="payment" class="form-select">
            <option value="">Mọi thanh toán</option>
            <option value="paid" @selected(request('payment') === 'paid')>Đã thanh toán</option>
            <option value="unpaid" @selected(request('payment') === 'unpaid')>Chờ thanh toán</option>
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Tất cả suất chiếu</option>
            <option value="upcoming" @selected(request('status') === 'upcoming')>Sắp chiếu</option>
            <option value="past" @selected(request('status') === 'past')>Đã chiếu</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-dark w-100">Tìm kiếm</button></div>
</form>

<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Phim</th><th>Suất chiếu</th><th>Ghế</th><th>Tổng tiền</th><th>Thanh toán</th><th></th></tr></thead>
    <tbody>
    @forelse($bookings as $b)
        <tr>
            <td>#{{ $b->id }}</td>
            <td>{{ $b->customer_name_snapshot }}<br><small class="text-muted">{{ $b->customer_email_snapshot }}</small></td>
            <td>{{ $b->movie_title_snapshot }}</td>
            <td>{{ $b->showtime_start_snapshot->format('d/m/Y H:i') }}<br><small class="text-muted">{{ $b->cinema_name_snapshot }} · {{ $b->room_name_snapshot }}</small></td>
            <td>{{ $b->seats->pluck('seat_code')->join(', ') }}</td>
            <td>{{ number_format($b->total_price) }}đ</td>
            <td>@include('partials.payment_badge', ['booking' => $b])</td>
            <td class="text-nowrap">
                @if(!$b->isPaid() && !$b->isCancelled())
                    <form class="d-inline" method="POST" action="{{ route('admin.bookings.confirm', $b) }}" onsubmit="return confirm('Xác nhận đã nhận {{ number_format($b->total_price) }}đ cho đơn #{{ $b->id }}?')">
                        @csrf
                        <button class="btn btn-sm btn-success">Xác nhận thu</button>
                    </form>
                @endif
                <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a>
                @if(!$b->isPaid() && !$b->isCancelled())
                    <form class="d-inline" method="POST" action="{{ route('admin.bookings.destroy', $b) }}" onsubmit="return confirm('Hủy đơn #{{ $b->id }}? Ghế sẽ được trả lại.')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hủy</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted">Không có đơn đặt vé nào.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $bookings->links('pagination::bootstrap-5') }}
@endsection
