{{-- Nút "Quay lại": về đúng trang trước đó (lịch sử trình duyệt), không có thì về trang cha. Xem App\Support\BackLink --}}
@php($back = \App\Support\BackLink::resolve())
@if($back)
    <a href="{{ $back['url'] }}" class="btn btn-sm btn-outline-secondary mb-3" data-back-link data-strict="{{ $back['strict'] ? '1' : '0' }}">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
@endif
