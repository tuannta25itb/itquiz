<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <script>
        try { document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light'); } catch (e) {}
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4f46e5">
    <title>@yield('title', config('app.name'))</title>

    @php
        $favicon = collect(['png', 'webp', 'jpg', 'jpeg', 'svg'])
            ->map(fn ($e) => "images/logo.$e")
            ->first(fn ($p) => file_exists(public_path($p)));
    @endphp
    <link rel="icon" href="{{ $favicon ? asset($favicon) : asset('favicon.ico') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-body-tertiary d-flex flex-column min-vh-100">

@php
    $navLinks = [
        ['/',            'house-door',  'Trang chủ',     request()->is('/')],
        ['/learn',       'play-circle', 'Học qua video', request()->is('learn*')],
        ['/leaderboard', 'trophy',      'Xếp hạng',      request()->is('leaderboard*')],
        ['/about', 'info-circle', 'Giới thiệu', request()->is('about')],
    ];

    $u = auth()->user();

    // Menu người dùng khai báo MỘT lần, dùng cho cả máy tính (dropdown) và điện thoại (danh sách)
    $menu = [];
    if ($u) {
        $menu = [
            ['/me',        'person-circle', 'Hồ sơ của tôi'],
            ['/rewards',   'gift',          'Kho phần thưởng'],
            ['/history',   'clock-history', 'Lịch sử làm bài'],
            ['/review',    'journal-text',  'Sổ câu sai'],
            ['/settings',  'gear',          'Cài đặt tài khoản'],
        ];

        if ($u->role === 'admin') {
            $menu[] = [route('admin.dashboard'), 'speedometer2', 'Trang quản trị'];
        }
    }
@endphp

{{-- ================= HEADER ================= --}}
<header class="site-header" id="siteHeader">
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <x-logo :height="36" :text="true" />

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu">
                <i class="bi bi-list fs-2"></i>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">

                <ul class="navbar-nav ms-lg-3 gap-lg-1">
                    @foreach ($navLinks as [$href, $icon, $label, $active])
                        <li class="nav-item">
                            <a class="nav-link {{ $active ? 'active' : '' }}" href="{{ $href }}"
                               @if ($active) aria-current="page" @endif>
                                <i class="bi bi-{{ $icon }} me-1"></i>{{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <form action="/#subjects" method="GET" class="search-box ms-lg-3 my-3 my-lg-0" role="search">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" class="form-control" placeholder="Tìm môn học..."
                               aria-label="Tìm môn học"
                               value="{{ request()->is('/') ? \App\Support\Filters::text(request(), 'q') : '' }}">
                    </div>
                </form>

                <div class="d-flex align-items-center gap-2 ms-lg-auto">
                    <button class="btn-icon" id="themeBtn" type="button"
                            title="Đổi giao diện sáng/tối" aria-label="Đổi giao diện sáng/tối"></button>

                    @auth
                        {{-- Máy tính: chip + dropdown --}}
                        <span class="stat-pill d-none d-xl-inline-flex" title="Chuỗi ngày liên tiếp">
                            <i class="bi bi-fire text-danger"></i> {{ $u->currentStreak() }}
                        </span>

                        <div class="dropdown d-none d-lg-block">
                            <button class="user-chip dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <x-avatar :user="$u" :size="34" />
                               <span class="user-name d-none d-xl-inline" title="{{ $u->name }}">{{ $u->shortName() }}</span>
                                <span class="level-chip">Lv.{{ $u->level }}</span>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end shadow user-menu">
                                <li class="px-3 pt-2 pb-2">
                                    <div class="fw-bold text-truncate">{{ $u->name }}</div>
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span>Level {{ $u->level }}</span>
                                        <span>{{ $u->xpIntoLevel() }}/{{ $u->xpNeededForNext() }} XP</span>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-warning" style="width: {{ $u->levelPercent() }}%"></div>
                                    </div>
                                    <div class="small text-muted mt-2">
                                        <i class="bi bi-fire text-danger"></i> Chuỗi {{ $u->currentStreak() }} ngày
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>

                                @foreach ($menu as [$href, $icon, $label])
                                    <li><a class="dropdown-item" href="{{ $href }}"><i class="bi bi-{{ $icon }}"></i> {{ $label }}</a></li>
                                @endforeach

                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="/logout" method="POST" class="m-0">
                                        @csrf
                                        <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="/login" class="btn btn-outline-secondary btn-sm px-3">Đăng nhập</a>
                        <a href="/register" class="btn btn-primary btn-sm px-3">Đăng ký</a>
                    @endauth
                </div>

                {{-- Điện thoại: danh sách hiện thẳng trong menu thu gọn --}}
                @auth
                    <div class="mobile-user d-lg-none">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <x-avatar :user="$u" :size="52" />
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-bold text-truncate">{{ $u->name }}</div>
                                <div class="small text-muted">
                                    Level {{ $u->level }} · <i class="bi bi-fire text-danger"></i> {{ $u->currentStreak() }} ngày
                                </div>
                                <div class="progress mt-1" style="height: 5px;">
                                    <div class="progress-bar bg-warning" style="width: {{ $u->levelPercent() }}%"></div>
                                </div>
                            </div>
                        </div>

                        @foreach ($menu as [$href, $icon, $label])
                            <a href="{{ $href }}" class="mobile-link"><i class="bi bi-{{ $icon }}"></i>{{ $label }}</a>
                        @endforeach

                        <form action="/logout" method="POST" class="m-0">
                            @csrf
                            <button class="mobile-link danger w-100 border-0 bg-transparent text-start">
                                <i class="bi bi-box-arrow-right"></i>Đăng xuất
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </nav>
</header>

{{-- ================= NỘI DUNG ================= --}}
<main class="container py-4 flex-grow-1">
    <x-flash />
    @yield('content')
</main>

{{-- ================= FOOTER ================= --}}
<footer class="site-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">

            <div class="col-lg-4">
                <div class="mb-3"><x-logo :height="40" :text="true" /></div>
                <p class="small mb-3">
                    Nền tảng luyện trắc nghiệm các môn học ngành Công nghệ thông tin.
                    Làm bài, tích lũy XP, giữ chuỗi ngày học và leo bảng xếp hạng.
                </p>
                <div class="d-flex gap-2">
                    <a href="#" class="social-link" aria-label="GitHub"><i class="bi bi-github"></i></a>
                    <a href="#" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-link" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Khám phá</h6>
                <ul class="list-unstyled footer-links small mb-0">
                    {{-- <li><a href="/">Trang chủ</a></li> --}}
                     <li><a href="/about">Giới thiệu</a></li>
                    <li><a href="/#subjects">Môn học</a></li>
                    <li><a href="/learn">Học qua video</a></li>
                    <li><a href="/leaderboard">Bảng xếp hạng</a></li>
                   
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h6>Tài khoản</h6>
                <ul class="list-unstyled footer-links small mb-0">
                    @auth
                        <li><a href="/me">Hồ sơ của tôi</a></li>
                        <li><a href="/rewards">Kho phần thưởng</a></li>
                        <li><a href="/review">Sổ câu sai</a></li>
                        <li><a href="/settings">Cài đặt</a></li>
                    @else
                        <li><a href="/login">Đăng nhập</a></li>
                        <li><a href="/register">Đăng ký</a></li>
                    @endauth
                </ul>
            </div>

            <div class="col-lg-3">
                <h6>Liên hệ</h6>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i>contact@itquiz.test</li>
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Đà Nẵng, Việt Nam</li>
                    <li><i class="bi bi-mortarboard me-2"></i>Đồ án cơ sở 2</li>
                </ul>
            </div>
        </div>

        <hr class="my-4">

        <div class="d-flex flex-wrap justify-content-between gap-2 small">
            <span>© {{ date('Y') }} {{ config('app.name') }}. Mọi quyền được bảo lưu.</span>
            <span>Xây dựng bằng Laravel <i class="bi bi-heart-fill text-danger mx-1"></i> Bootstrap</span>
        </div>
    </div>
</footer>

<button class="to-top" id="toTop" type="button" aria-label="Lên đầu trang">
    <i class="bi bi-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
    const root     = document.documentElement;
    const themeBtn = document.getElementById('themeBtn');
    const header   = document.getElementById('siteHeader');
    const toTop    = document.getElementById('toTop');

    function paintTheme() {
        const dark = root.getAttribute('data-bs-theme') === 'dark';
        themeBtn.innerHTML = dark
            ? '<i class="bi bi-sun-fill"></i>'
            : '<i class="bi bi-moon-stars-fill"></i>';
    }

    themeBtn.addEventListener('click', () => {
        const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-bs-theme', next);
        try { localStorage.setItem('theme', next); } catch (e) {}
        paintTheme();
    });
    paintTheme();

    function onScroll() {
        header.classList.toggle('scrolled', window.scrollY > 8);
        toTop.classList.toggle('show', window.scrollY > 400);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    document.querySelectorAll('.flash-alert[data-auto="1"]').forEach(el => {
        setTimeout(() => bootstrap.Alert.getOrCreateInstance(el).close(), 5000);
    });

    // Bấm vào liên kết trong menu thu gọn thì đóng menu (liên kết dạng #neo không tải lại trang)
    const nav = document.getElementById('mainNav');
    nav.querySelectorAll('a[href^="/#"], a[href^="#"]').forEach(a => {
        a.addEventListener('click', () => bootstrap.Collapse.getInstance(nav)?.hide());
    });
})();
</script>
<script src="{{ asset('js/live-filter.js') }}?v={{ filemtime(public_path('js/live-filter.js')) }}"></script>
@stack('scripts')
</body>
</html>