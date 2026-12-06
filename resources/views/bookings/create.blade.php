@extends('layouts.site')
@section('title', 'Chọn ghế')
@section('content')
<h4>{{ $showtime->movie->title }}</h4>
<p class="text-muted">
    {{ $showtime->start_time->format('d/m/Y H:i') }} · {{ $showtime->room }} ·
    <span id="price" data-price="{{ $showtime->price }}">{{ number_format($showtime->price) }}</span>đ/ghế
</p>
@if($showtime->room->cinema)
    <p class="small">
        <i class="bi bi-geo-alt-fill text-danger"></i> {{ $showtime->room->cinema->address }}
        <a href="{{ $showtime->room->cinema->directions_url }}" target="_blank" rel="noopener" class="ms-2">Chỉ đường trên Google Maps</a>
    </p>
@endif
<form method="POST" action="{{ route('bookings.store', $showtime) }}">
    @csrf
    <div class="screen mx-auto mb-1" style="max-width:420px"></div>
    <p class="text-center small text-muted">Màn hình</p>
    @foreach($showtime->room->rowLetters() as $row)
        <div class="d-flex justify-content-center gap-2 mb-2 flex-wrap">
            <span class="fw-bold align-self-center">{{ $row }}</span>
            @foreach(range(1, $showtime->room->seats_per_row) as $n)
                @php($code = $row.$n)
                @php($taken = in_array($code, $takenSeats))
                <input type="checkbox" class="btn-check seat-cb" name="seats[]" value="{{ $code }}" id="s{{ $code }}"
                       @disabled($taken) @checked(in_array($code, old('seats', [])))>
                <label class="btn btn-sm seat {{ $taken ? 'btn-secondary' : 'btn-outline-success' }}" for="s{{ $code }}">{{ $n }}</label>
            @endforeach
        </div>
    @endforeach
    <p class="text-center small mt-3">
        <span class="badge text-bg-success">Đang chọn</span> <span class="badge text-bg-secondary">Đã đặt</span>
    </p>
    <div class="text-center">
        Đã chọn: <b id="count">0</b> ghế · Tổng: <b id="total">0</b>đ
        <div class="mt-3"><button class="btn btn-danger px-5">Xác nhận đặt vé</button></div>
    </div>
</form>
<script>
    const price = +document.getElementById('price').dataset.price;
    const cbs = [...document.querySelectorAll('.seat-cb')];
    function update() {
        const n = cbs.filter(c => c.checked).length;
        document.getElementById('count').textContent = n;
        document.getElementById('total').textContent = (n * price).toLocaleString('vi-VN');
    }
    cbs.forEach(c => c.addEventListener('change', update)); update();
</script>
@endsection
