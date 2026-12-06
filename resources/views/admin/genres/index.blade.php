@extends('layouts.site')
@section('title', 'Quản lý thể loại')
@section('content')
@include('admin._nav')
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm thể loại...">
        <button class="btn btn-dark">Tìm</button>
    </form>
    <a href="{{ route('admin.genres.create') }}" class="btn btn-primary">+ Thêm thể loại</a>
</div>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Tên thể loại</th><th>Số phim</th><th></th></tr></thead>
    <tbody>
    @forelse($genres as $g)
        <tr>
            <td>{{ $g->id }}</td>
            <td>{{ $g->name }}</td>
            <td>{{ $g->movies_count }}</td>
            <td class="text-nowrap">
                <a href="{{ route('admin.genres.edit', $g) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                <form class="d-inline" method="POST" action="{{ route('admin.genres.destroy', $g) }}" onsubmit="return confirm('Xóa thể loại này?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Xóa</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Chưa có thể loại.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $genres->links('pagination::bootstrap-5') }}
@endsection
