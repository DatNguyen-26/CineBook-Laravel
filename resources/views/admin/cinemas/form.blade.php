@extends('layouts.site')
@section('title', $cinema->exists ? 'Sửa rạp' : 'Thêm rạp')
@section('content')
<h4 class="mb-3">{{ $cinema->exists ? 'Sửa rạp chiếu' : 'Thêm rạp chiếu' }}</h4>
<form method="POST" class="card card-body" style="max-width:720px"
      action="{{ $cinema->exists ? route('admin.cinemas.update', $cinema) : route('admin.cinemas.store') }}">
    @csrf
    @if($cinema->exists) @method('PUT') @endif
    <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Cụm rạp</label>
            <select name="brand" class="form-select">
                @foreach(\App\Models\Cinema::BRANDS as $key => $b)
                    <option value="{{ $key }}" @selected(old('brand', $cinema->brand) === $key)>{{ $b['name'] }}</option>
                @endforeach
            </select></div>
        <div class="col-md-8 mb-3"><label class="form-label">Tên rạp</label>
            <input name="name" class="form-control" maxlength="120" value="{{ old('name', $cinema->name) }}" placeholder="VD: CGV Vincom Bà Triệu" autofocus></div>
    </div>
    <div class="mb-3"><label class="form-label">Tỉnh/thành phố</label>
        <select name="city_id" class="form-select">
            <option value="">-- Chọn tỉnh/thành --</option>
            @foreach($cities as $c)
                <option value="{{ $c->id }}" @selected(old('city_id', $cinema->city_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select></div>
    <div class="mb-3"><label class="form-label">Địa chỉ</label>
        <input name="address" class="form-control" maxlength="255" value="{{ old('address', $cinema->address) }}" placeholder="Số nhà, đường, phường/xã, quận/huyện"></div>
    <div class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Vĩ độ (không bắt buộc)</label>
            <input name="latitude" class="form-control" value="{{ old('latitude', $cinema->latitude) }}" placeholder="21.0119100"></div>
        <div class="col-md-4 mb-3"><label class="form-label">Kinh độ (không bắt buộc)</label>
            <input name="longitude" class="form-control" value="{{ old('longitude', $cinema->longitude) }}" placeholder="105.7752600"></div>
        <div class="col-md-4 mb-3"><label class="form-label">Điện thoại</label>
            <input name="phone" class="form-control" maxlength="30" value="{{ old('phone', $cinema->phone) }}"></div>
    </div>
    <p class="text-muted small">
        Bản đồ tìm theo <b>tên rạp + địa chỉ</b>. Muốn chính xác hơn, mở Google Maps, nhấp chuột phải vào vị trí rạp
        và bấm vào dòng tọa độ (vĩ độ, kinh độ) để sao chép rồi dán vào hai ô trên.
    </p>
    @if($cinema->exists)
        <div class="mb-3 ratio ratio-21x9"><iframe src="{{ $cinema->map_embed_url }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="rounded border"></iframe></div>
    @endif
    <div><button class="btn btn-primary">Lưu</button> <a href="{{ route('admin.cinemas.index') }}" class="btn btn-light">Quay lại</a></div>
</form>
@endsection
