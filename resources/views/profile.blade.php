@extends('layouts.app')

@section('title', 'Hồ sơ ' . $user->name)

@section('content')
@php
    $own      = auth()->id() === $user->id;
    $unlocked = $badges->where('unlocked', true)->count();
@endphp


{{-- ===== Thẻ hồ sơ ===== --}}
<div class="card shadow-sm overflow-hidden mb-4 fade-in">

    {{-- Ảnh nền hồ sơ --}}
    <div class="profile-banner {{ $user->background ? $user->background->coverClass() : 'cover-default' }}"
         style="{{ $user->background?->coverStyle() }}">
    </div>

    <div class="card-body pt-0">

        {{-- Hàng avatar + tên + nút thao tác --}}
        <div class="d-flex flex-wrap align-items-end gap-3 profile-head">

            <div class="profile-avatar">
                <x-avatar :user="$user" :size="112" />
            </div>

            <div class="flex-grow-1 profile-info">
                <h1 class="h3 mb-0 text-body-emphasis d-flex align-items-center gap-2 flex-wrap">
                    {{ $user->name }}

                    @if ($user->role === 'admin')
                        <span class="badge bg-warning text-dark fs-6">Admin</span>
                    @endif
                </h1>
            </div>

            @if ($own)
                <div class="profile-actions d-flex gap-2 ms-auto">
                    <a href="/settings" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-gear"></i> Chỉnh sửa
                    </a>

                    <a href="/rewards" class="btn btn-sm btn-primary">
                        <i class="bi bi-gift"></i> Kho thưởng
                    </a>
                </div>
            @endif

        </div>

        {{-- Thông tin hồ sơ: nằm bên dưới hàng avatar + tên --}}
        <div class="profile-meta mt-3">

            <span class="meta-chip">
                <i class="bi bi-calendar3"></i>
                Tham gia {{ $user->created_at->format('d/m/Y') }}
            </span>

            <span class="meta-chip meta-fire">
                <i class="bi bi-fire"></i>
                Chuỗi kỷ lục {{ $user->best_streak }} ngày
            </span>

            @php
                $icons = [
                    'xp' => 'star-fill',
                    'level' => 'award-fill',
                    'streak' => 'fire'
                ];
            @endphp

            @foreach ($rankInfo as $m => $info)
                @if ($info)
                    <span class="meta-chip meta-rank {{ $info['rank'] <= 3 ? 'top' : '' }}"
                          title="Hạng {{ $info['rank'] }} trên {{ $info['total'] }} người theo {{ $info['label'] }}">

                        <i class="bi bi-{{ $info['rank'] <= 3 ? 'trophy-fill' : $icons[$m] }}"></i>

                        Top {{ $info['rank'] }} {{ $info['label'] }}
                    </span>
                @endif
            @endforeach

        </div>

        {{-- Giới thiệu --}}
        @if ($user->bio)
            <p class="mt-3 mb-0">{{ $user->bio }}</p>
        @endif

        {{-- Thanh tiến trình XP --}}
        <div class="mt-4">

            <div class="d-flex justify-content-between mb-1">
                <strong>Level {{ $user->level }}</strong>

                <small class="text-muted">
                    {{ $user->xpIntoLevel() }} /
                    {{ $user->xpNeededForNext() }} XP đến level {{ $user->level + 1 }}
                </small>
            </div>

            <div class="progress" style="height: 12px;">
                <div class="progress-bar bg-warning"
                     style="width: {{ $user->levelPercent() }}%">
                </div>
            </div>

        </div>

    </div>
</div>


{{-- ===== Thống kê ===== --}}
<div class="row g-3 mb-4">
    @foreach ([
        ['lightning-charge-fill', 'warning', 'Tổng XP',          number_format($user->xp)],
        ['fire',                  'danger',  'Chuỗi hiện tại',   $user->currentStreak() . ' ngày'],
        ['journal-check',         'primary', 'Lượt làm bài',     $overall['attempts']],
        ['bullseye',              'success', 'Độ chính xác',     $overall['accuracy'] . '%'],
    ] as [$icon, $color, $label, $value])
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm h-100 stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon text-{{ $color }}"><i class="bi bi-{{ $icon }}"></i></span>
                    <div>
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="fs-4 fw-bold lh-1">{{ $value }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- ===== Huy hiệu ===== --}}
<h2 class="h5 mb-3">
    <i class="bi bi-award-fill text-warning me-2"></i>Huy hiệu
    <small class="text-muted fs-6">{{ $unlocked }}/{{ $badges->count() }}</small>
</h2>

@if ($fresh->isNotEmpty())
    <div class="alert alert-warning">
        <i class="bi bi-stars me-1"></i> Bạn vừa mở khóa:
        <strong>{{ $fresh->pluck('name')->implode(', ') }}</strong>
    </div>
@endif

<div class="row g-3 mb-4">
    @foreach ($badges as $row)
        @php $b = $row['badge']; @endphp
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 text-center shadow-sm hover-lift {{ $row['unlocked'] ? '' : 'badge-locked' }}">
                <div class="card-body">
                    <div class="badge-art"><x-badge-icon :badge="$b" :size="56" /></div>
                    <div class="fw-bold mt-1">{{ $b->name }}</div>
                    <small class="text-muted d-block">{{ $b->descriptionText() }}</small>

                    @if ($row['unlocked'])
                        <small class="text-success d-block mt-1">
                            <i class="bi bi-check-circle-fill"></i> {{ $row['at']?->format('d/m/Y') }}
                        </small>
                    @elseif ($b->metric === 'ranking')
                        <small class="text-muted d-block mt-2"><i class="bi bi-lock-fill"></i> Chỉ trao khi đứng top</small>
                    @else
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar" style="width: {{ $b->threshold ? round($row['progress'] / $b->threshold * 100) : 0 }}%"></div>
                        </div>
                        <small class="text-muted">{{ number_format($row['progress']) }}/{{ number_format($b->threshold) }}</small>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- ===== Thống kê theo môn ===== --}}
<h2 class="h5 mb-3"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Thống kê theo môn</h2>
<div class="card shadow-sm">
    <div class="table-responsive">
    <table class="table mb-0 align-middle">
        <thead><tr><th>Môn</th><th>Số lượt</th><th>Điểm cao nhất</th><th style="min-width: 180px">Độ chính xác</th></tr></thead>
        <tbody>
            @forelse ($bySubject as $row)
                <tr>
                    <td>{{ $row['subject']->icon }} {{ $row['subject']->name }}</td>
                    <td>{{ $row['attempts'] }}</td>
                    <td>{{ round($row['best'] * 100) }}%</td>
                    <td>
                        <div class="progress" style="height: 18px;">
                            <div class="progress-bar {{ $row['accuracy'] >= 50 ? 'bg-success' : 'bg-danger' }}"
                                 style="width: {{ $row['accuracy'] }}%">{{ $row['accuracy'] }}%</div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Chưa có dữ liệu.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection