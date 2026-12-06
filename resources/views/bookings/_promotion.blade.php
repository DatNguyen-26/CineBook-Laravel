{{-- Khung nhập mã khuyến mãi: đặt trong trang thanh toán bằng @include('bookings._promotion') --}}
@php($applied = $booking->promotion_id ? \App\Models\Promotion::find($booking->promotion_id) : null)
<div class="card card-body mb-3">
    <h6 class="mb-2"><i class="bi bi-tags me-1"></i>Mã khuyến mãi</h6>
    @if($applied)
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <span class="badge text-bg-success fs-6">{{ $applied->code }}</span>
                <span class="ms-2">Giảm <b>{{ number_format($booking->discount_amount) }}đ</b></span>
                <div class="small text-muted">Giá gốc: {{ number_format($booking->total_price + $booking->discount_amount) }}đ · Thanh toán: {{ number_format($booking->total_price) }}đ</div>
            </div>
            <form method="POST" action="{{ route('bookings.promotion.remove', $booking) }}">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Gỡ mã</button>
            </form>
        </div>
    @else
        <form method="POST" action="{{ route('bookings.promotion.apply', $booking) }}" class="d-flex gap-2">
            @csrf
            <input name="code" class="form-control text-uppercase" maxlength="30" placeholder="Nhập mã giảm giá" value="{{ old('code') }}">
            <button class="btn btn-dark text-nowrap">Áp dụng</button>
        </form>
    @endif
</div>
