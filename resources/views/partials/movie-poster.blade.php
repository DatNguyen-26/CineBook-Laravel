@php
    $genre = mb_strtolower($movie->genre?->name ?? '');
    $art = match (true) {
        str_contains($genre, 'hành động') => 'poster-art--action',
        str_contains($genre, 'tình cảm') => 'poster-art--romance',
        str_contains($genre, 'hoạt hình') => 'poster-art--animation',
        str_contains($genre, 'kinh dị') => 'poster-art--horror',
        default => 'poster-art--drama',
    };
    $icon = match (true) {
        str_contains($genre, 'hành động') => 'bi-lightning-charge-fill',
        str_contains($genre, 'tình cảm') => 'bi-heart-fill',
        str_contains($genre, 'hoạt hình') => 'bi-stars',
        str_contains($genre, 'kinh dị') => 'bi-moon-stars-fill',
        str_contains($genre, 'chiến tranh') => 'bi-shield-fill',
        default => 'bi-camera-reels-fill',
    };
    $posterUrl = $movie->poster_url;
@endphp
<div class="movie-poster {{ $class ?? '' }}">
    @if($posterUrl)
        <img src="{{ $posterUrl }}" alt="Áp phích phim {{ $movie->title }}" loading="lazy"
             onerror="this.hidden=true;this.nextElementSibling.hidden=false">
    @endif
    <div class="poster-art {{ $art }}" @if($posterUrl) hidden @endif>
        <i class="bi {{ $icon }} poster-art__icon" aria-hidden="true"></i>
        <div class="poster-art__label">
            <small>CineBook · {{ $movie->genre?->name ?? 'Điện ảnh' }}</small>
            <strong>{{ $movie->title }}</strong>
        </div>
    </div>
</div>
