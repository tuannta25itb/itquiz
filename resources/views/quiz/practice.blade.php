@extends('layouts.app')

@section('title', 'Ôn tập - ' . $subject->name)

@section('content')
<div class="mx-auto" style="max-width: 720px;">

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h4 class="mb-0">
            {{ $subject->icon }} {{ $subject->name }}
            <span class="badge bg-info text-body fs-6">Ôn tập</span>
        </h4>
        <span class="small text-muted" id="scoreText">Đúng 0/0</span>
    </div>

    <div class="d-flex justify-content-between small text-muted mb-1">
        <span id="stepText">Câu 1/{{ $questions->count() }}</span>
    </div>
    <div class="progress mb-3" style="height: 8px;">
        <div class="progress-bar" id="progressBar" style="width: 0%"></div>
    </div>

    @foreach ($questions as $question)
        <div class="card shadow-sm q-step d-none" data-qid="{{ $question->id }}">
            <div class="card-body p-4">
                <h5 class="mb-4">{{ $question->content }}</h5>

                @foreach ($question->options->shuffle() as $option)
                    <button type="button" class="option-label w-100 text-start mb-2 bg-transparent text-body"
                            data-oid="{{ $option->id }}">{{ $option->content }}</button>
                @endforeach

                <div class="feedback alert d-none mt-3 mb-0"></div>
            </div>
        </div>
    @endforeach

    <div class="text-end mt-3">
        <button type="button" class="btn btn-primary d-none" id="nextBtn">Câu tiếp →</button>
    </div>

    <div class="card shadow-sm text-center d-none" id="summary">
        <div class="card-body py-4">
            <h5 class="text-muted">Kết quả ôn tập</h5>
            <h1 class="display-4 fw-bold" id="finalScore"></h1>
            <a href="/quiz/{{ $subject->slug }}" class="btn btn-primary">Ôn tập tiếp</a>
            <a href="/" class="btn btn-outline-secondary">Về trang chủ</a>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>
<script>
    const csrf     = '{{ csrf_token() }}';
    const checkUrl = '/quiz/{{ $subject->slug }}/check';
    const steps    = [...document.querySelectorAll('.q-step')];
    const nextBtn  = document.getElementById('nextBtn');
    const last     = steps.length - 1;
    let current = 0, correct = 0, done = 0;

    function show(i) {
        current = i;
        steps.forEach((s, idx) => s.classList.toggle('d-none', idx !== i));
        steps[i].classList.add('fade-in');
        document.getElementById('stepText').textContent = `Câu ${i + 1}/${steps.length}`;
        document.getElementById('progressBar').style.width = ((i + 1) / steps.length * 100) + '%';
        nextBtn.classList.add('d-none');
    }

    steps.forEach(step => {
        step.querySelectorAll('[data-oid]').forEach(btn => {
            btn.onclick = async () => {
                if (step.dataset.locked) return;
                step.dataset.locked = '1';

                const res = await fetch(checkUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        question_id: Number(step.dataset.qid),
                        option_id: Number(btn.dataset.oid),
                    }),
                });

                if (!res.ok) {
                    step.dataset.locked = '';
                    alert('Không kiểm tra được đáp án. Hãy tải lại trang và thử lại.');
                    return;
                }

                const r = await res.json();

                step.querySelectorAll('[data-oid]').forEach(b => b.disabled = true);
                btn.classList.add(r.is_correct ? 'is-correct' : 'is-wrong');
                step.querySelector(`[data-oid="${r.correct_id}"]`).classList.add('is-correct');

                const fb = step.querySelector('.feedback');
                fb.className = 'feedback alert mt-3 mb-0 ' + (r.is_correct ? 'alert-success' : 'alert-danger');
fb.replaceChildren();

const ic = document.createElement('i');
ic.className = 'bi me-2 ' + (r.is_correct ? 'bi-check-circle-fill' : 'bi-x-circle-fill');

const strong = document.createElement('strong');
strong.textContent = r.is_correct ? 'Chính xác! ' : 'Chưa đúng. ';

// Giải thích đưa vào bằng text node nên thẻ như <a> không bị biến thành HTML
fb.append(ic, strong, document.createTextNode(r.explanation ?? ''));
                done++;
                if (r.is_correct) correct++;
                document.getElementById('scoreText').textContent = `Đúng ${correct}/${done}`;

                nextBtn.innerHTML = current === last ? 'Xem kết quả <i class="bi bi-flag-fill"></i>' : 'Câu tiếp <i class="bi bi-arrow-right"></i>';
                nextBtn.classList.remove('d-none');
            };
        });
    });

    nextBtn.onclick = () => {
        if (current < last) return show(current + 1);

        steps.forEach(s => s.classList.add('d-none'));
        nextBtn.classList.add('d-none');
        document.getElementById('finalScore').textContent = `${correct}/${steps.length}`;
        document.getElementById('summary').classList.remove('d-none');
        if (correct === steps.length && window.confetti
    && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    confetti({ particleCount: 140, spread: 80, origin: { y: 0.6 } });
}
    };

    show(0);
</script>
@endsection