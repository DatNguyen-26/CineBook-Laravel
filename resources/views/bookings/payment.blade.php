@extends('layouts.site')
@section('title', 'Thanh toán đơn #'.$booking->id)
@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card card-body">
            <h5>Đơn đặt vé #{{ $booking->id }}</h5>
            <table class="table table-sm table-borderless mb-0">
                <tr><th style="width:35%">Phim</th><td>{{ $booking->movie_title_snapshot }}</td></tr>
                <tr><th>Suất chiếu</th><td>{{ $booking->showtime_start_snapshot->format('d/m/Y H:i') }} · {{ $booking->cinema_name_snapshot }} · {{ $booking->room_name_snapshot }}</td></tr>
                <tr><th>Ghế</th><td>{{ $booking->seats->pluck('seat_code')->join(', ') }}</td></tr>
                @if($booking->discount_amount > 0)
                    <tr><th>Giá gốc</th><td>{{ number_format($booking->total_price + $booking->discount_amount) }}đ</td></tr>
                    <tr><th>Giảm giá</th><td class="text-success">-{{ number_format($booking->discount_amount) }}đ</td></tr>
                @endif
                <tr><th>Tổng tiền</th><td><strong class="text-danger">{{ number_format($booking->total_price) }}đ</strong></td></tr>
                <tr><th>Trạng thái</th><td>@include('partials.payment_badge')</td></tr>
                @if(! $booking->isPaid() && $booking->expiresAt())
                    <tr><th>Giữ chỗ đến</th><td class="text-danger">{{ $booking->expiresAt()->format('H:i d/m/Y') }}</td></tr>
                @endif
            </table>
        </div>
    </div>

    @if($booking->paymentEvents->isNotEmpty())
        <div class="col-12">
            <div class="card card-body">
                <h6>Lịch sử giao dịch</h6>
                @foreach($booking->paymentEvents as $event)
                    <div>{{ $event->event_type === 'confirmed' ? 'Đã xác nhận thanh toán' : 'Đã thu hồi xác nhận' }}
                        · {{ number_format($event->amount) }}đ · {{ $event->recorded_at->format('d/m/Y H:i') }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="col-lg-7">
        @if($booking->isCancelled())
            <div class="alert alert-secondary">Đơn đã hủy lúc {{ $booking->cancelled_at->format('d/m/Y H:i') }}. Lịch sử vé và giao dịch vẫn được lưu.</div>
        @elseif($booking->isPaid())
            <div class="alert alert-success mb-0">
                Đơn đã được thanh toán lúc {{ $booking->paid_at?->format('d/m/Y H:i') }}
                ({{ $booking->method_label }}). Cảm ơn bạn, chúc bạn xem phim vui vẻ!
            </div>
        @else
            @include('bookings._promotion')

            <form method="POST" action="{{ route('bookings.pay', $booking) }}" class="card card-body mb-3">
                @csrf
                <h5>Chọn phương thức thanh toán</h5>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio" name="payment_method" id="m1" value="transfer"
                           @checked(old('payment_method', $booking->payment_method) === 'transfer')>
                    <label class="form-check-label" for="m1">
                        <strong>Chuyển khoản ngân hàng</strong><br>
                        <small class="text-muted">Quét mã QR hoặc chuyển khoản. Quản trị viên sẽ xác nhận khi nhận được tiền.</small>
                    </label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="payment_method" id="m2" value="counter"
                           @checked(old('payment_method', $booking->payment_method) === 'counter')>
                    <label class="form-check-label" for="m2">
                        <strong>Đặt vé trước, thanh toán tại quầy</strong><br>
                        <small class="text-muted">Giữ ghế và thanh toán trực tiếp tại quầy vé trước giờ chiếu.</small>
                    </label>
                </div>
                <div><button class="btn btn-danger">Xác nhận phương thức</button></div>
            </form>

            @if($booking->payment_method === 'transfer')
                <div class="card card-body">
                    <h5>Thông tin chuyển khoản</h5>
                    <div class="row align-items-center">
                        <div class="col-md-5 text-center mb-3">
                            <img class="img-fluid" alt="Mã QR chuyển khoản"
                                 src="https://img.vietqr.io/image/{{ $bank['id'] }}-{{ $bank['account_no'] }}-compact2.png?amount={{ $booking->total_price }}&addInfo={{ $booking->transfer_code }}&accountName={{ urlencode($bank['account_name']) }}">
                        </div>
                        <div class="col-md-7">
                            <table class="table table-sm table-borderless mb-2">
                                <tr><th>Ngân hàng</th><td>{{ $bank['name'] }}</td></tr>
                                <tr><th>Số tài khoản</th><td>{{ $bank['account_no'] }}</td></tr>
                                <tr><th>Chủ tài khoản</th><td>{{ $bank['account_name'] }}</td></tr>
                                <tr><th>Số tiền</th><td>{{ number_format($booking->total_price) }}đ</td></tr>
                                <tr><th>Nội dung</th><td><strong class="text-danger">{{ $booking->transfer_code }}</strong></td></tr>
                            </table>
                            <small class="text-muted">Vui lòng ghi đúng nội dung chuyển khoản để được xác nhận nhanh. Đơn sẽ chuyển sang "Đã thanh toán" sau khi quản trị viên kiểm tra.</small>
                        </div>
                    </div>
                </div>
            @elseif($booking->payment_method === 'counter')
                <div class="alert alert-info mb-0">
                    <strong>Thanh toán tại quầy:</strong> ghế của bạn đã được giữ. Vui lòng đến quầy vé,
                    báo mã đơn <strong>#{{ $booking->id }}</strong> và thanh toán
                    <strong>{{ number_format($booking->total_price) }}đ</strong> trước
                    <strong>{{ $deadline->format('H:i d/m/Y') }}</strong>
                    ({{ config('cinema.counter_deadline_minutes') }} phút trước giờ chiếu).
                </div>
            @endif
        @endif
        <div class="mt-3"><a href="{{ route('bookings.index') }}" class="btn btn-light">Về lịch sử đặt vé</a></div>
    </div>
</div>
@endsection
