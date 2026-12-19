@extends('layouts.app')

@section('title', 'Giới thiệu')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
@endpush

@section('content')
@php $app = config('app.name'); @endphp

{{-- ===== Banner ===== --}}
<section class="hero mb-5">
    <span class="hero-blob b1"></span><span class="hero-blob b2"></span>
    <div class="row align-items-center g-4 position-relative" style="z-index:1">
        <div class="col-lg-7">
            <span class="hero-tag" data-aos="fade-down"><i class="bi bi-info-circle"></i> Giới thiệu</span>
            <h1 class="hero-title mt-3" data-aos="fade-up">
                {{ $app }}: học IT<br><span class="hero-accent">như chơi một trò chơi</span>
            </h1>
            <p class="lead opacity-75 mt-3 mb-4" data-aos="fade-up" data-aos-delay="100">
                Nơi sinh viên Công nghệ thông tin ôn luyện kiến thức mỗi ngày qua trắc nghiệm, video bài giảng,
                huy hiệu và bảng xếp hạng.
            </p>
            <div class="d-flex flex-wrap gap-2" data-aos="fade-up" data-aos-delay="200">
                <a href="/#subjects" class="btn btn-light btn-lg px-4 fw-semibold"><i class="bi bi-play-fill"></i> Bắt đầu học</a>
                <a href="#how" class="btn btn-outline-light btn-lg px-4">Cách hoạt động</a>
            </div>
        </div>
        <div class="col-lg-5 d-none d-lg-block" data-aos="zoom-in" data-aos-delay="150">
    <div class="about-visual">
        <div class="av-card av-main">
            <div class="d-flex align-items-center gap-3">
                <span class="av-ring"><i class="bi bi-mortarboard-fill"></i></span>
                <div>
                    <div class="fw-bold">Level 12</div>
                    <div class="small text-muted">2.450 / 3.000 XP</div>
                </div>
            </div>
            <div class="mock-progress mt-3"><span style="width: 78%"></span></div>
            <div class="d-flex gap-2 mt-3 flex-wrap">
                <span class="badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-fire me-1"></i>Chuỗi 14 ngày</span>
                <span class="badge bg-success-subtle text-success-emphasis"><i class="bi bi-check-circle me-1"></i>9/10 đúng</span>
            </div>
        </div>

        <span class="float-chip c1"><i class="bi bi-trophy-fill text-warning"></i> Top 1 tuần</span>
        <span class="float-chip c2"><i class="bi bi-lightning-charge-fill text-warning"></i> +120 XP</span>
        <span class="float-chip c3"><i class="bi bi-award-fill text-primary"></i> Huy hiệu mới</span>
    </div>
</div>
    </div>
</section>

{{-- ===== Vấn đề và giải pháp ===== --}}
<section class="mb-5">
    <div class="row g-4">
        <div class="col-lg-6" data-aos="fade-right">
            <div class="card h-100 shadow-sm"><div class="card-body p-4">
                <span class="icon-box" style="--c:#ef4444"><i class="bi bi-exclamation-diamond"></i></span>
                <h2 class="h5 mt-3">Vấn đề</h2>
                <p class="text-muted mb-0">Ôn thi thường nhàm chán: làm đề rời rạc, không biết mình yếu ở đâu, dễ bỏ dở giữa chừng và không có động lực duy trì mỗi ngày.</p>
            </div></div>
        </div>
        <div class="col-lg-6" data-aos="fade-left">
            <div class="card h-100 shadow-sm"><div class="card-body p-4">
                <span class="icon-box" style="--c:#10b981"><i class="bi bi-lightbulb"></i></span>
                <h2 class="h5 mt-3">Giải pháp</h2>
                <p class="text-muted mb-0">{{ $app }} biến việc ôn tập thành hành trình có mục tiêu: mỗi câu đúng nhận XP, giữ chuỗi ngày học, mở khóa phần thưởng và thấy mình tiến bộ trên bảng xếp hạng.</p>
            </div></div>
        </div>
    </div>
</section>

{{-- ===== Số liệu ===== --}}
<section class="mb-5">
    <div class="row g-3">
        @foreach ([
            ['journal-bookmark', 'Môn học',      \App\Models\Subject::count()],
            ['patch-question',   'Câu hỏi',      \App\Models\Question::count()],
            ['people',           'Người học',    \App\Models\User::where('is_banned', false)->count()],
            ['check2-circle',    'Lượt làm bài', \App\Models\QuizAttempt::count()],
        ] as [$icon, $label, $value])
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                <div class="card text-center shadow-sm h-100"><div class="card-body">
                    <i class="bi bi-{{ $icon }} fs-3 text-primary"></i>
                    <div class="fs-2 fw-bold lh-1 my-1" data-count="{{ $value }}">{{ number_format($value) }}</div>
                    <div class="text-muted small">{{ $label }}</div>
                </div></div>
            </div>
        @endforeach
    </div>
</section>

{{-- ===== Tính năng ===== --}}
<section class="mb-5">
    <div class="text-center mb-4" data-aos="fade-up">
        <h2 class="section-title">Tính năng nổi bật</h2>
        <p class="text-muted">Mọi thứ bạn cần để học đều và học hiệu quả.</p>
    </div>
    <div class="row g-3">
        @foreach ([
            ['lightning-charge', '#f59e0b', 'Nhiều cách làm bài', 'Chế độ Thi có đồng hồ hoặc Ôn tập biết đáp án ngay khi chọn. Nhiều gói đề với số câu và thời gian khác nhau.'],
            ['graph-up-arrow', '#4f46e5', 'XP và Level', 'Mỗi câu đúng đều có XP. Level càng cao càng cần nhiều XP hơn, mỗi cấp là một thành tựu.'],
            ['fire', '#ef4444', 'Chuỗi ngày học', 'Học mỗi ngày để giữ chuỗi. Chuỗi càng dài, phần thưởng càng lớn.'],
            ['trophy', '#10b981', 'Bảng xếp hạng', 'Xếp hạng theo tuần, tháng và mọi thời đại, theo XP, Level hoặc Chuỗi. Người đứng đầu nhận phần thưởng riêng.'],
            ['journal-check', '#0ea5e9', 'Sổ câu sai', 'Câu làm sai tự vào sổ. Ôn lại đến khi thuộc, không bỏ sót phần kiến thức yếu.'],
            ['play-btn', '#ec4899', 'Học qua video', 'Xem bài giảng chọn lọc cho từng môn ngay trước khi làm trắc nghiệm.'],
            ['award', '#8b5cf6', 'Huy hiệu', 'Mở khóa huy hiệu khi đạt các mốc: điểm tuyệt đối, chuỗi dài, đứng top...'],
            ['gem', '#14b8a6', 'Phần thưởng', 'Khung avatar và ảnh nền hồ sơ dành cho người chăm chỉ và người đứng đầu bảng.'],
        ] as [$icon, $color, $title, $text])
            <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 80 }}">
                <div class="card feature-card h-100 shadow-sm"><div class="card-body">
                    <span class="icon-box" style="--c: {{ $color }}"><i class="bi bi-{{ $icon }}"></i></span>
                    <h3 class="h6 fw-bold mt-3 mb-2">{{ $title }}</h3>
                    <p class="small text-muted mb-0">{{ $text }}</p>
                </div></div>
            </div>
        @endforeach
    </div>
</section>

{{-- ===== Cách hoạt động ===== --}}
<section class="mb-5" id="how">
    <div class="text-center mb-4" data-aos="fade-up"><h2 class="section-title">Cách hoạt động</h2></div>
    <div class="row g-4 text-center">
        @foreach ([
            ['1', 'person-plus', 'Tạo tài khoản', 'Đăng ký bằng email hoặc đăng nhập nhanh với Google.'],
            ['2', 'play-btn', 'Học và làm bài', 'Xem video, chọn môn, chọn gói đề và chế độ rồi bắt đầu.'],
            ['3', 'stars', 'Nhận thưởng', 'Nhận XP, giữ chuỗi, mở huy hiệu và phần thưởng.'],
            ['4', 'trophy', 'Leo bảng xếp hạng', 'So tài với mọi người theo tuần, tháng và mọi thời đại.'],
        ] as [$n, $icon, $title, $text])
            <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="step-icon"><i class="bi bi-{{ $icon }}"></i><span class="step-num">{{ $n }}</span></div>
                <h3 class="h6 fw-bold mt-3">{{ $title }}</h3>
                <p class="text-muted small mb-0">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ===== Hệ thống điểm ===== --}}
<section class="mb-5">
    <div class="row g-4">
        <div class="col-lg-6" data-aos="fade-up">
            <div class="card shadow-sm h-100"><div class="card-body p-4">
                <h2 class="h5"><i class="bi bi-calculator text-primary me-2"></i>Cách tính điểm</h2>
                <ul class="list-unstyled mt-3 mb-0 about-list">
                    <li><i class="bi bi-check-circle-fill text-success"></i> Mỗi câu đúng: <strong>+{{ \App\Services\ProgressService::XP_PER_CORRECT }} XP</strong></li>
                    <li><i class="bi bi-check-circle-fill text-success"></i> Điểm tuyệt đối: <strong>+{{ \App\Services\ProgressService::XP_PERFECT_BONUS }} XP</strong></li>
                    <li><i class="bi bi-check-circle-fill text-success"></i> Ngày học đầu tiên: thưởng theo chuỗi (tối đa {{ \App\Services\ProgressService::MAX_STREAK_BONUS_DAYS }} ngày)</li>
                    <li><i class="bi bi-check-circle-fill text-success"></i> Level càng cao càng cần nhiều XP để lên cấp</li>
                    <li><i class="bi bi-info-circle-fill text-secondary"></i> Chế độ Ôn tập không cộng XP</li>
                </ul>
            </div></div>
        </div>
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card shadow-sm h-100"><div class="card-body p-4">
                <h2 class="h5"><i class="bi bi-shield-check text-success me-2"></i>Công bằng và an toàn</h2>
                <ul class="list-unstyled mt-3 mb-0 about-list">
                    <li><i class="bi bi-check-circle-fill text-success"></i> Chấm điểm hoàn toàn ở máy chủ, không thể sửa đáp án từ trình duyệt</li>
                    <li><i class="bi bi-check-circle-fill text-success"></i> Mật khẩu được mã hóa một chiều</li>
                    <li><i class="bi bi-check-circle-fill text-success"></i> Bảng xếp hạng loại trừ tài khoản vi phạm</li>
                    <li><i class="bi bi-check-circle-fill text-success"></i> Đăng nhập an toàn bằng Google (OAuth)</li>
                    <li><i class="bi bi-check-circle-fill text-success"></i> Mọi thao tác quản trị đều được ghi nhật ký</li>
                </ul>
            </div></div>
        </div>
    </div>
</section>

{{-- ===== Công nghệ ===== --}}
<section class="mb-5">
    <div class="text-center mb-4" data-aos="fade-up">
        <h2 class="section-title">Công nghệ sử dụng</h2>
        <p class="text-muted">Xây dựng theo mô hình MVC với các công nghệ phổ biến, dễ mở rộng.</p>
    </div>
    <div class="row g-3">
        @foreach ([
            ['filetype-php', '#777bb3', 'Laravel (PHP)', 'Backend theo mô hình MVC: định tuyến, xác thực, phân quyền, Eloquent ORM.'],
            ['database', '#00758f', 'MySQL', 'Lưu người dùng, câu hỏi, lịch sử làm bài, nhật ký XP và xếp hạng.'],
            ['bootstrap', '#7952b3', 'Bootstrap 5', 'Giao diện responsive, hỗ trợ chế độ sáng và tối.'],
            ['filetype-js', '#f0b100', 'JavaScript', 'Đồng hồ, tìm kiếm tức thì, hiệu ứng và xử lý tương tác không tải lại trang.'],
            ['code-slash', '#e34c26', 'Blade Template', 'Tách giao diện thành các component dùng lại, dễ bảo trì.'],
            ['bar-chart-line', '#ff6384', 'Chart.js', 'Biểu đồ thống kê trong trang quản trị.'],
        ] as [$icon, $color, $title, $text])
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                <div class="card h-100 shadow-sm tech-card"><div class="card-body d-flex gap-3">
                    <span class="tech-icon" style="--c: {{ $color }}"><i class="bi bi-{{ $icon }}"></i></span>
                    <div>
                        <h3 class="h6 fw-bold mb-1">{{ $title }}</h3>
                        <p class="small text-muted mb-0">{{ $text }}</p>
                    </div>
                </div></div>
            </div>
        @endforeach
    </div>
</section>

{{-- ===== Kiến trúc ===== --}}
<section class="mb-5" data-aos="fade-up">
    <div class="card shadow-sm"><div class="card-body p-4">
        <h2 class="h5 mb-3"><i class="bi bi-diagram-3 text-primary me-2"></i>Cách hệ thống được xây dựng</h2>
        <div class="flow">
            @foreach ([['globe', 'Trình duyệt'], ['signpost-split', 'Route'], ['cpu', 'Controller'], ['boxes', 'Model & MySQL'], ['window', 'View (Blade)']] as [$i, $t])
                <div class="flow-step"><i class="bi bi-{{ $i }}"></i><span>{{ $t }}</span></div>
                @unless ($loop->last)<i class="bi bi-arrow-right flow-arrow"></i>@endunless
            @endforeach
        </div>
        <p class="text-muted small mt-3 mb-0">
            Yêu cầu từ trình duyệt đi qua Route tới Controller. Controller gọi Model để đọc hoặc ghi dữ liệu trong MySQL,
            rồi trả về View để hiển thị. Phần logic phức tạp như tính XP, huy hiệu, xếp hạng được tách thành các Service riêng.
        </p>
    </div></div>
</section>

{{-- ===== Câu hỏi thường gặp ===== --}}
<section class="mb-5">
    <div class="text-center mb-4" data-aos="fade-up"><h2 class="section-title">Câu hỏi thường gặp</h2></div>
    <div class="accordion mx-auto" id="faq" style="max-width: 820px;" data-aos="fade-up">
        @foreach ([
            ['Sử dụng có mất phí không?', 'Không. Bạn chỉ cần tạo tài khoản là làm bài được ngay.'],
            ['Chế độ Thi và Ôn tập khác nhau thế nào?', 'Thi có đồng hồ, xem đáp án sau khi nộp và được cộng XP. Ôn tập biết đúng sai ngay khi chọn, không giới hạn thời gian nhưng không cộng XP.'],
            ['Chuỗi ngày học tính ra sao?', 'Mỗi ngày bạn làm ít nhất một bài thi, chuỗi tăng thêm 1. Bỏ lỡ một ngày thì chuỗi quay về 1. Chuỗi kỷ lục của bạn vẫn được giữ.'],
            ['Làm sao để mở khóa khung avatar?', 'Đạt level hoặc chuỗi kỷ lục theo yêu cầu của từng phần thưởng, hoặc đứng top bảng xếp hạng tuần và tháng.'],
            ['Câu tôi làm sai có được lưu lại không?', 'Có. Mọi câu sai tự vào Sổ câu sai để bạn ôn lại cho đến khi thuộc.'],
        ] as $i => [$q, $a])
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">{{ $q }}</button>
                </h3>
                <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faq">
                    <div class="accordion-body text-muted">{{ $a }}</div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="cta-band text-center" data-aos="zoom-in">
    <h3 class="fw-bold">Sẵn sàng bắt đầu?</h3>
    <p class="opacity-75 mb-4">Chọn một môn và làm bài trắc nghiệm đầu tiên ngay hôm nay.</p>
    <a href="/#subjects" class="btn btn-light btn-lg px-4 fw-semibold">Chọn môn học</a>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
(() => {
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (window.AOS) AOS.init({ duration: 700, once: true, offset: 60, disable: reduce });

    const io = new IntersectionObserver(es => es.forEach(e => {
        if (!e.isIntersecting) return;
        io.unobserve(e.target);
        const to = parseInt(e.target.dataset.count, 10) || 0;
        if (reduce || !to) return;
        const t0 = performance.now();
        const tick = n => {
            const t = Math.min((n - t0) / 1100, 1);
            e.target.textContent = Math.round(to * (1 - Math.pow(1 - t, 3))).toLocaleString('vi-VN');
            if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }), { threshold: .4 });
    document.querySelectorAll('[data-count]').forEach(el => io.observe(el));
})();
</script>
@endpush