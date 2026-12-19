@extends('layouts.app')

@section('title', 'Làm bài - ' . $subject->name)

@section('content')
<div class="mx-auto" style="max-width: 760px;">

    <div class="card shadow-sm mb-3 quiz-top">
        <div class="card-body py-3">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                <div class="d-flex align-items-center gap-2 min-w-0">
                    <span class="fs-3">{{ $subject->icon }}</span>
                    <div class="min-w-0">
                        <div class="fw-bold text-truncate">{{ $subject->name }}</div>
                        <small class="text-muted">{{ $preset->name }} · {{ $questions->count() }} câu</small>
                    </div>
                </div>
                <span class="badge bg-secondary fs-6 timer-badge flex-shrink-0" id="timer">--:--</span>
            </div>

            <div class="d-flex justify-content-between small text-muted mb-1">
                <span id="stepText">Câu 1/{{ $questions->count() }}</span>
                <span id="answeredText">Đã trả lời 0</span>
            </div>
            <div class="progress" style="height: 8px;">
                <div class="progress-bar" id="progressBar" style="width: 0%"></div>
            </div>
        </div>
    </div>

    <form action="/quiz/{{ $subject->slug }}" method="POST" id="quizForm">
        @csrf

        @foreach ($questions as $index => $question)
            <div class="card shadow-sm q-step d-none" data-index="{{ $index }}">
                <div class="card-body p-4">
                    <span class="badge bg-primary-subtle text-primary-emphasis mb-3">Câu {{ $index + 1 }}</span>
                    <h2 class="h5 mb-4">{{ $question->content }}</h2>

                    @foreach ($question->options->shuffle() as $option)
                        <div class="position-relative mb-2">
                            <input class="option-input" type="radio"
                                   name="answers[{{ $question->id }}]"
                                   value="{{ $option->id }}"
                                   id="opt{{ $option->id }}">
                            <label class="option-label d-flex align-items-center gap-3" for="opt{{ $option->id }}">
                                <span class="opt-key">{{ chr(64 + $loop->iteration) }}</span>
                                <span>{{ $option->content }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="d-flex justify-content-between align-items-center gap-2 mt-3">
            <button type="button" class="btn btn-outline-secondary" id="prevBtn">
                <i class="bi bi-arrow-left"></i> Trước
            </button>
            <div class="d-flex flex-wrap gap-1 justify-content-center flex-grow-1" id="dots"></div>
            <button type="button" class="btn btn-primary" id="nextBtn">Sau <i class="bi bi-arrow-right"></i></button>
            <button type="submit" class="btn btn-success d-none" id="submitBtn">
                <i class="bi bi-check2-circle"></i> Nộp bài
            </button>
        </div>
    </form>

    <p class="text-center text-muted small mt-3 mb-0 d-none d-md-block">
        Phím tắt: <kbd>1</kbd>–<kbd>4</kbd> chọn đáp án · <kbd>←</kbd> <kbd>→</kbd> chuyển câu
    </p>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const form      = document.getElementById('quizForm');
    const steps     = [...document.querySelectorAll('.q-step')];
    const dotsBox   = document.getElementById('dots');
    const prevBtn   = document.getElementById('prevBtn');
    const nextBtn   = document.getElementById('nextBtn');
    const submitBtn = document.getElementById('submitBtn');
    const timerEl   = document.getElementById('timer');
    const last      = steps.length - 1;
    let current = 0;
    let leaving = false;     // đang nộp bài: không hỏi "rời trang?" nữa

    const dots = steps.map((_, i) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'q-dot';
        b.textContent = i + 1;
        b.setAttribute('aria-label', 'Tới câu ' + (i + 1));
        b.onclick = () => show(i);
        dotsBox.appendChild(b);
        return b;
    });

    const isAnswered    = i => !!steps[i].querySelector('input:checked');
    const countAnswered = () => steps.filter((_, i) => isAnswered(i)).length;

    function show(i) {
        current = i;
        steps.forEach((s, idx) => s.classList.toggle('d-none', idx !== i));
        steps[i].classList.add('fade-in');

        document.getElementById('stepText').textContent = `Câu ${i + 1}/${steps.length}`;
        document.getElementById('progressBar').style.width = ((i + 1) / steps.length * 100) + '%';

        prevBtn.disabled = i === 0;
        nextBtn.classList.toggle('d-none', i === last);
        submitBtn.classList.toggle('d-none', i !== last);
        refresh();
    }

    function refresh() {
        document.getElementById('answeredText').textContent = `Đã trả lời ${countAnswered()}/${steps.length}`;
        dots.forEach((d, i) => {
            d.classList.toggle('answered', isAnswered(i));
            d.classList.toggle('current', i === current);
        });
    }

    prevBtn.onclick = () => current > 0 && show(current - 1);
    nextBtn.onclick = () => current < last && show(current + 1);

    // Chọn đáp án xong thì sang câu kế (nếu người dùng chưa tự chuyển câu)
    form.addEventListener('change', () => {
        refresh();
        const at = current;
        if (at < last) setTimeout(() => { if (current === at) show(at + 1); }, 350);
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'ArrowRight' && current < last) { e.preventDefault(); show(current + 1); }
        if (e.key === 'ArrowLeft' && current > 0)     { e.preventDefault(); show(current - 1); }

        const n = parseInt(e.key, 10);
        if (n >= 1 && n <= 4) {
            const radio = steps[current].querySelectorAll('input[type=radio]')[n - 1];
            if (radio) {
                radio.checked = true;
                radio.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }
    });

    form.addEventListener('submit', e => {
        const missing = steps.length - countAnswered();

        if (!leaving && missing > 0 && !confirm(`Bạn còn ${missing} câu chưa trả lời. Vẫn nộp bài?`)) {
            e.preventDefault();
            return;
        }

        leaving = true;
        submitBtn.disabled = true;   // chống bấm đúp
    });

    // Hỏi lại khi lỡ đóng tab hoặc F5 giữa chừng
    window.addEventListener('beforeunload', e => {
        if (!leaving && countAnswered() > 0) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    // Đồng hồ
    let seconds = {{ $timeLimit }};

    function renderTimer() {
        const m = String(Math.floor(seconds / 60)).padStart(2, '0');
        const s = String(seconds % 60).padStart(2, '0');
        timerEl.innerHTML = `<i class="bi bi-stopwatch me-1"></i>${m}:${s}`;
        timerEl.classList.toggle('timer-warn', seconds <= 30);
    }

    renderTimer();
    const interval = setInterval(() => {
        seconds--;
        renderTimer();

        if (seconds <= 0) {
            clearInterval(interval);
            leaving = true;
            form.submit();   // hết giờ: nộp luôn
        }
    }, 1000);

    show(0);
})();
</script>
@endpush