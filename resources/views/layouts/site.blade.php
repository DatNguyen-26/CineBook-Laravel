@php
    $isAdminArea = request()->routeIs('admin.*');
@endphp
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script>
        (function () {
            var t = null;
            try { t = localStorage.getItem('theme'); } catch (e) {}
            if (!t) t = 'dark';
            document.documentElement.setAttribute('data-bs-theme', t);
        })();
    </script>
    <title>@yield('title', 'CineBook') - CineBook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/cinebook.css') }}" rel="stylesheet">
</head>
<body>
@if($isAdminArea)
    @php
        $menu = [
            ['admin.home', 'bi-grid', 'Tổng quan', 'admin.home'],
            ['admin.movies.index', 'bi-film', 'Quản lý phim', 'admin.movies.*'],
            ['admin.genres.index', 'bi-bookmarks', 'Quản lý thể loại', 'admin.genres.*'],
            ['admin.showtimes.index', 'bi-calendar3', 'Quản lý lịch chiếu', 'admin.showtimes.*'],
            ['admin.cinemas.index', 'bi-geo-alt', 'Quản lý rạp', 'admin.cinemas.*'],
            ['admin.rooms.index', 'bi-door-open', 'Quản lý phòng chiếu', 'admin.rooms.*'],
            ['admin.bookings.index', 'bi-ticket-perforated', 'Quản lý đặt vé', 'admin.bookings.*'],
            ['admin.customers.index', 'bi-people', 'Quản lý khách hàng', 'admin.customers.*'],
            ['admin.promotions.index', 'bi-tags', 'Quản lý khuyến mãi', 'admin.promotions.*'],
            ['admin.reviews.index', 'bi-chat', 'Quản lý đánh giá', 'admin.reviews.*'],
            ['admin.revenue', 'bi-bar-chart', 'Thống kê doanh thu', 'admin.revenue'],
            ['admin.accounts.index', 'bi-person-gear', 'Quản lý tài khoản Admin', 'admin.accounts.*'],
        ];
    @endphp
    <div class="admin-wrap">
        <aside class="sidebar">
            <a class="brand text-white text-decoration-none" href="{{ route('admin.home') }}"><i class="bi bi-camera-reels me-2 text-danger"></i>CINEBOOK <span class="text-danger">QUẢN TRỊ</span></a>
            @foreach($menu as [$route, $icon, $label, $pattern])
                @if($route)
                    <a href="{{ route($route) }}" class="side-link {{ request()->routeIs($pattern) ? 'active' : '' }}">
                        <i class="bi {{ $icon }}"></i> {{ $label }}
                    </a>
                @else
                    <span class="side-link disabled"><i class="bi {{ $icon }}"></i> {{ $label }} <small>Sắp có</small></span>
                @endif
            @endforeach
            <div class="bottom">
                <a href="{{ route('home') }}" class="side-link"><i class="bi bi-house"></i> Xem trang người dùng</a>
                <button type="button" class="side-link theme-toggle"><i class="bi bi-moon-stars theme-icon"></i> <span class="theme-label">Chế độ tối</span></button>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="side-link logout"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
                </form>
            </div>
        </aside>
        <main class="admin-main">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="small text-secondary">Khu vực quản trị <span class="mx-1">/</span> <span class="text-light">@yield('title', 'Tổng quan')</span></div>
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-up-right me-1"></i>Xem trang phim</a>
            </div>
            @include('partials.back-link')
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </main>
    </div>
@else
    <nav class="navbar navbar-dark">
        <div class="container py-2 d-flex flex-wrap align-items-center gap-2">
            <a class="navbar-brand fw-bold me-2" href="{{ route('home') }}"><span class="brand-mark"><i class="bi bi-play-fill"></i></span>CineBook</a>
            <div class="site-nav-links d-flex align-items-center gap-1 me-auto">
                <a class="site-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Trang chủ</a>
                <a class="site-nav-link" href="{{ route('home', ['period' => 'showing']) }}#danh-sach-phim">Phim đang chiếu</a>
                <a class="site-nav-link" href="{{ route('home', ['period' => 'coming']) }}#danh-sach-phim">Phim sắp chiếu</a>
                <a class="site-nav-link" href="{{ route('home') }}#danh-sach-phim">Phim</a>
                <a class="site-nav-link {{ request()->routeIs('cinemas.*') ? 'active' : '' }}" href="{{ route('cinemas.index') }}">Hệ thống rạp</a>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap ms-auto">
                <form class="d-none d-lg-flex" method="GET" action="{{ route('home') }}" role="search">
                    <label for="nav-search" class="visually-hidden">Tìm phim</label>
                    <input id="nav-search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Tìm phim..." aria-label="Tìm phim">
                </form>
                @php
                    $navCities = \App\Models\City::has('cinemas')->orderBy('name')->get();
                    $navCity = \App\Support\CurrentCity::get();
                @endphp
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-geo-alt-fill"></i> {{ $navCity?->name ?? 'Chọn khu vực' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" style="max-height:320px;overflow-y:auto">
                        @foreach($navCities as $c)
                            <li><a class="dropdown-item {{ $navCity && $navCity->id === $c->id ? 'active' : '' }}" href="{{ route('city.select', $c) }}">{{ $c->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <a class="btn btn-sm btn-outline-light" href="{{ route('cinemas.index') }}"><i class="bi bi-camera-reels"></i> Hệ thống rạp</a>
                <button type="button" class="btn btn-sm btn-outline-light theme-toggle" title="Đổi giao diện sáng/tối"><i class="bi bi-moon-stars theme-icon"></i></button>
                @auth
                    <a class="btn btn-sm btn-outline-light" href="{{ route('bookings.index') }}">Vé của tôi</a>
                    @if(auth()->user()->isAdmin())
                        <a class="btn btn-sm btn-warning" href="{{ route('admin.home') }}">Quản trị</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-sm btn-light">Đăng xuất ({{ auth()->user()->name }})</button>
                    </form>
                @else
                    <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Đăng nhập</a>
                    <a class="btn btn-sm btn-danger" href="{{ route('register') }}">Đăng ký</a>
                @endauth
            </div>
        </div>
    </nav>
    <main class="container pb-5 site-main">
        @include('partials.back-link')
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer">
        <div class="container py-4 py-md-5">
            <div class="row g-4">
                <div class="col-md-5"><a class="navbar-brand fw-bold text-white" href="{{ route('home') }}"><span class="brand-mark"><i class="bi bi-play-fill"></i></span>CineBook</a><p class="small mt-3 mb-0">Tìm phim hay, chọn suất chiếu và giữ chỗ yêu thích thật dễ dàng.</p></div>
                <div class="col-6 col-md-3"><strong class="text-white">Khám phá</strong><div class="d-grid gap-2 small mt-2"><a href="{{ route('home') }}">Phim</a><a href="{{ route('cinemas.index') }}">Hệ thống rạp</a><a href="{{ route('bookings.index') }}">Vé của tôi</a></div></div>
                <div class="col-6 col-md-4"><strong class="text-white">Hỗ trợ khách hàng</strong><p class="small mt-2 mb-0">Cần hỗ trợ đặt vé? Hãy liên hệ với quản trị viên hệ thống CineBook.</p></div>
            </div>
            <div class="small border-top border-secondary border-opacity-25 mt-4 pt-3">© {{ now()->year }} CineBook · Trải nghiệm điện ảnh của bạn</div>
        </div>
    </footer>
@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Nút "Quay lại": ưu tiên lịch sử trình duyệt (giữ nguyên từ khóa tìm kiếm, trang đang xem...).
    // Bỏ qua khi: trang cha cố định (strict), không có trang trước cùng website, trang trước là chính trang này
    // (vừa gửi form rồi quay lại) hoặc là trang đăng nhập/đăng ký. Khi đó dùng đường dẫn của nút (trang cha).
    document.querySelectorAll('[data-back-link]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            if (a.dataset.strict === '1' || !document.referrer) return;
            try {
                var ref = new URL(document.referrer);
                var sameSite = ref.origin === location.origin;
                var loop = ref.href === location.href || /^\/(login|register|forgot-password|reset-password)/.test(ref.pathname);
                if (sameSite && !loop && history.length > 1) { e.preventDefault(); history.back(); }
            } catch (err) { /* dùng đường dẫn dự phòng */ }
        });
    });
</script>
<script>
    (function () {
        const root = document.documentElement;
        function render() {
            const dark = root.getAttribute('data-bs-theme') === 'dark';
            document.querySelectorAll('.theme-icon').forEach(i => i.className = 'bi theme-icon ' + (dark ? 'bi-sun' : 'bi-moon-stars'));
            document.querySelectorAll('.theme-label').forEach(l => l.textContent = dark ? 'Chế độ sáng' : 'Chế độ tối');
        }
        document.querySelectorAll('.theme-toggle').forEach(b => b.addEventListener('click', () => {
            const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-bs-theme', next);
            try { localStorage.setItem('theme', next); } catch (e) {}
            render();
        }));
        render();
    })();
</script>
</body>
</html>
