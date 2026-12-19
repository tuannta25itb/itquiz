@extends('layouts.app')

@section('title', 'Chọn đề - ' . $subject->name)

@section('content')
<div class="mx-auto" style="max-width: 780px;">

    <div class="card shadow-sm overflow-hidden mb-4 fade-in">
       <x-subject-cover :subject="$subject" ratio="21/9" />
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                <div>
                    <h3 class="mb-1">{{ $subject->name }}</h3>
                    <p class="text-muted mb-0">Môn này có <strong>{{ $available }}</strong> câu hỏi. Chọn chế độ và gói đề rồi bắt đầu.</p>
                </div>
                @if ($lessonCount > 0)
                    <a href="/learn?subject_id={{ $subject->id }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-play-circle me-1"></i> Học trước khi thi ({{ $lessonCount }} bài)
                    </a>
                @endif
            </div>
        </div>
    </div>

    <form method="GET" action="/quiz/{{ $subject->slug }}/play">

        <h6 class="mb-2"><span class="step-dot">1</span> Chế độ</h6>
        <div class="row g-2 mb-4">
            <div class="col-md-6 position-relative">
                <input class="option-input" type="radio" name="mode" value="exam" id="modeExam" checked>
                <label class="option-label h-100" for="modeExam">
                    <div class="d-flex align-items-center gap-3">
                        <span class="mode-icon bg-primary-subtle text-primary"><i class="bi bi-pencil-square"></i></span>
                        <div>
                            <strong>Thi</strong>
                            <small class="text-muted d-block">Có đồng hồ, xem đáp án sau khi nộp. Được cộng XP và chuỗi.</small>
                        </div>
                    </div>
                </label>
            </div>
            <div class="col-md-6 position-relative">
                <input class="option-input" type="radio" name="mode" value="practice" id="modePractice">
                <label class="option-label h-100" for="modePractice">
                    <div class="d-flex align-items-center gap-3">
                        <span class="mode-icon bg-success-subtle text-success"><i class="bi bi-book"></i></span>
                        <div>
                            <strong>Ôn tập</strong>
                            <small class="text-muted d-block">Biết đúng/sai ngay khi chọn, không giới hạn thời gian. Không cộng XP.</small>
                        </div>
                    </div>
                </label>
            </div>
        </div>

        <h6 class="mb-2"><span class="step-dot">2</span> Gói đề</h6>
        @forelse ($presets as $preset)
            @php
                $n    = $preset->questionsFor($available);
                $secs = $preset->secondsFor($n);
            @endphp
            <div class="position-relative mb-2">
                <input class="option-input" type="radio" name="preset"
                       value="{{ $preset->id }}" id="preset{{ $preset->id }}" @checked($loop->first)>
                <label class="option-label d-flex justify-content-between align-items-center"
                       for="preset{{ $preset->id }}">
                    <span>
                        <strong>{{ $preset->name }}</strong>
                        <small class="text-muted">· {{ $n }} câu ngẫu nhiên</small>
                        @if ($n < $preset->question_count)
                            <small class="text-warning">(môn chỉ có {{ $available }} câu)</small>
                        @endif
                    </span>
                    <span class="badge bg-body-secondary text-body">
                        <i class="bi bi-stopwatch me-1"></i>{{ sprintf('%d:%02d', intdiv($secs, 60), $secs % 60) }}
                    </span>
                </label>
            </div>
        @empty
            <div class="alert alert-warning">Chưa có gói đề nào. Hãy nhờ admin tạo gói đề.</div>
        @endforelse

        @if ($presets->isNotEmpty())
            <button class="btn btn-primary btn-lg w-100 mt-3">
                <i class="bi bi-play-fill me-1"></i> Bắt đầu
            </button>
        @endif
    </form>
</div>
@endsection