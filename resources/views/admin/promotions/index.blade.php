@extends('layouts.site')
@section('title', 'Quản lý khuyến mãi')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4 class="mb-0">Quản lý khuyến mãi</h4>
    <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary">+ Thêm mã</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Tìm theo mã hoặc mô tả..."></div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Tất cả</option>
            <option value="active" @selected(request('status') === 'active')>Đang bật</option>
            <option value="off" @selected(request('status') === 'off')>Đang tắt</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-dark w-100">Lọc</button></div>
</form>
<div class="table-responsive">
<table class="table table-striped bg-white align-middle">
    <thead><tr><th>Mã</th><th>Mô tả</th><th>Mức giảm</th><th>Đơn tối thiểu</th><th>Thời gian</th><th>Đã dùng</th><th>Trạng thái</th><th></th></tr></thead>
    <tbody>
    @forelse($promotions as $p)
        @php([$label, $color] = $p->status())
        <tr>
            <td><code class="fs-6">{{ $p->code }}</code></td>
            <td style="max-width:240px">{{ $p->description }}</td>
            <td>{{ $p->value_label }}</td>
            <td>{{ $p->min_order ? number_format($p->min_order).'đ' : '—' }}</td>
            <td class="small text-nowrap">
                {{ $p->starts_at?->format('d/m/Y') ?? '—' }} → {{ $p->ends_at?->format('d/m/Y') ?? 'không hạn' }}
            </td>
            <td>{{ $p->used_count }}{{ $p->usage_limit ? ' / '.$p->usage_limit : '' }}</td>
            <td><span class="badge text-bg-{{ $color }}">{{ $label }}</span></td>
            <td class="text-nowrap">
                <a href="{{ route('admin.promotions.edit', $p) }}" class="btn btn-sm btn-outline-primary">Sửa</a>
                <form class="d-inline" method="POST" action="{{ route('admin.promotions.destroy', $p) }}" onsubmit="return confirm('Xóa mã {{ $p->code }}?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Xóa</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted">Chưa có mã khuyến mãi.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $promotions->links('pagination::bootstrap-5') }}
@endsection
