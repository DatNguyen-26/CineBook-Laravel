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
            if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.setAttribute('data-bs-theme', t);
        })();
    </script>
    <title>@yield('title', 'CineBook') - CineBook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background:#f6f7fb } .navbar { background:#14172b }
        /* ===== Chế độ tối ===== */
        [data-bs-theme=dark] body { background:#0f111a }
        [data-bs-theme=dark] .bg-white { background-color:#1a1d2e !important }
        [data-bs-theme=dark] .table { --bs-table-bg:#1a1d2e; --bs-table-striped-bg:#20243a }
        [data-bs-theme=dark] .card { background-color:#1a1d2e; border-color:#2a2e45 }
        [data-bs-theme=dark] .form-control, [data-bs-theme=dark] .form-select { background-color:#12141f; border-color:#2f3350 }
        [data-bs-theme=dark] .btn-light { background-color:#2a2e45; border-color:#2a2e45; color:#e6e6ec }
        [data-bs-theme=dark] .btn-light:hover { background-color:#363b59; color:#fff }
        .theme-toggle { cursor:pointer }
        .poster { aspect-ratio:2/3; object-fit:cover }
        .seat { width:44px } .screen { height:8px; background:#adb5bd; border-radius:50% 50% 0 0 }
        /* ===== Admin sidebar ===== */
        .admin-wrap { display:flex; min-height:100vh }
        .sidebar { width:270px; flex-shrink:0; background:#0b0b0f; color:#eee; padding:20px 16px;
                   position:sticky; top:0; height:100vh; overflow-y:auto; display:flex; flex-direction:column }
        .sidebar .brand { font-weight:700; font-size:1.15rem; padding:4px 10px 18px; border-bottom:1px solid #23232b; margin-bottom:14px }
        .side-link { display:flex; align-items:center; gap:14px; padding:10px 12px; border-radius:10px; color:#e6e6ec;
                     text-decoration:none; margin-bottom:2px; background:none; border:0; width:100%; text-align:left; font-size:.95rem }
        .side-link i { font-size:1.15rem; color:#9a9aa6; width:22px }
        a.side-link:hover { background:#1a1a22; color:#fff }
        .side-link.active { background:#1f1f2b; box-shadow:inset 3px 0 0 #e50914; color:#fff }
        .side-link.active i { color:#fff }
        .side-link.disabled { opacity:.45; cursor:not-allowed }
        .side-link.disabled small { margin-left:auto; font-size:.7rem }
        .sidebar .bottom { margin-top:auto; border-top:1px solid #23232b; padding-top:12px }
        .side-link.logout, .side-link.logout i { color:#ff4d57 }
        .admin-main { flex:1; min-width:0; padding:28px }
        @media (max-width: 768px) {
            .admin-wrap { flex-direction:column }
            .sidebar { width:100%; height:auto; position:static }
        }
    </style>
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
            <div class="brand"><i class="bi bi-camera-reels me-2"></i>CINEMA ADMIN</div>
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
            @include('partials.back-link')
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if($errors->any())
                <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </main>
    </div>
@else
    <nav class="navbar navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">🎬 CineBook</a>
            <div class="d-flex align-items-center gap-2 flex-wrap">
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
    <main class="container pb-5">
        @include('partials.back-link')
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>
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
