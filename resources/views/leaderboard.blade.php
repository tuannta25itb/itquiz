@extends('layouts.app')

@section('title', 'Bảng xếp hạng')

@section('content')
@php
    $fmt = fn ($v) => match (true) {
        $metric === 'xp'    => number_format($v) . ' XP',
        $metric === 'level' => $period === 'all' ? 'Level ' . $v : '+' . $v . ' level',
        default             => $v . ' ngày',
    };

    $hint = match ($metric) {
        'xp'     => $period === 'all' ? 'Tổng XP từ trước đến nay.' : 'Tổng XP kiếm được trong kỳ.',
        'level'  => $period === 'all' ? 'Level hiện tại.' : 'Số level tăng thêm trong kỳ.',
        default  => $period === 'all' ? 'Chuỗi ngày liên tiếp dài nhất từng đạt.' : 'Chuỗi ngày dài nhất đạt được trong kỳ.',
    };

    $mi = ['xp' => 'star-fill', 'level' => 'award-fill', 'streak' => 'fire'];

    $hasPodium = $rows->count() >= 3;
    $podium    = $hasPodium ? $rows->take(3) : collect();
    $rest      = $hasPodium ? $rows->slice(3)->values() : $rows;
@endphp

<x-page-title icon="trophy-fill" color="warning" title="Bảng xếp hạng" :sub="$hint" />

<div class="d-flex flex-wrap gap-2 mb-3">
    <ul class="nav nav-pills">
        @foreach ($periods as $key => $label)
            <li class="nav-item">
                <a class="nav-link {{ $period === $key ? 'active' : '' }}"
                   href="{{ request()->fullUrlWithQuery(['period' => $key]) }}">{{ $label }}</a>
            </li>
        @endforeach
    </ul>

    <ul class="nav nav-pills ms-md-auto">
        @foreach ($metrics as $key => $label)
            <li class="nav-item">
                <a class="nav-link {{ $metric === $key ? 'active' : '' }}"
                   href="{{ request()->fullUrlWithQuery(['metric' => $key]) }}">
                    <i class="bi bi-{{ $mi[$key] }} me-1"></i>{{ $label }}
                </a>
            </li>
        @endforeach
    </ul>
</div>

@auth
    @if ($mine)
        <div class="alert alert-warning d-flex justify-content-between align-items-center">
            <span>Hạng của bạn: <strong class="fs-5">#{{ $mine['rank'] }}</strong> / {{ $total }} người</span>
            <strong>{{ $fmt($mine['value']) }}</strong>
        </div>
    @else
        <div class="alert alert-secondary">Bạn chưa có thành tích trong bảng này. Làm một bài để lên bảng nhé!</div>
    @endif
@endauth

{{-- Bục top 3 (thứ tự hiển thị: hạng 2, hạng 1, hạng 3) --}}
@if ($hasPodium)
    <div class="podium">
        @foreach ([1, 0, 2] as $i)
            @php $row = $podium[$i]; $p = $row['user']; @endphp
            <div class="podium-item podium-{{ $row['rank'] <= 3 ? $row['rank'] : 3 }}">
                <a href="/profile/{{ $p->id }}" class="text-decoration-none text-body d-block">
                    <x-avatar :user="$p" :size="$i === 0 ? 84 : 66" />
                    <div class="fw-bold text-truncate mt-2 px-1">{{ $p->name }}</div>
                    <div class="small text-muted">Level {{ $p->level }}</div>
                    <div class="fw-bold text-primary">{{ $fmt($row['value']) }}</div>
                </a>
                <div class="podium-base"><x-rank-medal :rank="$row['rank']" /></div>
            </div>
        @endforeach
    </div>
@endif

@if ($rest->isNotEmpty() || !$hasPodium)
    <div class="card shadow-sm">
        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:70px">Hạng</th>
                    <th>Người chơi</th>
                    <th class="d-none d-md-table-cell">Thông tin</th>
                    <th class="text-end">{{ $metrics[$metric] }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rest as $row)
                    @php $u = $row['user']; @endphp
                    <tr class="{{ auth()->id() === $u->id ? 'table-warning' : '' }}">
                        <td><x-rank-medal :rank="$row['rank']" /></td>
                        <td>
                            <a href="/profile/{{ $u->id }}" class="text-decoration-none fw-bold text-body d-inline-flex align-items-center gap-2">
                                <x-avatar :user="$u" :size="36" />
                                {{ $u->name }}
                            </a>
                        </td>
                        <td class="text-muted d-none d-md-table-cell">
                            Level {{ $u->level }} · <i class="bi bi-fire text-danger"></i> kỷ lục {{ $u->best_streak }} ngày
                        </td>
                        <td class="text-end fw-bold">{{ $fmt($row['value']) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-5">
                            <i class="bi bi-trophy fs-1 d-block mb-2"></i>
                            Chưa có ai trên bảng xếp hạng này.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endif

<p class="text-muted small mt-3">
    Bảng tuần tính từ thứ Hai, bảng tháng tính từ ngày 1. Đồng điểm thì đồng hạng.
</p>
@endsection