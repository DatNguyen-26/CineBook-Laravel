@if($booking->isCancelled())
    <span class="badge text-bg-secondary">Đã hủy</span>
@elseif($booking->isPaid())
    <span class="badge text-bg-success">Đã thanh toán</span>
@elseif($booking->payment_method)
    <span class="badge text-bg-warning">Chờ thanh toán · {{ $booking->method_label }}</span>
@else
    <span class="badge text-bg-secondary">Chưa chọn phương thức</span>
@endif
