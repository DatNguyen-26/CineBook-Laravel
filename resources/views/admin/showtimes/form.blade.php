@extends('layouts.site')
@section('title', $showtime->exists ? 'Sửa suất chiếu' : 'Thêm suất chiếu')
@section('content')
@include('admin._nav')
<h4 class="mb-3">{{ $showtime->exists ? 'Sửa suất chiếu' : 'Thêm suất chiếu' }}</h4>
<form method="POST" class="card card-body"
      action="{{ $showtime->exists ? route('admin.showtimes.update', $showtime) : route('admin.showtimes.store') }}">
    @csrf
    @if($showtime->exists) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Phim</label>
        <select name="movie_id" class="form-select">
            @foreach($movies as $m)
                <option value="{{ $m->id }}" @selected(old('movie_id', $showtime->movie_id) == $m->id)>{{ $m->title }} ({{ $m->duration }} phút)</option>
            @endforeach
        </select>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Rạp · Phòng chiếu</label>
            <select name="room_id" class="form-select">
                @foreach($rooms->groupBy(fn ($r) => $r->cinema?->name ?? 'Chưa gán rạp') as $cinemaName => $group)
                    <optgroup label="{{ $cinemaName }}">
                        @foreach($group as $r)
                            <option value="{{ $r->id }}" @selected(old('room_id', $showtime->room_id) == $r->id)>{{ $r->name }} ({{ $r->capacity }} ghế)</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            @if($rooms->isEmpty())<small class="text-danger">Chưa có phòng chiếu, hãy thêm ở mục Quản lý phòng chiếu.</small>@endif
        </div>
        <div class="col-md-4 mb-3"><label class="form-label">Giờ chiếu</label>
            <input type="datetime-local" name="start_time" class="form-control" value="{{ old('start_time', $showtime->start_time?->format('Y-m-d\TH:i')) }}"></div>
        <div class="col-md-4 mb-3"><label class="form-label">Giá vé (đ)</label>
            <input type="number" name="price" class="form-control" value="{{ old('price', $showtime->price) }}"></div>
    </div>
    <div><button class="btn btn-primary">Lưu</button> <a href="{{ route('admin.showtimes.index') }}" class="btn btn-light">Quay lại</a></div>
</form>
@endsection
