@extends('layouts.admin')

@section('title', 'Bảng điều khiển')

@section('content')
<x-admin-head icon="speedometer2" title="Bảng điều khiển"
:sub="'Chào ' . auth()->user()->shortName() . ', đây là tình hình của ' . config('app.name') . '.'"/>

{{-- ===== Thẻ thống kê ===== --}}
<div class="row g-3 mb-4">
    @foreach ([
        ['people',           'primary', 'Người dùng',   $stats['users'],     '+' . $stats['users_week'] . ' trong tuần này'],
        ['journal-bookmark', 'success', 'Môn học',      $stats['subjects'],  $stats['empty_subjects'] . ' môn chưa có câu hỏi'],
        ['patch-question',   'warning', 'Câu hỏi',      $stats['questions'], $stats['lessons'] . ' bài học video'],
        ['journal-check',    'danger',  'Lượt làm bài', $stats['attempts'],  '+' . $stats['attempts_today'] . ' hôm nay'],
    ] as [$icon, $color, $label, $value, $sub])
        <div class="col-6 col-xl-3">
            <div class="card admin-stat h-100" style="--c: var(--bs-{{ $color }})">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon" style="color: var(--c)"><i class="bi bi-{{ $icon }}"></i></span>
                    <div class="min-w-0">
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="num" data-count="{{ $value }}">{{ number_format($value) }}</div>
                        <div class="small text-muted text-truncate">{{ $sub }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- ===== Biểu đồ hàng 1 ===== --}}
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span><i class="bi bi-graph-up text-primary me-1"></i> Lượt làm bài 14 ngày qua</span>
                <span class="badge bg-success-subtle text-success-emphasis">
                    <i class="bi bi-bullseye me-1"></i>Độ chính xác trung bình {{ $stats['accuracy'] }}%
                </span>
            </div>
            <div class="card-body"><div class="chart-box"><canvas id="chAttempts"></canvas></div></div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-transparent"><i class="bi bi-pie-chart-fill text-warning me-1"></i> Độ khó câu hỏi</div>
            <div class="card-body"><div class="chart-box"><canvas id="chDifficulty"></canvas></div></div>
        </div>
    </div>
</div>

{{-- ===== Biểu đồ hàng 2 ===== --}}
<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-transparent"><i class="bi bi-person-plus-fill text-success me-1"></i> Người dùng mới 14 ngày qua</div>
            <div class="card-body"><div class="chart-box"><canvas id="chUsers"></canvas></div></div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-transparent"><i class="bi bi-bar-chart-fill text-danger me-1"></i> Môn được làm nhiều nhất</div>
            <div class="card-body"><div class="chart-box"><canvas id="chSubjects"></canvas></div></div>
        </div>
    </div>
</div>

{{-- ===== Lối tắt và bài làm gần đây ===== --}}
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-transparent"><i class="bi bi-lightning-charge-fill text-warning me-1"></i> Thao tác nhanh</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('admin.questions.create') }}" class="quick-link"><i class="bi bi-plus-circle"></i> Thêm câu hỏi</a>
                <a href="{{ route('admin.questions.import') }}" class="quick-link"><i class="bi bi-filetype-csv"></i> Nhập câu hỏi từ CSV</a>
                <a href="{{ route('admin.lessons.create') }}" class="quick-link"><i class="bi bi-play-btn"></i> Thêm bài học video</a>
                <a href="{{ route('admin.rankings.index') }}" class="quick-link"><i class="bi bi-trophy"></i> Chốt bảng xếp hạng</a>
                <a href="{{ route('admin.users.index') }}" class="quick-link"><i class="bi bi-people"></i> Quản lý người dùng</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header bg-transparent"><i class="bi bi-clock-history text-primary me-1"></i> Lượt làm bài gần đây</div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>Người dùng</th><th>Môn</th><th>Điểm</th><th class="text-end">Lúc</th></tr></thead>
                    <tbody>
                        @forelse ($recent as $a)
                            @php $pct = $a->total ? round($a->score / $a->total * 100) : 0; @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <x-avatar :user="$a->user" :size="30" />
                                        <span class="fw-semibold">{{ $a->user->name }}</span>
                                    </div>
                                </td>
                                <td>{{ $a->subject->name }}</td>
                                <td><span class="badge bg-{{ $pct >= 50 ? 'success' : 'danger' }}-subtle text-{{ $pct >= 50 ? 'success' : 'danger' }}-emphasis">{{ $a->score }}/{{ $a->total }}</span></td>
                                <td class="text-end text-muted small text-nowrap">{{ $a->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Chưa có lượt làm bài nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
(() => {
    const D      = @json($chart);
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const css    = v => getComputedStyle(document.documentElement).getPropertyValue(v).trim();
    let charts   = [];

    function build() {
        charts.forEach(c => c.destroy());
        charts = [];

        const brand  = css('--brand')   || '#4f46e5';
        const brand2 = css('--brand-2') || '#7c3aed';

        Chart.defaults.font.family = "'Be Vietnam Pro', system-ui, sans-serif";
        Chart.defaults.color       = css('--bs-secondary-color');
        Chart.defaults.borderColor = css('--bs-border-color');
        Chart.defaults.animation   = reduce ? false : { duration: 700 };

        const axes = (horizontal = false) => ({
            x: { grid: { display: horizontal }, ticks: horizontal ? { precision: 0 } : { maxRotation: 0, autoSkip: true, maxTicksLimit: 7 } },
            y: { beginAtZero: true, grid: { display: !horizontal }, ticks: horizontal ? {} : { precision: 0 } },
        });

        const base = { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } };

        // Lượt làm bài
        charts.push(new Chart(document.getElementById('chAttempts'), {
            type: 'line',
            data: { labels: D.labels, datasets: [{
                label: 'Lượt làm bài', data: D.attempts, borderColor: brand, borderWidth: 3,
                backgroundColor: 'rgba(79,70,229,.15)', fill: true, tension: .35,
                pointRadius: 3, pointHoverRadius: 6, pointBackgroundColor: brand,
            }] },
            options: { ...base, interaction: { mode: 'index', intersect: false }, scales: axes() },
        }));

        // Độ khó
        charts.push(new Chart(document.getElementById('chDifficulty'), {
            type: 'doughnut',
            data: { labels: ['Dễ', 'Trung bình', 'Khó'], datasets: [{
                data: D.difficulty, backgroundColor: ['#22c55e', '#f59e0b', '#ef4444'],
                borderWidth: 0, hoverOffset: 8,
            }] },
            options: { ...base, cutout: '68%', plugins: { legend: { display: true, position: 'bottom' } } },
        }));

        // Người dùng mới
        charts.push(new Chart(document.getElementById('chUsers'), {
            type: 'bar',
            data: { labels: D.labels, datasets: [{
                label: 'Người dùng mới', data: D.users, backgroundColor: brand2, borderRadius: 6, maxBarThickness: 26,
            }] },
            options: { ...base, scales: axes() },
        }));

        // Môn được làm nhiều nhất
        charts.push(new Chart(document.getElementById('chSubjects'), {
            type: 'bar',
            data: { labels: D.subjects.labels, datasets: [{
                label: 'Lượt làm', data: D.subjects.values, backgroundColor: '#ef4444', borderRadius: 6, maxBarThickness: 22,
            }] },
            options: { ...base, indexAxis: 'y', scales: axes(true) },
        }));
    }

    build();
    window.addEventListener('themechange', build);   // đổi sáng/tối thì vẽ lại cho đúng màu

    // Số đếm tăng dần
    document.querySelectorAll('[data-count]').forEach(el => {
        const to = parseInt(el.dataset.count, 10) || 0;
        if (reduce || to === 0) return;

        const t0 = performance.now();
        el.textContent = '0';
        const tick = now => {
            const t = Math.min((now - t0) / 1000, 1);
            el.textContent = Math.round(to * (1 - Math.pow(1 - t, 3))).toLocaleString('vi-VN');
            if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    });
})();
</script>
@endpush