@extends('layouts.site')
@section('title', 'Chi tiết đơn #'.$booking->id)
@section('content')
@include('admin._nav')
<h4>Đơn đặt vé #{{ $booking->id }}</h4>
<div class="card card-body mb-3" style="max-width:700px">
    <table class="table table-borderless mb-0">
        <tr><th style="width:35%">Khách hàng</th><td>{{ $booking->customer_name_snapshot }} ({{ $booking->customer_email_snapshot }})</td></tr>
        <tr><th>Phim</th><td>{{ $booking->movie_title_snapshot }}</td></tr>
        <tr><th>Rạp / phòng chiếu</th><td>{{ $booking->cinema_name_snapshot }} · {{ $booking->room_name_snapshot }}</td></tr>
        <tr><th>Giờ chiếu</th><td>{{ $booking->showtime_start_snapshot->format('d/m/Y H:i') }}</td></tr>
        <tr><th>Giá mỗi vé</th><td>{{ number_format($booking->ticket_price_snapshot) }}đ</td></tr>
        <tr>
            <th>Danh sách vé (ghế)</th>
            <td>@foreach($booking->seats as $seat)<span class="badge text-bg-success me-1">{{ $seat->seat_code }}</span>@endforeach
                <small class="text-muted">({{ $booking->seats->count() }} vé)</small></td>
        </tr>
        <tr><th>Tổng tiền</th><td><strong>{{ number_format($booking->total_price) }}đ</strong></td></tr>
        <tr><th>Thanh toán</th><td>@include('partials.payment_badge')</td></tr>
        <tr><th>Nội dung chuyển khoản</th><td><code>{{ $booking->transfer_code }}</code></td></tr>
        @if($booking->isPaid())
            <tr><th>Thu lúc</th><td>{{ $booking->paid_at?->format('d/m/Y H:i') }}</td></tr>
        @endif
        @if($booking->isCancelled())
            <tr><th>Đã hủy lúc</th><td>{{ $booking->cancelled_at->format('d/m/Y H:i') }}</td></tr>
        @endif
        <tr><th>Ngày đặt</th><td>{{ $booking->created_at->format('d/m/Y H:i') }}</td></tr>
        @foreach($booking->paymentEvents as $event)
            <tr><th>Thanh toán · {{ $event->event_type === 'confirmed' ? 'Xác nhận' : 'Thu hồi xác nhận' }}</th>
                <td>{{ number_format($event->amount) }}đ · {{ $event->recorded_at->format('d/m/Y H:i') }}@if($event->actor) · {{ $event->actor->name }}@endif</td></tr>
        @endforeach
    </table>
</div>
<a href="{{ route('admin.bookings.index') }}" class="btn btn-light">Quay lại</a>
@if($booking->isPaid())
    <form class="d-inline" method="POST" action="{{ route('admin.bookings.revoke', $booking) }}" onsubmit="return confirm('Hủy xác nhận thanh toán đơn này?')">
        @csrf <button class="btn btn-outline-warning">Hủy xác nhận thu</button>
    </form>
@elseif(!$booking->isCancelled())
    <form class="d-inline" method="POST" action="{{ route('admin.bookings.confirm', $booking) }}" onsubmit="return confirm('Xác nhận đã nhận tiền cho đơn này?')">
        @csrf <button class="btn btn-success">Xác nhận đã thu tiền</button>
    </form>
@endif
@if(!$booking->isPaid() && !$booking->isCancelled())
    <form class="d-inline" method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" onsubmit="return confirm('Hủy đơn này? Ghế sẽ được trả lại.')">
        @csrf @method('DELETE')
        <button class="btn btn-danger">Hủy đơn</button>
    </form>
@endif
@endsection
