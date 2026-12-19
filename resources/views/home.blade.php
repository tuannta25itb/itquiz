@extends('layouts.app')

@section('title', config('app.name') . ' - Luyện trắc nghiệm ngành IT')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
@endpush

@section('content')

{{-- ================= BANNER ================= --}}
<section class="hero mb-5">
    <span class="hero-blob b1"></span>
    <span class="hero-blob b2"></span>

    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <span class="hero-tag" data-aos="fade-down">
                <i class="bi bi-stars"></i> Dành cho sinh viên Công nghệ thông tin
            </span>

            <h1 class="hero-title mt-3" data-aos="fade-up">
                Luyện trắc nghiệm IT<br>
                <span class="hero-accent">Lên level mỗi ngày</span>
            </h1>

            <p class="lead opacity-75 mt-3" data-aos="fade-up" data-aos-delay="100">
                Làm bài các môn Lập trình, Cơ sở dữ liệu, Mạng máy tính...
                Tích lũy XP, giữ chuỗi ngày học, nhận huy hiệu và leo bảng xếp hạng cùng mọi người.
            </p>

            <div class="d-flex flex-wrap gap-2 mt-4" data-aos="fade-up" data-aos-delay="200">
                @auth
                    <a href="#subjects" class="btn btn-light btn-lg px-4 fw-semibold">
                        <i class="bi bi-play-fill me-1"></i> Làm bài ngay
                    </a>
                    <a href="/me" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-person-circle me-1"></i> Hồ sơ của tôi
                    </a>
                @else
                    <a href="/register" class="btn btn-light btn-lg px-4 fw-semibold">
                        <i class="bi bi-rocket-takeoff me-1"></i> Bắt đầu miễn phí
                    </a>
                    <a href="/login" class="btn btn-outline-light btn-lg px-4">Đăng nhập</a>
                @endauth
            </div>
        </div>

        <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="150">
            @if (file_exists(public_path('images/hero.png')))
                <img src="{{ asset('images/hero.png') }}" alt="" class="img-fluid hero-img">
            @else
                <div class="hero-visual">
                    <div class="mock-quiz">
                        <div class="d-flex justify-content-between small text-muted mb-2">
                            <span>Câu 3/10</span><span><i class="bi bi-stopwatch"></i> 04:12</span>
                        </div>
                        <div class="mock-progress"><span></span></div>
                        <div class="fw-bold mb-3">Thẻ HTML nào dùng để tạo liên kết?</div>

                        <div class="mock-opt">A. &lt;link&gt;</div>
                        <div class="mock-opt right"><i class="bi bi-check-circle-fill"></i> B. &lt;a&gt;</div>
                        <div class="mock-opt">C. &lt;href&gt;</div>
                        <div class="mock-opt">D. &lt;p&gt;</div>
                    </div>

                    <span class="float-chip c1"><i class="bi bi-lightning-charge-fill text-warning"></i> +10 XP</span>
                    <span class="float-chip c2"><i class="bi bi-fire text-danger"></i> Chuỗi 7 ngày</span>
                    <span class="float-chip c3"><i class="bi bi-trophy-fill text-warning"></i> Level 5</span>
                </div>
            @endif
        </div>
    </div>

    {{-- Số liệu --}}
    <div class="row g-3 mt-4 position-relative" style="z-index:1">
        @foreach ([
            ['journal-bookmark', 'Môn học',        $stats['subjects']],
            ['patch-question',   'Câu hỏi',        $stats['questions']],
            ['people',           'Người học',      $stats['users']],
            ['check2-circle',    'Lượt làm bài',   $stats['attempts']],
        ] as [$icon, $label, $value])
            <div class="col-6 col-md-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                <div class="hero-stat">
                    <i class="bi bi-{{ $icon }}"></i>
                    <div class="num" data-count="{{ $value }}">{{ number_format($value) }}</div>
                    <div class="small opacity-75">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ================= ĐIỂM NỔI BẬT ================= --}}
<section class="mb-5">
    <div class="text-center mb-4" data-aos="fade-up">
        <h2 class="section-title">Vì sao chọn {{ config('app.name') }}?</h2>
        <p class="text-muted">Học mà như chơi game: có mục tiêu, có phần thưởng, có đối thủ.</p>
    </div>

    @php
        $features = [
            ['lightning-charge', '#f59e0b', 'Làm bài linh hoạt',   'Đề 10, 20, 30 câu ngẫu nhiên. Chọn chế độ Thi có đồng hồ hoặc Ôn tập biết đáp án ngay khi chọn.'],
            ['graph-up-arrow',   '#4f46e5', 'XP và Level',          'Mỗi câu đúng đều có XP. Level càng cao càng khó lên, mỗi cấp là một thành tựu thật sự.'],
            ['fire',             '#ef4444', 'Chuỗi ngày học',       'Học mỗi ngày để giữ chuỗi. Chuỗi càng dài, thưởng càng lớn và mở khóa nhiều phần thưởng.'],
            ['trophy',           '#10b981', 'Bảng xếp hạng',        'Thi đua theo tuần, theo tháng hoặc mọi thời đại, xếp hạng theo XP, Level hoặc Chuỗi.'],
            ['journal-check',    '#0ea5e9', 'Sổ câu sai',           'Câu làm sai tự vào sổ. Ôn lại đến khi thuộc, không bỏ sót kiến thức yếu.'],
            ['play-btn',         '#ec4899', 'Học qua video',        'Xem bài giảng YouTube chọn lọc theo từng môn trước khi vào làm trắc nghiệm.'],
            ['award',            '#8b5cf6', 'Huy hiệu',             'Mở khóa huy hiệu khi đạt mốc: điểm tuyệt đối, chuỗi dài, Top bảng xếp hạng...'],
            ['gem',              '#14b8a6', 'Phần thưởng',          'Khung avatar và ảnh nền hồ sơ độc quyền cho người chơi chăm chỉ và người đứng top.'],
        ];
    @endphp

    <div class="row g-3">
        @foreach ($features as [$icon, $color, $title, $text])
            <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 80 }}">
                <div class="card feature-card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="icon-box" style="--c: {{ $color }}"><i class="bi bi-{{ $icon }}"></i></span>
                        <h6 class="fw-bold mt-3 mb-2">{{ $title }}</h6>
                        <p class="small text-muted mb-0">{{ $text }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ================= CÁCH HOẠT ĐỘNG ================= --}}
<section class="mb-5">
    <div class="text-center mb-4" data-aos="fade-up">
        <h2 class="section-title">Bắt đầu chỉ với 3 bước</h2>
    </div>

    <div class="row g-4 text-center">
        @foreach ([
            ['1', 'person-plus', 'Tạo tài khoản',  'Đăng ký bằng email hoặc đăng nhập nhanh với Google, chỉ mất vài giây.'],
            ['2', 'list-check',  'Chọn môn và làm bài', 'Chọn môn học, chọn gói đề và chế độ, rồi bắt đầu trả lời.'],
            ['3', 'stars',       'Nhận thưởng, lên hạng', 'Nhận XP, huy hiệu, mở khóa phần thưởng và xem mình đứng đâu trên bảng xếp hạng.'],
        ] as [$n, $icon, $title, $text])
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 120 }}">
                <div class="step-icon"><i class="bi bi-{{ $icon }}"></i><span class="step-num">{{ $n }}</span></div>
                <h5 class="fw-bold mt-3">{{ $title }}</h5>
                <p class="text-muted mb-0">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- ================= TOP NGƯỜI CHƠI ================= --}}
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3" data-aos="fade-up">
        <div>
            <h2 class="section-title mb-0">Top người chơi</h2>
            <small class="text-muted">Xếp theo tổng XP</small>
        </div>
        <a href="/leaderboard" class="btn btn-outline-primary btn-sm">Xem bảng xếp hạng <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="card shadow-sm" data-aos="fade-up">
        <ul class="list-group list-group-flush">
            @forelse ($top as $row)
                @php
                    $p     = $row['user'];
                    
                @endphp
                <li class="list-group-item d-flex align-items-center gap-3 py-3 {{ auth()->id() === $p->id ? 'bg-warning-subtle' : '' }}">
                    <span style="width: 2.2rem"><x-rank-medal :rank="$row['rank']" /></span>
                    <x-avatar :user="$p" :size="42" />
                    <a href="/profile/{{ $p->id }}" class="fw-bold text-decoration-none flex-grow-1">{{ $p->name }}</a>
                    <span class="text-muted small d-none d-sm-inline">Level {{ $p->level }}</span>
                    <span class="fw-bold">{{ number_format($row['xp']) }} XP</span>
                </li>
            @empty
                <li class="list-group-item text-center text-muted py-4">
                    Chưa có ai trên bảng. Hãy là người đầu tiên!
                </li>
            @endforelse
        </ul>
    </div>
</section>

{{-- ================= MÔN HỌC ================= --}}
<section class="mb-5">
    <h2 class="section-title" id="subjects" data-aos="fade-up">Chọn môn học</h2>

    @auth
        @php $u = auth()->user(); @endphp
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex justify-content-between mb-1">
                            <strong>Level {{ $u->level }}</strong>
                            <small class="text-muted">{{ $u->xpIntoLevel() }} / {{ $u->xpNeededForNext() }} XP</small>
                        </div>
                        <div class="progress" style="height: 14px;">
                            <div class="progress-bar bg-warning" style="width: {{ $u->levelPercent() }}%"></div>
                        </div>
                        <small class="text-muted">Tổng: {{ number_format($u->xp) }} XP</small>
                    </div>
                    <div class="col-md-4 text-center mt-3 mt-md-0">
                        <div class="fs-2"><i class="bi bi-fire text-danger"></i></div>
                        <div class="fw-bold">{{ $u->currentStreak() }} ngày liên tiếp</div>
                    </div>
                </div>
            </div>
        </div>
    @endauth

    <x-filter-bar placeholder="Tìm môn học..." reset="/" :count="$subjects->count()">
        <div class="col-6 col-md-3">
            <select name="sort" class="form-select" onchange="this.form.submit()">
                <option value="name" @selected($sort === 'name')>Tên A → Z</option>
                <option value="questions" @selected($sort === 'questions')>Nhiều câu hỏi nhất</option>
                <option value="popular" @selected($sort === 'popular')>Được làm nhiều nhất</option>
            </select>
        </div>
    </x-filter-bar>

    <div class="row" data-live-results>   {{-- thẻ row chứa @forelse ($subjects ...) --}}
        @forelse ($subjects as $subject)
            <div class="col-md-6 col-lg-4 mb-3" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
    <div class="card shadow-sm h-100 hover-lift overflow-hidden subject-card">
        <x-subject-cover :subject="$subject" />
        <div class="card-body">
            <h5 class="card-title mb-1">{{ $subject->name }}</h5>
            <p class="card-text text-muted small">{{ \Illuminate\Support\Str::limit($subject->description, 90) }}</p>
            <span class="badge bg-body-secondary text-body"><i class="bi bi-patch-question me-1"></i>{{ $subject->questions_count }} câu</span>
            <span class="badge bg-body-secondary text-body"><i class="bi bi-people me-1"></i>{{ $subject->attempts_count }} lượt</span>
        </div>
        <div class="card-footer bg-transparent border-0 pb-3">
            @if ($subject->questions_count > 0)
                <a href="/quiz/{{ $subject->slug }}" class="btn btn-primary w-100">
                    <i class="bi bi-play-fill"></i> Làm bài
                </a>
            @else
                <button class="btn btn-secondary w-100" disabled>Sắp ra mắt</button>
            @endif
        </div>
    </div>
</div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary">Không tìm thấy môn học phù hợp.</div>
            </div>
        @endforelse
    </div>
</section>

{{-- ================= LỜI KÊU GỌI (chỉ khách) ================= --}}
@guest
    <section class="cta-band text-center mb-2" data-aos="zoom-in">
        <h3 class="fw-bold">Sẵn sàng chinh phục các môn IT?</h3>
        <p class="opacity-75 mb-4">Tạo tài khoản miễn phí và làm bài trắc nghiệm đầu tiên ngay hôm nay.</p>
        <a href="/register" class="btn btn-light btn-lg px-4 fw-semibold">Đăng ký ngay</a>
    </section>
@endguest
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
(() => {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Hiệu ứng hiện dần khi cuộn
    if (window.AOS) {
        AOS.init({ duration: 700, once: true, offset: 60, disable: reduce });
    }

    // Số đếm tăng dần khi cuộn tới
    const counters = document.querySelectorAll('[data-count]');

    function run(el) {
        const target = parseInt(el.dataset.count, 10) || 0;
        if (reduce || target === 0) return;

        const start = performance.now();
        const time  = 1200;

        const tick = now => {
            const t = Math.min((now - start) / time, 1);
            const eased = 1 - Math.pow(1 - t, 3);            // chậm dần ở cuối
            el.textContent = Math.round(target * eased).toLocaleString('vi-VN');
            if (t < 1) requestAnimationFrame(tick);
        };

        el.textContent = '0';
        requestAnimationFrame(tick);
    }

    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    run(e.target);
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.4 });

        counters.forEach(el => io.observe(el));
    }
})();
</script>
@endpush