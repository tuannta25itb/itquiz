@extends('layouts.admin')

@section('title', $period->label())

@section('content')
@php
    $fmt = fn ($v) => match ($metric) {
        'xp'    => number_format($v) . ' XP',
        'level' => '+' . $v . ' level',
        default => $v . ' ngày',
    };
@endphp

<a href="{{ route('admin.rankings.index') }}" class="text-decoration-none">← Danh sách kỳ đã chốt</a>

<h3 class="my-3">{{ $period->label() }}</h3>
<p class="text-muted">
    Chốt bởi {{ $period->closer?->name ?? 'hệ thống tự động' }} lúc {{ $period->created_at->format('d/m/Y H:i') }}.
</p>

<form method="POST" action="{{ route('admin.rankings.award', $period) }}" class="mb-3"
      onsubmit="return confirm('Trao thưởng theo các luật đang bật cho kỳ này? Ai đã nhận rồi sẽ không bị trao trùng.')">
    @csrf
    <button class="btn btn-outline-primary btn-sm">🎁 Trao thưởng lại theo luật</button>
</form>

<ul class="nav nav-pills mb-3">
    @foreach ($metrics as $key => $label)
        <li class="nav-item">
            <a class="nav-link {{ $metric === $key ? 'active' : '' }}"
               href="{{ route('admin.rankings.show', [$period, 'metric' => $key]) }}">{{ $label }}</a>
        </li>
    @endforeach
</ul>

<div class="card shadow-sm">
    <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th style="width:80px">Hạng</th><th>Người chơi</th><th class="text-end">Điểm</th></tr></thead>
        <tbody>
            @forelse ($entries as $e)
                <tr>
                    <td class="fs-5">{{ [1 => '🥇', 2 => '🥈', 3 => '🥉'][$e->position] ?? $e->position }}</td>
                    <td>
                        @if ($e->user)
                            <a href="{{ route('admin.users.edit', $e->user) }}" class="text-decoration-none fw-bold">
                                {{ $e->user_name }}
                            </a>
                            @if ($e->user->name !== $e->user_name)
                                <small class="text-muted">(nay là {{ $e->user->name }})</small>
                            @endif
                        @else
                            {{ $e->user_name }} <small class="text-muted">(tài khoản đã xóa)</small>
                        @endif
                    </td>
                    <td class="text-end fw-bold">{{ $fmt($e->value) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-4">Không có ai trên bảng này.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

<div class="mt-3">{{ $entries->links() }}</div>
@endsection