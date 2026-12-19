
@extends('layouts.app')

@section('title', 'Lịch sử làm bài')

@section('content')

<x-page-title
    icon="clock-history"
    title="Lịch sử làm bài"
    sub="Xem lại các bài bạn đã làm"
/>

{{-- Bộ lọc lịch sử --}}
<x-filter-bar
    placeholder="Tìm theo tên môn..."
    reset="/history"
    :count="$attempts->total()"
>
    <div class="col-6 col-md-2">
        <select name="subject_id" class="form-select">
            <option value="">Mọi môn</option>
            @foreach ($subjects as $s)
                <option value="{{ $s->id }}" @selected($subject === $s->id)>
                    {{ $s->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-6 col-md-2">
        <select name="result" class="form-select">
            <option value="">Mọi kết quả</option>
            <option value="perfect" @selected($result === 'perfect')>
                Tuyệt đối
            </option>
            <option value="pass" @selected($result === 'pass')>
                Từ 50% trở lên
            </option>
            <option value="fail" @selected($result === 'fail')>
                Dưới 50%
            </option>
        </select>
    </div>

    <div class="col-6 col-md-2">
        <input
            type="date"
            name="from"
            value="{{ $from }}"
            class="form-control"
            title="Từ ngày"
        >
    </div>

    <div class="col-6 col-md-2">
        <input
            type="date"
            name="to"
            value="{{ $to }}"
            class="form-control"
            title="Đến ngày"
        >
    </div>
</x-filter-bar>

{{-- Kết quả lọc --}}
<div data-live-results>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Môn học</th>
                        <th>Điểm</th>
                        <th>Thời gian</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($attempts as $attempt)
                        @php
                            $pct = $attempt->total
                                ? round($attempt->score / $attempt->total * 100)
                                : 0;
                        @endphp

                        <tr>
                            <td>
                                {{ $attempt->subject->icon }}
                                {{ $attempt->subject->name }}
                            </td>

                            <td style="min-width: 160px;">
                                <div class="d-flex align-items-center gap-2">
                                    <strong>
                                        {{ $attempt->score }}/{{ $attempt->total }}
                                    </strong>

                                    <div
                                        class="progress flex-grow-1"
                                        style="height: 6px;"
                                    >
                                        <div
                                            class="progress-bar {{ $pct >= 50 ? 'bg-success' : 'bg-danger' }}"
                                            style="width: {{ $pct }}%"
                                        ></div>
                                    </div>
                                </div>
                            </td>

                            <td class="text-nowrap">
                                {{ $attempt->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="text-end text-nowrap">
                                <a
                                    href="/attempts/{{ $attempt->id }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    <i class="bi bi-eye"></i>
                                    Xem
                                </a>

                                @if ($attempt->score < $attempt->total)
                                    <a
                                        href="/attempts/{{ $attempt->id }}/retry"
                                        class="btn btn-sm btn-outline-warning"
                                    >
                                        <i class="bi bi-journal-check"></i>
                                        Làm lại câu sai
                                    </a>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                {{ request()->except('page') ? 'Không có bài làm phù hợp.' : 'Bạn chưa làm bài nào.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Phân trang --}}
    <div class="mt-3">
        {{ $attempts->links() }}
    </div>

</div>

@endsection
