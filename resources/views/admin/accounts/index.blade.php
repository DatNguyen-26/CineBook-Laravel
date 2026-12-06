@extends('layouts.site')
@section('title', 'Quản lý tài khoản Admin')
@section('content')
<h4 class="mb-3">Quản lý tài khoản Admin</h4>
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo tên hoặc email...">
        <button class="btn btn-dark">Tìm</button>
    </form>
    <a href="{{ route('admin.accounts.create') }}" class="btn btn-primary">+ Thêm admin</a>
</div>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Họ tên</th><th>Email</th><th>Ngày tạo</th><th></th></tr></thead>
    <tbody>
    @forelse($accounts as $a)
        <tr>
            <td>{{ $a->id }}</td>
            <td>{{ $a->name }} @if($a->id === auth()->id()) <span class="badge text-bg-info">Bạn</span> @endif</td>
            <td>{{ $a->email }}</td>
            <td>{{ $a->created_at?->format('d/m/Y') }}</td>
            <td class="text-nowrap">
                <a href="{{ route('admin.accounts.edit', $a) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                @if($a->id !== auth()->id())
                    <form class="d-inline" method="POST" action="{{ route('admin.accounts.destroy', $a) }}" onsubmit="return confirm('Xóa tài khoản admin này?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Xóa</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Chưa có tài khoản admin.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $accounts->links('pagination::bootstrap-5') }}
@endsection
