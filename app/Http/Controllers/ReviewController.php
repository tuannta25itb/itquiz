<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuestionReview;
use App\Models\QuizAttempt;
use App\Models\Subject;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    const PER_ROUND = 20;

    // Sổ câu sai: gom theo môn
    public function index()
    {
        $uid = Auth::id();

        $scope = fn (bool $mastered) => fn ($q) => $q->whereHas(
            'reviews',
            fn ($r) => $r->where('user_id', $uid)->where('is_mastered', $mastered)
        );

        $subjects = Subject::withCount([
                'questions as open_count'     => $scope(false),
                'questions as mastered_count' => $scope(true),
            ])
            ->orderBy('name')
            ->get()
            ->filter(fn ($s) => $s->open_count + $s->mastered_count > 0)
            ->values();

        return view('review.index', ['subjects' => $subjects, 'perRound' => self::PER_ROUND]);
    }

    // Ôn các câu đang sai của một môn
    public function subject(Subject $subject)
    {
        $ids = QuestionReview::where('user_id', Auth::id())
            ->where('is_mastered', false)
            ->whereHas('question', fn ($q) => $q->where('subject_id', $subject->id))
            ->inRandomOrder()
            ->limit(self::PER_ROUND)
            ->pluck('question_id');

        return $this->start($subject, $ids, 'Không còn câu sai nào cần ôn trong môn này.');
    }

    // Làm lại các câu sai (và bỏ trống) của một bài đã làm
    public function attempt(QuizAttempt $attempt)
    {
        abort_if($attempt->user_id !== Auth::id(), 403);

        $ids = $attempt->answers()->where('is_correct', false)->pluck('question_id');

        return $this->start($attempt->subject, $ids, 'Bài này bạn không sai câu nào, quá tốt!');
    }

    private function start(Subject $subject, $ids, string $emptyMessage)
    {
        $questions = Question::with('options')
            ->where('subject_id', $subject->id)
            ->whereIn('id', $ids)
            ->get();

        if ($questions->isEmpty()) {
            return back()->with('error', $emptyMessage);
        }

        // Giống chế độ Ôn tập ở Bước 12: server ghi nhớ những câu đã phát
        session(["quiz_{$subject->id}" => [
            'preset_id'    => null,
            'mode'         => 'practice',
            'question_ids' => $questions->pluck('id')->all(),
        ]]);

        return view('quiz.practice', compact('subject', 'questions'));
    }
}