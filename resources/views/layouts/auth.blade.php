<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <script>
        try { document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light'); } catch (e) {}
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - {{ config('app.name') }}</title>

    @php
        $favicon = collect(['png', 'webp', 'jpg', 'jpeg', 'svg'])
            ->map(fn ($e) => "images/logo.$e")
            ->first(fn ($p) => file_exists(public_path($p)));
    @endphp
    <link rel="icon" href="{{ $favicon ? asset($favicon) : asset('favicon.ico') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

<div class="auth-wrap">

    <aside class="auth-side d-none d-lg-flex">
        <span class="hero-blob b1"></span>
        <span class="hero-blob b2"></span>

        <div class="auth-side-inner">
            <x-logo :height="44" :text="true" />

            <h2 class="fw-bold mt-5 mb-3">Luyện trắc nghiệm IT,<br>lên level mỗi ngày</h2>
            <p class="opacity-75 mb-4">Làm bài, tích lũy XP, giữ chuỗi ngày học và leo bảng xếp hạng cùng mọi người.</p>

            <ul class="auth-points list-unstyled mb-0">
                <li><i class="bi bi-lightning-charge-fill"></i> Đề 10, 20, 30 câu ngẫu nhiên</li>
                <li><i class="bi bi-fire"></i> Giữ chuỗi ngày học, nhận thưởng</li>
                <li><i class="bi bi-trophy-fill"></i> Bảng xếp hạng tuần, tháng</li>
                <li><i class="bi bi-journal-check"></i> Sổ câu sai giúp ôn đúng chỗ yếu</li>
            </ul>
        </div>
    </aside>

    <main class="auth-main">
        <div class="auth-top">
            <div class="d-lg-none"><x-logo :height="32" :text="true" /></div>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="/" class="btn btn-sm btn-outline-secondary"><i class="bi bi-house me-1"></i>Trang chủ</a>
                <button class="btn-icon" id="themeBtn" type="button" aria-label="Đổi giao diện sáng/tối"></button>
            </div>
        </div>

        <div class="auth-card fade-in">
            <x-flash />
            @yield('content')
        </div>
    </main>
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
    });
    paint();

    // Nút hiện / ẩn mật khẩu
    document.querySelectorAll('[data-toggle-password]').forEach(b => {
        b.addEventListener('click', () => {
            const input = b.closest('.input-group').querySelector('input');
            const show  = input.type === 'password';
            input.type  = show ? 'text' : 'password';
            b.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    });
})();
</script>
</body>
</html>