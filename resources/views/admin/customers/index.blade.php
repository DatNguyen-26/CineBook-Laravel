@extends('layouts.site')
@section('title', 'Quản lý khách hàng')
@section('content')
@include('admin._nav')
<form class="d-flex gap-2 mb-3" method="GET" style="max-width:500px">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo tên hoặc email...">
    <button class="btn btn-dark">Tìm</button>
</form>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Họ tên</th><th>Email</th><th>Ngày đăng ký</th><th>Số đơn</th><th>Đã thanh toán</th><th></th></tr></thead>
    <tbody>
    @forelse($customers as $c)
        <tr>
            <td>{{ $c->id }}</td>
            <td>{{ $c->name }}</td>
            <td>{{ $c->email }}</td>
            <td>{{ $c->created_at->format('d/m/Y') }}</td>
            <td>{{ $c->bookings_count }}</td>
            <td>{{ number_format($c->paid_sum ?? 0) }}đ</td>
            <td class="text-nowrap">
                <a href="{{ route('admin.customers.show', $c) }}" class="btn btn-sm btn-outline-primary">Chi tiết</a>
                <form class="d-inline" method="POST" action="{{ route('admin.customers.destroy', $c) }}" onsubmit="return confirm('Xóa khách hàng này?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Xóa</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Chưa có khách hàng nào.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $customers->links('pagination::bootstrap-5') }}
@endsection
