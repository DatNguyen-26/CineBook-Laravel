@extends('layouts.site')
@section('title', $movie->exists ? 'Sửa phim' : 'Thêm phim')
@section('content')
@include('admin._nav')
<h4>{{ $movie->exists ? 'Sửa phim' : 'Thêm phim' }}</h4>
<form method="POST" enctype="multipart/form-data" class="card card-body"
      action="{{ $movie->exists ? route('admin.movies.update', $movie) : route('admin.movies.store') }}">
    @csrf
    @if($movie->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Tên phim</label>
        <input name="title" class="form-control" value="{{ old('title', $movie->title) }}">
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Thể loại</label>
            <select name="genre_id" class="form-select">
                @foreach($genres as $g)
                    <option value="{{ $g->id }}" @selected(old('genre_id', $movie->genre_id) == $g->id)>{{ $g->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Thời lượng (phút)</label>
            <input type="number" name="duration" class="form-control" value="{{ old('duration', $movie->duration) }}">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Ngày khởi chiếu</label>
            <input type="date" name="release_date" class="form-control" value="{{ old('release_date', $movie->release_date?->format('Y-m-d')) }}">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" rows="4" class="form-control">{{ old('description', $movie->description) }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Poster</label>
        <input type="file" name="poster" class="form-control" accept="image/*" id="poster-input">
        <div class="form-text">Ảnh JPG, PNG hoặc WebP, dung lượng tối đa 2 MB.</div>
        @if($movie->poster_url)<img src="{{ $movie->poster_url }}" id="poster-preview" class="poster-preview mt-3" alt="Poster hiện tại">@else<img id="poster-preview" class="poster-preview mt-3 d-none" alt="Xem trước poster">@endif
    </div>
    <div><button class="btn btn-primary">Lưu</button> <a href="{{ route('admin.movies.index') }}" class="btn btn-light">Quay lại</a></div>
</form>
<script>
    document.getElementById('poster-input')?.addEventListener('change', function () {
        const preview = document.getElementById('poster-preview');
        const file = this.files?.[0];
        if (!file || !preview) return;
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    });
</script>
@endsection
