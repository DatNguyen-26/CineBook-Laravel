@extends('layouts.site')
@section('title', 'Thống kê doanh thu')
@section('content')
<h4 class="mb-3">Thống kê doanh thu</h4>

<form class="row g-2 mb-4" method="GET">
    <div class="col-md-3"><label class="form-label small mb-0">Từ ngày</label>
        <input type="date" name="from" class="form-control" value="{{ $from->toDateString() }}"></div>
    <div class="col-md-3"><label class="form-label small mb-0">Đến ngày</label>
        <input type="date" name="to" class="form-control" value="{{ $to->toDateString() }}"></div>
    <div class="col-md-2 d-flex align-items-end"><button class="btn btn-dark w-100">Xem thống kê</button></div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card card-body"><small class="text-muted">Doanh thu</small><h3 class="mb-0 text-success">{{ number_format($summary['revenue']) }}đ</h3></div></div>
    <div class="col-md-4"><div class="card card-body"><small class="text-muted">Số đơn đã thanh toán</small><h3 class="mb-0">{{ $summary['orders'] }}</h3></div></div>
    <div class="col-md-4"><div class="card card-body"><small class="text-muted">Số vé đã bán</small><h3 class="mb-0">{{ $summary['tickets'] }}</h3></div></div>
</div>

<div class="card card-body mb-4">
    <h6>Doanh thu theo ngày</h6>
    <canvas id="revChart" height="90"></canvas>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card"><div class="card-header"><strong>Doanh thu theo phim</strong></div>
        <table class="table table-sm mb-0">
            <thead><tr><th>Phim</th><th class="text-end">Số đơn</th><th class="text-end">Doanh thu</th></tr></thead>
            <tbody>
            @forelse($byMovie as $m)
                <tr><td>{{ $m->title }}</td><td class="text-end">{{ $m->orders }}</td><td class="text-end">{{ number_format($m->revenue) }}đ</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">Chưa có dữ liệu trong khoảng này.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
    <div class="col-lg-6">
        <div class="card"><div class="card-header"><strong>Chi tiết theo ngày</strong></div>
        <table class="table table-sm mb-0">
            <thead><tr><th>Ngày</th><th class="text-end">Số đơn</th><th class="text-end">Doanh thu</th></tr></thead>
            <tbody>
            @forelse($daily as $d)
                <tr><td>{{ \Carbon\Carbon::parse($d->day)->format('d/m/Y') }}</td><td class="text-end">{{ $d->orders }}</td><td class="text-end">{{ number_format($d->revenue) }}đ</td></tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">Chưa có dữ liệu trong khoảng này.</td></tr>
            @endforelse
            </tbody>
        </table></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('revChart'), {
        type: 'bar',
        data: { labels: @json($labels), datasets: [{ label: 'Doanh thu (đ)', data: @json($values), backgroundColor: '#dc3545' }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });
</script>
@endsection
