@extends('layouts.site')
@section('title', 'Chọn ghế')
@section('content')
<div class="row g-4 align-items-start mb-4">
    <div class="col-4 col-md-2">@include('partials.movie-poster', ['movie' => $showtime->movie, 'class' => 'rounded'])</div>
    <div class="col-8 col-md-10">
        <span class="eyebrow">Chọn chỗ ngồi</span>
        <h1 class="h3 mt-1">{{ $showtime->movie->title }}</h1>
        <div class="hero-meta mb-2">
            <span><i class="bi bi-calendar-event me-1"></i>{{ $showtime->start_time->format('d/m/Y · H:i') }}</span>
            <span><i class="bi bi-door-open me-1"></i>{{ $showtime->room->name }}</span>
            <span><i class="bi bi-ticket-perforated me-1"></i><span id="price" data-price="{{ $showtime->price }}">{{ number_format($showtime->price) }}</span>đ/ghế</span>
        </div>
        @if($showtime->room->cinema)
            <p class="small text-muted mb-0"><i class="bi bi-geo-alt-fill text-danger"></i> {{ $showtime->room->cinema->name }} · {{ $showtime->room->cinema->address }}
                <a href="{{ $showtime->room->cinema->directions_url }}" target="_blank" rel="noopener" class="ms-1">Chỉ đường</a>
            </p>
        @endif
    </div>
</div>
<form method="POST" action="{{ route('bookings.store', $showtime) }}" class="card card-body p-3 p-md-4">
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
    <div class="text-center border-top border-secondary border-opacity-25 pt-3 mt-3">
        Ghế đã chọn: <b id="selected-seats">Chưa chọn</b><br>
        <span class="text-muted">Số lượng:</span> <b id="count">0</b> <span class="text-muted">· Tổng tiền:</span> <b id="total" class="text-danger">0</b>đ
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
        document.getElementById('selected-seats').textContent = cbs.filter(c => c.checked).map(c => c.value).join(', ') || 'Chưa chọn';
    }
    cbs.forEach(c => c.addEventListener('change', update)); update();
</script>
@endsection
