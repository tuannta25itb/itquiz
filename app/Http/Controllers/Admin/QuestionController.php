<?php

namespace App\Http\Controllers\Admin;

use App\Support\Filters;
use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
   public function index(Request $request)
{
    $kw         = Filters::text($request, 'q');
    $subjectId  = Filters::id($request, 'subject_id');
    $difficulty = Filters::choice($request, 'difficulty', ['easy', 'medium', 'hard']);

    $questions = Question::with('subject')
        ->when($kw !== '', fn ($q) => $q->where('content', 'like', Filters::like($kw)))
        ->when($subjectId, fn ($q, $id) => $q->where('subject_id', $id))
        ->when($difficulty !== '', fn ($q) => $q->where('difficulty', $difficulty))
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $subjects = Subject::orderBy('name')->get();

    return view('admin.questions.index', compact('questions', 'subjects', 'subjectId', 'difficulty'));
}

    public function create()
    {
        return view('admin.questions.form', [
            'question' => new Question(),
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $question = Question::create(
                Arr::only($data, ['subject_id', 'content', 'explanation', 'difficulty'])
            );

            foreach ($data['options'] as $i => $text) {
                $question->options()->create([
                    'content'    => $text,
                    'is_correct' => $i === (int) $data['correct'],
                ]);
            }
        });

        return redirect()->route('admin.questions.index')->with('success', 'Đã thêm câu hỏi.');
    }

    public function edit(Question $question)
    {
        $question->load('options');

        return view('admin.questions.form', [
            'question' => $question,
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Question $question)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data, $question) {
            $question->update(
                Arr::only($data, ['subject_id', 'content', 'explanation', 'difficulty'])
            );

            // Cập nhật đáp án tại chỗ (không xóa rồi tạo lại) để giữ nguyên lịch sử làm bài
            $existing = $question->options()->orderBy('id')->get();

            foreach ($data['options'] as $i => $text) {
                $attrs = [
                    'content'    => $text,
                    'is_correct' => $i === (int) $data['correct'],
                ];

                if (isset($existing[$i])) {
                    $existing[$i]->update($attrs);
                } else {
                    $question->options()->create($attrs);
                }
            }
        });

        return redirect()->route('admin.questions.index')->with('success', 'Đã cập nhật câu hỏi.');
    }

    public function destroy(Question $question)
    {
        $question->delete();

        return redirect()->route('admin.questions.index')->with('success', 'Đã xóa câu hỏi.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'subject_id'  => 'required|exists:subjects,id',
            'content'     => 'required|string',
            'explanation' => 'nullable|string',
            'difficulty'  => 'required|in:easy,medium,hard',
            'options'     => 'required|array|size:4',
            'options.*'   => 'required|string|max:255',
            'correct'     => 'required|integer|between:0,3',
        ]);
    }
}