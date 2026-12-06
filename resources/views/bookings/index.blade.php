@extends('layouts.site')
@section('title', 'Vé của tôi')
@section('content')
<h4>Lịch sử đặt vé</h4>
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
            <td>
                @include('partials.payment_badge', ['booking' => $b])
                @if(! $b->isPaid() && $b->expiresAt())
                    <div class="small text-muted">Giữ chỗ đến {{ $b->expiresAt()->format('H:i d/m') }}</div>
                @endif
            </td>
            <td class="text-nowrap">
                <a href="{{ route('bookings.payment', $b) }}" class="btn btn-sm {{ $b->isPaid() ? 'btn-outline-secondary' : 'btn-success' }}">
                    {{ $b->isPaid() ? 'Chi tiết' : 'Thanh toán' }}
                </a>
                @if(!$b->isPaid() && !$b->isCancelled() && $b->showtime_start_snapshot->isFuture())
                    <form class="d-inline" method="POST" action="{{ route('bookings.destroy', $b) }}" onsubmit="return confirm('Hủy vé này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hủy</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Bạn chưa đặt vé nào.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $bookings->links('pagination::bootstrap-5') }}
@endsection
