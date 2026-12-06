@extends('layouts.site')
@section('title', 'Quản lý phim')
@section('content')
@include('admin._nav')
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm tên phim...">
        <button class="btn btn-dark">Tìm</button>
    </form>
    <a href="{{ route('admin.movies.create') }}" class="btn btn-primary">+ Thêm phim</a>
</div>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>#</th><th>Poster</th><th>Tên phim</th><th>Thể loại</th><th>Thời lượng</th><th></th></tr></thead>
    <tbody>
    @forelse($movies as $m)
        <tr>
            <td>{{ $m->id }}</td>
            <td>
                @if($m->poster_url)
                    <img src="{{ $m->poster_url }}" width="48" height="68" class="rounded object-fit-cover" alt="Poster {{ $m->title }}" loading="lazy">
                @else
                    <span class="badge text-bg-secondary">Chưa có poster</span>
                @endif
            </td>
            <td>{{ $m->title }}</td>
            <td>{{ $m->genre->name }}</td>
            <td>{{ $m->duration }} phút</td>
            <td class="text-nowrap">
                <a href="{{ route('admin.movies.edit', $m) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                <form class="d-inline" method="POST" action="{{ route('admin.movies.destroy', $m) }}" onsubmit="return confirm('Xóa phim này?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Xóa</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Chưa có phim.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $movies->links('pagination::bootstrap-5') }}
@endsection
