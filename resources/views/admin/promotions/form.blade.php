@extends('layouts.site')
@section('title', $promotion->exists ? 'Sửa mã khuyến mãi' : 'Thêm mã khuyến mãi')
@section('content')
<h4 class="mb-3">{{ $promotion->exists ? 'Sửa mã khuyến mãi' : 'Thêm mã khuyến mãi' }}</h4>
<form method="POST" class="card card-body" style="max-width:640px"
      action="{{ $promotion->exists ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}">
    @csrf
    @if($promotion->exists) @method('PUT') @endif
    @php($type = old('type', $promotion->type))
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Mã khuyến mãi</label>
            <input name="code" class="form-control text-uppercase" maxlength="30" value="{{ old('code', $promotion->code) }}" placeholder="VD: CINE10" autofocus></div>
        <div class="col-md-6 mb-3"><label class="form-label">Loại giảm giá</label>
            <select name="type" id="type" class="form-select">
                <option value="percent" @selected($type === 'percent')>Giảm theo phần trăm (%)</option>
                <option value="fixed" @selected($type === 'fixed')>Giảm số tiền cố định (đ)</option>
            </select></div>
    </div>
    <div class="mb-3"><label class="form-label">Mô tả</label>
        <input name="description" class="form-control" maxlength="255" value="{{ old('description', $promotion->description) }}"></div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label" id="valueLabel">Mức giảm</label>
            <input type="number" name="value" min="1" class="form-control" value="{{ old('value', $promotion->value) }}"></div>
        <div class="col-md-6 mb-3" id="maxBox"><label class="form-label">Giảm tối đa (đ, để trống = không giới hạn)</label>
            <input type="number" name="max_discount" min="1" class="form-control" value="{{ old('max_discount', $promotion->max_discount) }}"></div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Đơn tối thiểu (đ)</label>
            <input type="number" name="min_order" min="0" class="form-control" value="{{ old('min_order', $promotion->min_order) }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label">Tổng số lượt dùng (để trống = không giới hạn)</label>
            <input type="number" name="usage_limit" min="1" class="form-control" value="{{ old('usage_limit', $promotion->usage_limit) }}"></div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Từ ngày</label>
            <input type="date" name="starts_at" class="form-control" value="{{ old('starts_at', $promotion->starts_at?->toDateString()) }}"></div>
        <div class="col-md-6 mb-3"><label class="form-label">Đến hết ngày</label>
            <input type="date" name="ends_at" class="form-control" value="{{ old('ends_at', $promotion->ends_at?->toDateString()) }}"></div>
    </div>
    <div class="form-check form-switch mb-3">
        <input type="hidden" name="is_active" value="0">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $promotion->is_active ?? true))>
        <label class="form-check-label" for="is_active">Đang bật (khách có thể dùng)</label>
    </div>
    <p class="text-muted small">Mỗi tài khoản chỉ dùng được một mã 1 lần. Lượt dùng chỉ tính khi đơn đã thanh toán.</p>
    <div><button class="btn btn-primary">Lưu</button> <a href="{{ route('admin.promotions.index') }}" class="btn btn-light">Quay lại</a></div>
</form>
<script>
    const typeSel = document.getElementById('type');
    function syncType() {
        const pct = typeSel.value === 'percent';
        document.getElementById('maxBox').style.display = pct ? '' : 'none';
        document.getElementById('valueLabel').textContent = pct ? 'Mức giảm (%) (1-100)' : 'Số tiền giảm (đ)';
    }
    typeSel.addEventListener('change', syncType); syncType();
</script>
@endsection
