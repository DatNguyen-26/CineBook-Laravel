@extends('layouts.site')
@section('title', 'Hệ thống rạp')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i>Hệ thống rạp tại {{ $city?->name ?? '...' }}</h4>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-md-5">
        <select name="city" class="form-select" onchange="this.form.submit()">
            @foreach($cities as $c)<option value="{{ $c->id }}" @selected($city && $city->id === $c->id)>{{ $c->name }}</option>@endforeach
        </select>
    </div>
    <div class="col-md-7 d-flex flex-wrap gap-2 align-items-center">
        <a href="{{ route('cinemas.index') }}" class="btn btn-sm {{ $brand ? 'btn-outline-secondary' : 'btn-dark' }}">Tất cả</a>
        @foreach(\App\Models\Cinema::BRANDS as $key => $b)
            <a href="{{ route('cinemas.index', ['brand' => $key]) }}"
               class="btn btn-sm text-white" style="background:{{ $b['color'] }};{{ $brand === $key ? 'box-shadow:0 0 0 3px rgba(0,0,0,.25)' : 'opacity:.75' }}">{{ $b['name'] }}</a>
        @endforeach
    </div>
</form>

@if($cinemas->isEmpty())
    <div class="alert alert-info">Chưa có rạp nào{{ $brand ? ' của cụm rạp này' : '' }} tại khu vực này. Hãy chọn tỉnh/thành hoặc cụm rạp khác.</div>
@else
<div class="row g-3">
    <div class="col-lg-5">
        <div class="list-group" style="max-height:620px;overflow-y:auto">
            @foreach($cinemas as $c)
                <div class="list-group-item cinema-item" data-embed="{{ $c->map_embed_url }}" data-dir="{{ $c->directions_url }}" data-name="{{ $c->name }}">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <span class="badge" style="background:{{ $c->brand_color }}">{{ $c->brand_name }}</span>
                            <strong class="ms-1">{{ $c->name }}</strong>
                            <div class="small text-muted mt-1"><i class="bi bi-geo-alt"></i> {{ $c->address }}</div>
                            @if($c->phone)<div class="small text-muted"><i class="bi bi-telephone"></i> {{ $c->phone }}</div>@endif
                        </div>
                        <div class="text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-danger show-map">Bản đồ</button>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ $c->directions_url }}" target="_blank" rel="noopener">Chỉ đường</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card" style="position:sticky;top:12px">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span id="mapTitle" class="fw-semibold"></span>
                <a id="mapDir" href="#" target="_blank" rel="noopener" class="btn btn-sm btn-danger"><i class="bi bi-signpost-2"></i> Chỉ đường trên Google Maps</a>
            </div>
            <div class="ratio" style="--bs-aspect-ratio:70%">
                <iframe id="mapFrame" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Bản đồ rạp" allowfullscreen></iframe>
            </div>
        </div>
    </div>
</div>
<script>
    const items = [...document.querySelectorAll('.cinema-item')];
    function showMap(item) {
        items.forEach(i => i.classList.remove('active'));
        item.classList.add('active');
        document.getElementById('mapFrame').src = item.dataset.embed;
        document.getElementById('mapTitle').textContent = item.dataset.name;
        document.getElementById('mapDir').href = item.dataset.dir;
    }
    items.forEach(i => i.querySelector('.show-map').addEventListener('click', () => showMap(i)));
    showMap(items[0]);
</script>
@endif
@endsection
