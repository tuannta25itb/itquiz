<?php

namespace App\Http\Controllers;


use App\Support\Filters;
use App\Services\ReviewService;
use App\Models\QuizPreset;
use App\Services\ProgressService;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    

   // 1. Trang chọn chế độ và gói đề
public function choose(Subject $subject)
{
    $available = $subject->questions()->count();
$lessonCount = $subject->lessons()->where('is_active', true)->count();

    if ($available === 0) {
        return redirect('/')->with('error', 'Môn này chưa có câu hỏi nào.');
    }

    $presets = QuizPreset::where('is_active', true)->orderBy('sort_order')->get();

    return view('quiz.choose', compact('subject', 'available', 'presets', 'lessonCount'));
}

// 2. Bốc câu hỏi, ghi vào session, hiện trang làm bài
public function play(Request $request, Subject $subject)
{
    $data = $request->validate([
        'preset' => 'required|integer',
        'mode'   => 'required|in:exam,practice',
    ]);

    $preset = QuizPreset::where('is_active', true)->findOrFail($data['preset']);

    $questions = $subject->questions()
        ->with('options')
        ->inRandomOrder()
        ->take($preset->question_count)
        ->get();

    if ($questions->isEmpty()) {
        return redirect('/')->with('error', 'Môn này chưa có câu hỏi nào.');
    }

    // Server ghi nhớ: người này đang làm đề nào, những câu nào
    session(["quiz_{$subject->id}" => [
        'preset_id'    => $preset->id,
        'mode'         => $data['mode'],
        'question_ids' => $questions->pluck('id')->all(),
    ]]);

    if ($data['mode'] === 'practice') {
        return view('quiz.practice', compact('subject', 'questions'));
    }

    $timeLimit = $preset->secondsFor($questions->count());

    return view('quiz.show', compact('subject', 'questions', 'preset', 'timeLimit'));
}

// 3. Nộp bài (chế độ thi): chấm theo session, không tin dữ liệu từ trình duyệt
public function submit(Request $request, Subject $subject, ProgressService $progress, ReviewService $reviews)
{
    $key   = "quiz_{$subject->id}";
    $state = session($key);

    if (!$state || $state['mode'] !== 'exam') {
        return redirect("/quiz/{$subject->slug}")
            ->with('error', 'Phiên làm bài đã hết hạn hoặc đã được nộp. Hãy bắt đầu lại.');
    }

    $request->validate(['answers' => 'nullable|array']);
    $answers = $request->input('answers', []);

    $questions = Question::with('options')
        ->where('subject_id', $subject->id)
        ->whereIn('id', $state['question_ids'])
        ->get();

   $attempt = DB::transaction(function () use ($questions, $answers, $subject, $state, $reviews) {
        $attempt = QuizAttempt::create([
            'user_id'    => Auth::id(),
            'subject_id' => $subject->id,
            'preset_id'  => $state['preset_id'],
            'score'      => 0,
            'total'      => $questions->count(),
        ]);

        $score = 0;

        foreach ($questions as $question) {
            $chosenId  = $answers[$question->id] ?? null;
            $chosen    = $question->options->firstWhere('id', $chosenId);
            $isCorrect = $chosen && $chosen->is_correct;

            if ($isCorrect) {
                $score++;
            }

            $attempt->answers()->create([
                'question_id' => $question->id,
                'option_id'   => $chosen?->id,
                'is_correct'  => $isCorrect,
            ]);
            if ($chosen) {   // bỏ trống thì không ghi sổ
    $reviews->record(Auth::user(), $question->id, (bool) $isCorrect);
}
        }

        $attempt->update(['score' => $score]);

        return $attempt;
    });

    session()->forget($key); // dùng một lần: nộp xong là hết hiệu lực

    $reward = $progress->award(Auth::user(), $attempt);

    return redirect("/attempts/{$attempt->id}")->with('reward', $reward);
}

// 4. Chế độ ôn tập: kiểm tra một đáp án, trả về JSON
public function check(Request $request, Subject $subject, ReviewService $reviews)
{
    $data = $request->validate([
        'question_id' => 'required|integer',
        'option_id'   => 'required|integer',
    ]);

    $state = session("quiz_{$subject->id}");

    // Chỉ cho kiểm tra khi đang ôn tập VÀ câu đó đã được phát cho người này
    abort_unless(
        $state
            && $state['mode'] === 'practice'
            && in_array((int) $data['question_id'], $state['question_ids'], true),
        403
    );

    $question = Question::with('options')->findOrFail($data['question_id']);
    $chosen   = $question->options->firstWhere('id', (int) $data['option_id']);

    abort_if(!$chosen, 422);
$reviews->record(Auth::user(), $question->id, (bool) $chosen->is_correct);

    return response()->json([
        'is_correct'  => (bool) $chosen->is_correct,
        'correct_id'  => $question->options->firstWhere('is_correct', true)?->id,
        'explanation' => $question->explanation,
    ]);
}

    // 3. Trang kết quả
    public function result(QuizAttempt $attempt)
    {
        abort_if($attempt->user_id !== Auth::id(), 403);

        $attempt->load('subject', 'answers.question.options', 'answers.option');

        return view('quiz.result', compact('attempt'));
    }

    // 4. Lịch sử làm bài
       public function history(Request $request)
{
    $kw      = Filters::text($request, 'q');
    $subject = Filters::id($request, 'subject_id');
    $result  = Filters::choice($request, 'result', ['perfect', 'pass', 'fail']);
    $from    = Filters::date($request, 'from');
    $to      = Filters::date($request, 'to');

    $attempts = Auth::user()->attempts()
        ->with('subject')
        ->when($kw !== '', fn ($q) => $q->whereHas('subject', fn ($s) => $s->where('name', 'like', Filters::like($kw))))
        ->when($subject, fn ($q, $id) => $q->where('subject_id', $id))
        ->when($result === 'perfect', fn ($q) => $q->where('total', '>', 0)->whereColumn('score', 'total'))
        ->when($result === 'pass', fn ($q) => $q->where('total', '>', 0)->whereRaw('score * 2 >= total'))
        ->when($result === 'fail', fn ($q) => $q->where('total', '>', 0)->whereRaw('score * 2 < total'))
        ->when($from, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
        ->when($to, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $subjects = Subject::whereHas('attempts', fn ($q) => $q->where('user_id', Auth::id()))
        ->orderBy('name')->get();

    return view('quiz.history', compact('attempts', 'subjects', 'subject', 'result', 'from', 'to'));
}
}
