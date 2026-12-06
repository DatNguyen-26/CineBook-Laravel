@extends('layouts.site')
@section('title', $movie->title)
@section('content')
<div class="row g-4">
    <div class="col-md-3"><img src="{{ $movie->poster_url }}" class="w-100 rounded poster" alt="{{ $movie->title }}"></div>
    <div class="col-md-9">
        <h2>{{ $movie->title }}</h2>
        <p>
            <span class="badge text-bg-secondary">{{ $movie->genre->name }}</span> · {{ $movie->duration }} phút
            @if($movie->release_date) · Khởi chiếu {{ $movie->release_date->format('d/m/Y') }} @endif
            @if($reviewCount) · <span class="text-warning">★ {{ number_format($avg, 1) }}</span> ({{ $reviewCount }} đánh giá) @endif
        </p>
        <p>{{ $movie->description }}</p>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 mb-2">
            <h5 class="mb-0">Suất chiếu tại <span class="text-danger"><i class="bi bi-geo-alt-fill"></i> {{ $city?->name ?? 'chưa chọn khu vực' }}</span></h5>
            <div class="d-flex flex-wrap gap-1">
                <a href="{{ route('movies.show', $movie) }}" class="btn btn-sm {{ $brand ? 'btn-outline-secondary' : 'btn-dark' }}">Tất cả</a>
                @foreach(\App\Models\Cinema::BRANDS as $key => $b)
                    @if(in_array($key, $brandsInCity))
                        <a href="{{ route('movies.show', [$movie, 'brand' => $key]) }}" class="btn btn-sm text-white"
                           style="background:{{ $b['color'] }};{{ $brand === $key ? 'box-shadow:0 0 0 3px rgba(0,0,0,.25)' : 'opacity:.75' }}">{{ $b['name'] }}</a>
                    @endif
                @endforeach
            </div>
        </div>

        @forelse($cinemaGroups as $group)
            @php($cinema = $group['cinema'])
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                        <div>
                            <span class="badge" style="background:{{ $cinema->brand_color }}">{{ $cinema->brand_name }}</span>
                            <strong class="ms-1">{{ $cinema->name }}</strong>
                            <div class="small text-muted"><i class="bi bi-geo-alt"></i> {{ $cinema->address }}</div>
                        </div>
                        <div class="text-nowrap">
                            <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="collapse" data-bs-target="#map{{ $cinema->id }}"
                                    data-map="{{ $cinema->map_embed_url }}"><i class="bi bi-map"></i> Bản đồ</button>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ $cinema->directions_url }}" target="_blank" rel="noopener">Chỉ đường</a>
                        </div>
                    </div>
                    <div class="collapse mt-3" id="map{{ $cinema->id }}">
                        <div class="ratio ratio-21x9"><iframe class="rounded border map-frame" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Bản đồ {{ $cinema->name }}"></iframe></div>
                    </div>
                    @foreach($group['days'] as $date => $slots)
                        @php($d = \Carbon\Carbon::parse($date))
                        <div class="mt-3">
                            <div class="small fw-semibold mb-1">{{ $d->isToday() ? 'Hôm nay' : ($d->isTomorrow() ? 'Ngày mai' : $d->locale('vi')->translatedFormat('l')) }}, {{ $d->format('d/m') }}</div>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($slots as $s)
                                    <a class="btn btn-sm btn-outline-danger" href="{{ route('bookings.create', $s) }}" title="{{ $s->room->name }} · {{ number_format($s->price) }}đ">
                                        <strong>{{ $s->start_time->format('H:i') }}</strong>
                                        <span class="small">· {{ $s->room->name }} · {{ number_format($s->price) }}đ</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="alert alert-secondary mb-2">
                Chưa có suất chiếu {{ $brand ? 'của cụm rạp này ' : '' }}tại {{ $city?->name ?? 'khu vực này' }}.
            </div>
            @if($otherCities->isNotEmpty())
                <div class="small">Phim đang có suất chiếu ở:
                    @foreach($otherCities as $oc)
                        <a class="btn btn-sm btn-light" href="{{ route('city.select', $oc) }}">{{ $oc->name }}</a>
                    @endforeach
                </div>
            @endif
        @endforelse
        <script>
            // Chỉ tải bản đồ khi người dùng mở ra
            document.querySelectorAll('[data-map]').forEach(btn => btn.addEventListener('click', () => {
                const frame = document.querySelector(btn.dataset.bsTarget + ' .map-frame');
                if (!frame.src) frame.src = btn.dataset.map;
            }));
        </script>

        <h5 class="mt-5">Đánh giá của khán giả</h5>
        @auth
            @if($canReview)
                <form method="POST" action="{{ route('reviews.store', $movie) }}" class="card card-body mb-3">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-3">
                            <select name="rating" class="form-select">
                                @foreach([5 => '5 sao - Tuyệt vời', 4 => '4 sao - Hay', 3 => '3 sao - Bình thường', 2 => '2 sao - Tệ', 1 => '1 sao - Rất tệ'] as $v => $label)
                                    <option value="{{ $v }}" @selected(old('rating', $myReview?->rating) == $v)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-7"><input name="comment" maxlength="1000" class="form-control" placeholder="Cảm nhận của bạn về phim..." value="{{ old('comment', $myReview?->comment) }}"></div>
                        <div class="col-md-2"><button class="btn btn-danger w-100">{{ $myReview ? 'Cập nhật' : 'Gửi' }}</button></div>
                    </div>
                </form>
            @else
                <p class="text-muted small">Chỉ khách đã thanh toán vé phim này mới có thể đánh giá.</p>
            @endif
        @else
            <p class="text-muted small"><a href="{{ route('login') }}">Đăng nhập</a> để đánh giá phim.</p>
        @endauth

        @forelse($reviews as $r)
            <div class="card card-body mb-2">
                <div class="d-flex justify-content-between">
                    <div>
                        <strong>{{ $r->user->name }}</strong>
                        <span class="text-warning ms-2">{{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }}</span>
                    </div>
                    <small class="text-muted">{{ $r->created_at->format('d/m/Y') }}</small>
                </div>
                @if($r->comment)<div class="mt-1">{{ $r->comment }}</div>@endif
                @auth
                    @if($r->user_id === auth()->id())
                        <form method="POST" action="{{ route('reviews.destroy', $r) }}" class="mt-2" onsubmit="return confirm('Xóa đánh giá của bạn?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Xóa đánh giá của tôi</button>
                        </form>
                    @endif
                @endauth
            </div>
        @empty
            <p class="text-muted">Chưa có đánh giá nào.</p>
        @endforelse
    </div>
</div>
@endsection
