@extends('layouts.app')

@section('title', 'Kết quả')

@section('content')
@php
    $reward  = session('reward');
    $total   = $attempt->total;
    $score   = $attempt->score;
    $percent = $total > 0 ? (int) round($score / $total * 100) : 0;
    $blank   = $attempt->answers->whereNull('option_id')->count();
    $wrong   = max(0, $total - $score - $blank);
    $circ    = 339.292;
    $offset  = round($circ * (1 - $percent / 100), 2);

    $message = match (true) {
        $percent === 100 => 'Hoàn hảo!',
        $percent >= 80   => 'Xuất sắc!',
        $percent >= 50   => 'Khá tốt, cố lên nữa nhé!',
        default          => 'Đừng nản, ôn lại rồi thử lần nữa!',
    };
@endphp

{{-- ===== Thẻ điểm ===== --}}
<div class="card shadow-sm text-center mb-4 fade-in result-card">
    <div class="card-body py-4">
        <div class="text-muted mb-2">{{ $attempt->subject->icon }} {{ $attempt->subject->name }}</div>

        <div class="score-ring-wrap mx-auto">
            <svg viewBox="0 0 120 120" class="score-ring" aria-hidden="true">
                <circle cx="60" cy="60" r="54" class="ring-bg"></circle>
                <circle cx="60" cy="60" r="54" id="ringBar"
                        class="ring-bar {{ $percent >= 50 ? 'ok' : 'bad' }}"
                        stroke-dasharray="{{ $circ }}" style="stroke-dashoffset: {{ $offset }}"></circle>
            </svg>
            <div class="ring-text">
                <div><span id="scoreNum" data-to="{{ $score }}">{{ $score }}</span><small>/{{ $total }}</small></div>
                <div class="ring-percent">{{ $percent }}%</div>
            </div>
        </div>

        <h4 class="fw-bold mt-3 mb-3">{{ $message }}</h4>

        <div class="d-flex justify-content-center flex-wrap gap-2 mb-4">
            <span class="badge bg-success-subtle text-success-emphasis fs-6 fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>{{ $score }} đúng</span>
            <span class="badge bg-danger-subtle text-danger-emphasis fs-6 fw-semibold"><i class="bi bi-x-circle-fill me-1"></i>{{ $wrong }} sai</span>
            @if ($blank > 0)
                <span class="badge bg-secondary-subtle text-secondary-emphasis fs-6 fw-semibold"><i class="bi bi-dash-circle-fill me-1"></i>{{ $blank }} bỏ trống</span>
            @endif
        </div>

        <div class="d-flex justify-content-center flex-wrap gap-2">
            <a href="/quiz/{{ $attempt->subject->slug }}" class="btn btn-primary"><i class="bi bi-arrow-repeat me-1"></i> Làm lại</a>
            @if ($score < $total)
                <a href="/attempts/{{ $attempt->id }}/retry" class="btn btn-warning"><i class="bi bi-journal-check me-1"></i> Làm lại câu sai</a>
            @endif
            <a href="/" class="btn btn-outline-secondary"><i class="bi bi-house me-1"></i> Trang chủ</a>
        </div>
    </div>
</div>

{{-- ===== Phần thưởng ===== --}}
@if ($reward)
    <div class="card shadow-sm mb-4 reward-card fade-in">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="reward-xp"><i class="bi bi-lightning-charge-fill"></i> +{{ $reward['xp'] }} XP</div>

                <div class="d-flex flex-wrap gap-2">
                    @if (!empty($reward['perfect']))
                        <span class="badge bg-warning-subtle text-warning-emphasis"><i class="bi bi-trophy-fill me-1"></i> Điểm tuyệt đối +{{ \App\Services\ProgressService::XP_PERFECT_BONUS }}</span>
                    @endif
                    @if ($reward['streak_bonus'] > 0)
                        <span class="badge bg-danger-subtle text-danger-emphasis"><i class="bi bi-fire me-1"></i> Chuỗi {{ $reward['streak'] }} ngày +{{ $reward['streak_bonus'] }}</span>
                    @endif
                    @if (!empty($reward['leveled_up']))
                        <span class="badge bg-primary-subtle text-primary-emphasis"><i class="bi bi-graph-up-arrow me-1"></i> Lên Level {{ $reward['level'] }}</span>
                    @endif
                </div>
            </div>

            @if (!empty($reward['new_rewards']))
                <div class="mt-3 small">
                    <i class="bi bi-gift-fill text-danger me-1"></i> Mở khóa:
                    <strong>{{ implode(', ', $reward['new_rewards']) }}</strong>
                    · <a href="/rewards">Xem kho phần thưởng</a>
                </div>
            @endif

            @if (!empty($reward['new_badges']))
                <div class="mt-2 small">
                    <i class="bi bi-award-fill text-warning me-1"></i> Huy hiệu mới:
                    <strong>{{ implode(', ', $reward['new_badges']) }}</strong>
                    · <a href="/me">Xem hồ sơ</a>
                </div>
            @endif
        </div>
    </div>
@endif

{{-- ===== Xem lại bài làm ===== --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0"><i class="bi bi-list-check me-2 text-primary"></i>Xem lại bài làm</h4>

    <div class="btn-group" role="group" aria-label="Lọc câu hỏi" id="reviewFilter">
        <button type="button" class="btn btn-sm btn-outline-primary active" data-filter="all">
            Tất cả <span class="badge bg-primary ms-1">{{ $total }}</span>
        </button>
        <button type="button" class="btn btn-sm btn-outline-success" data-filter="correct">
            <i class="bi bi-check-circle-fill me-1"></i>Đúng <span class="badge bg-success ms-1">{{ $score }}</span>
        </button>
        <button type="button" class="btn btn-sm btn-outline-danger" data-filter="wrong">
            <i class="bi bi-x-circle-fill me-1"></i>Sai <span class="badge bg-danger ms-1">{{ $wrong }}</span>
        </button>
        @if ($blank > 0)
            <button type="button" class="btn btn-sm btn-outline-secondary" data-filter="blank">
                <i class="bi bi-dash-circle-fill me-1"></i>Bỏ trống <span class="badge bg-secondary ms-1">{{ $blank }}</span>
            </button>
        @endif
    </div>
</div>

<div id="reviewList">

@foreach ($attempt->answers as $index => $answer)
    @php
        $state = !$answer->option_id ? 'blank' : ($answer->is_correct ? 'correct' : 'wrong');
    @endphp

    <div class="card shadow-sm mb-3 border-start border-4 border-{{ $answer->is_correct ? 'success' : 'danger' }} review-item"
         data-state="{{ $state }}">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <h6 class="mb-0">Câu {{ $index + 1 }}. {{ $answer->question->content }}</h6>
                <span class="badge bg-{{ $answer->is_correct ? 'success' : 'danger' }} flex-shrink-0">
                    {{ $answer->is_correct ? 'Đúng' : 'Sai' }}
                </span>
            </div>

            @foreach ($answer->question->options as $option)
                @php
                    $isChosen = $answer->option_id === $option->id;
                    [$icon, $class] = match (true) {
                        (bool) $option->is_correct => ['check-circle-fill', 'text-success fw-bold'],
                        $isChosen                  => ['x-circle-fill', 'text-danger'],
                        default                    => ['circle', 'text-muted'],
                    };
                @endphp
                <div class="{{ $class }} py-1">
                    <i class="bi bi-{{ $icon }} me-2"></i>{{ $option->content }}
                    @if ($isChosen) <small class="ms-1">(bạn chọn)</small> @endif
                </div>
            @endforeach

            @if (!$answer->option_id)
                <small class="text-muted d-block mt-1">Bạn chưa trả lời câu này.</small>
            @endif

            @if ($answer->question->explanation)
                <div class="alert alert-info mt-3 mb-0 py-2">
                    <i class="bi bi-lightbulb-fill me-1"></i> {{ $answer->question->explanation }}
                </div>
            @endif
        </div>
    </div>
@endforeach

</div> {{-- Đóng #reviewList --}}

<div id="reviewEmpty" class="text-center text-muted py-4 d-none">
    <i class="bi bi-emoji-smile fs-1 d-block mb-2"></i>
    Không có câu nào trong nhóm này.
</div>

{{-- ===== Hộp chúc mừng lên level ===== --}}
@if (!empty($reward['leveled_up']))
    <div class="modal fade" id="levelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center border-0 levelup-modal">
                <div class="modal-body py-4">
                    <div class="levelup-badge"><i class="bi bi-stars"></i></div>
                    <h5 class="fw-bold mt-3 mb-1">Chúc mừng!</h5>
                    <p class="text-muted mb-1">Bạn đã lên</p>
                    <div class="levelup-num">Level {{ $reward['level'] }}</div>
                    @if (!empty($reward['new_rewards']))
                        <p class="small mt-2 mb-0"><i class="bi bi-gift-fill text-danger me-1"></i>Mở khóa: {{ implode(', ', $reward['new_rewards']) }}</p>
                    @endif
                    <button class="btn btn-primary mt-3 px-4" data-bs-dismiss="modal">Tuyệt vời</button>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
<script>
(() => {
    const reduce  = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const levelUp = {{ !empty($reward['leveled_up']) ? 'true' : 'false' }};
    const perfect = {{ $percent === 100 && $total > 0 ? 'true' : 'false' }};

    // Vòng tròn điểm chạy từ 0 đến giá trị thật
    const bar = document.getElementById('ringBar');
    const target = bar.style.strokeDashoffset;

    if (!reduce) {
        bar.style.transition = 'none';
        bar.style.strokeDashoffset = '{{ $circ }}';
        bar.getBoundingClientRect();                 // ép trình duyệt ghi nhận trạng thái đầu
        bar.style.transition = '';
        requestAnimationFrame(() => { bar.style.strokeDashoffset = target; });
    }

    // Số điểm đếm lên
    const num = document.getElementById('scoreNum');
    const to  = parseInt(num.dataset.to, 10) || 0;

    if (!reduce && to > 0) {
        const t0 = performance.now();
        num.textContent = '0';
        const tick = now => {
            const t = Math.min((now - t0) / 1100, 1);
            num.textContent = Math.round(to * (1 - Math.pow(1 - t, 3)));
            if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    }

    // Pháo giấy
    function celebrate() {
        if (reduce || !window.confetti) return;

        const end = Date.now() + 1400;
        (function frame() {
            confetti({ particleCount: 5, angle: 60,  spread: 65, origin: { x: 0, y: 0.7 } });
            confetti({ particleCount: 5, angle: 120, spread: 65, origin: { x: 1, y: 0.7 } });
            if (Date.now() < end) requestAnimationFrame(frame);
        })();
    }

    if (levelUp) {
        setTimeout(() => {
            celebrate();
            new bootstrap.Modal(document.getElementById('levelModal')).show();
        }, 700);
    } else if (perfect) {
        setTimeout(celebrate, 700);
    }
})();
// Lọc câu đúng / sai / bỏ trống
(() => {
    const bar   = document.getElementById('reviewFilter');
    const items = [...document.querySelectorAll('.review-item')];
    const empty = document.getElementById('reviewEmpty');

    if (!bar) return;

    bar.addEventListener('click', e => {
        const btn = e.target.closest('[data-filter]');
        if (!btn) return;

        const f = btn.dataset.filter;

        bar.querySelectorAll('.btn').forEach(b => {
            b.classList.toggle('active', b === btn);
        });

        let shown = 0;

        items.forEach(el => {
            const ok = f === 'all' || el.dataset.state === f;

            el.classList.toggle('d-none', !ok);

            if (ok) shown++;
        });

        empty.classList.toggle('d-none', shown > 0);
    });
})();
</script>
@endpush