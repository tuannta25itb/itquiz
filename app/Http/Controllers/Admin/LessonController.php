<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Subject;
use App\Support\Filters;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index(Request $request)
    {
        $kw        = Filters::text($request, 'q');
        $subjectId = Filters::id($request, 'subject_id');
        $status    = Filters::choice($request, 'status', ['active', 'inactive']);

        $lessons = Lesson::with('subject')
            ->when($kw !== '', function ($q) use ($kw) {
                $like = Filters::like($kw);
                $q->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('description', 'like', $like));
            })
            ->when($subjectId, fn ($q, $id) => $q->where('subject_id', $id))
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->orderBy('subject_id')
            ->orderBy('sort_order')
            ->paginate(12)
            ->withQueryString();

        $subjects = Subject::orderBy('name')->get();

        return view('admin.lessons.index', compact('lessons', 'subjects', 'subjectId', 'status'));
    }

    public function create()
    {
        return view('admin.lessons.form', [
            'lesson'   => new Lesson(['is_active' => true, 'sort_order' => 0]),
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Lesson::create($this->validated($request));

        return redirect()->route('admin.lessons.index')->with('success', 'Đã thêm bài học.');
    }

    public function edit(Lesson $lesson)
    {
        return view('admin.lessons.form', [
            'lesson'   => $lesson,
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Lesson $lesson)
    {
        $lesson->update($this->validated($request));

        return redirect()->route('admin.lessons.index')->with('success', 'Đã cập nhật bài học.');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        return redirect()->route('admin.lessons.index')->with('success', 'Đã xóa bài học.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'subject_id'  => 'required|exists:subjects,id',
            'title'       => 'required|string|max:200',
            'url'         => 'required|string|max:300',
            'description' => 'nullable|string|max:1000',
            'sort_order'  => 'required|integer|between:0,999',
        ], [
            'url.required' => 'Hãy dán link YouTube.',
        ]);

        $id = Lesson::parseYoutubeId($data['url']);

        if (!$id) {
            back()->withInput()->withErrors([
                'url' => 'Link không hợp lệ. Chỉ nhận link YouTube (youtube.com hoặc youtu.be).',
            ])->throwResponse();
        }

        return [
            'subject_id'  => $data['subject_id'],
            'title'       => $data['title'],
            'youtube_id'  => $id,
            'description' => $data['description'] ?? null,
            'sort_order'  => $data['sort_order'],
            'is_active'   => $request->boolean('is_active'),
        ];
    }
}