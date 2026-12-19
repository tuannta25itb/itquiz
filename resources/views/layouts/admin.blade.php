<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <script>
        try { document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light'); } catch (e) {}
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị') - {{ config('app.name') }}</title>

    @php
        $favicon = collect(['png', 'webp', 'jpg', 'jpeg', 'svg'])
            ->map(fn ($e) => "images/logo.$e")
            ->first(fn ($p) => file_exists(public_path($p)));
        $me = auth()->user();
    @endphp
    <link rel="icon" href="{{ $favicon ? asset($favicon) : asset('favicon.ico') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin-body bg-body-tertiary">

<div class="admin-shell">

    {{-- ===== Sidebar (máy tính: cố định; điện thoại: menu trượt) ===== --}}
    <div class="admin-side-col">
        <div class="offcanvas-lg offcanvas-start admin-offcanvas" tabindex="-1" id="adminSidebar"
             aria-labelledby="adminSidebarLabel">
            <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title" id="adminSidebarLabel">Menu quản trị</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                        data-bs-target="#adminSidebar" aria-label="Đóng"></button>
            </div>
            <div class="offcanvas-body p-0">
                @include('admin._nav')
            </div>
        </div>
    </div>

    <div class="admin-content">

        {{-- ===== Thanh trên cùng ===== --}}
        <header class="admin-topbar">
            <button class="btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Mở menu">
                <i class="bi bi-list fs-5"></i>
            </button>

            <nav aria-label="breadcrumb" class="d-none d-sm-block">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Quản trị</a></li>
                    <li class="breadcrumb-item active" aria-current="page">@yield('title', 'Quản trị')</li>
                </ol>
            </nav>

            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="/" class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex align-items-center gap-1">
                    <i class="bi bi-house"></i> Xem trang web
                </a>

                <button class="btn-icon" id="themeBtn" type="button"
                        title="Đổi giao diện sáng/tối" aria-label="Đổi giao diện sáng/tối"></button>

                <div class="dropdown">
                    <button class="user-chip dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <x-avatar :user="$me" :size="34" />
                        <span class="user-name d-none d-md-inline" title="{{ $me->name }}">{{ $me->shortName() }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow user-menu">
                        <li class="px-3 py-2">
                            <div class="fw-bold text-truncate">{{ $me->name }}</div>
                            <div class="small text-muted text-truncate">{{ $me->email }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/me"><i class="bi bi-person-circle"></i> Hồ sơ của tôi</a></li>
                        <li><a class="dropdown-item" href="/settings"><i class="bi bi-gear"></i> Cài đặt tài khoản</a></li>
                        <li><a class="dropdown-item" href="/"><i class="bi bi-house"></i> Xem trang web</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="/logout" method="POST" class="m-0">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Đăng xuất</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- ===== Nội dung ===== --}}
        <main class="admin-main">
            <x-flash />

            @if ($errors->any())
                <div class="alert alert-danger shadow-sm border-0">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Có lỗi cần sửa</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="admin-footer small text-muted">
            © {{ date('Y') }} {{ config('app.name') }} · Trang quản trị
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
    const root = document.documentElement;
    const btn  = document.getElementById('themeBtn');

    const paint = () => btn.innerHTML = root.getAttribute('data-bs-theme') === 'dark'
        ? '<i class="bi bi-sun-fill"></i>' : '<i class="bi bi-moon-stars-fill"></i>';

    btn.addEventListener('click', () => {
        const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        root.setAttribute('data-bs-theme', next);
        try { localStorage.setItem('theme', next); } catch (e) {}
        paint();
        window.dispatchEvent(new Event('themechange'));   // để biểu đồ vẽ lại theo màu mới
    });
    paint();

    document.querySelectorAll('.flash-alert[data-auto="1"]').forEach(el => {
        setTimeout(() => bootstrap.Alert.getOrCreateInstance(el).close(), 5000);
    });
})();
</script>
<script src="{{ asset('js/live-filter.js') }}?v={{ filemtime(public_path('js/live-filter.js')) }}"></script>
@stack('scripts')
</body>
</html>