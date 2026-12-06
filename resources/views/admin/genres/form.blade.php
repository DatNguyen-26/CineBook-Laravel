@extends('layouts.site')
@section('title', $genre->exists ? 'Sửa thể loại' : 'Thêm thể loại')
@section('content')
@include('admin._nav')
<h4>{{ $genre->exists ? 'Sửa thể loại' : 'Thêm thể loại' }}</h4>
<form method="POST" class="card card-body" style="max-width:500px"
      action="{{ $genre->exists ? route('admin.genres.update', $genre) : route('admin.genres.store') }}">
    @csrf
    @if($genre->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Tên thể loại</label>
        <input name="name" class="form-control" value="{{ old('name', $genre->name) }}" autofocus>
    </div>
    <div>
        <button class="btn btn-primary">Lưu</button>
        <a href="{{ route('admin.genres.index') }}" class="btn btn-light">Quay lại</a>
    </div>
</form>
@endsection
