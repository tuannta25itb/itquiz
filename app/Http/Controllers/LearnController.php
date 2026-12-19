<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Subject;
use App\Support\Filters;
use Illuminate\Http\Request;

class LearnController extends Controller
{
    public function index(Request $request)
    {
        $kw        = Filters::text($request, 'q');
        $subjectId = Filters::id($request, 'subject_id');

        $lessons = Lesson::with('subject')
            ->where('is_active', true)
            ->when($kw !== '', function ($q) use ($kw) {
                $like = Filters::like($kw);
                $q->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('description', 'like', $like));
            })
            ->when($subjectId, fn ($q, $id) => $q->where('subject_id', $id))
            ->orderBy('subject_id')
            ->orderBy('sort_order')
            ->get();

        // Chỉ liệt kê môn có bài học đang bật
        $subjects = Subject::whereHas('lessons', fn ($q) => $q->where('is_active', true))
            ->orderBy('name')
            ->get();

        return view('learn.index', [
            'groups'    => $lessons->groupBy('subject_id'),
            'subjects'  => $subjects,
            'subjectId' => $subjectId,
            'total'     => $lessons->count(),
        ]);
    }

    public function show(Lesson $lesson)
    {
        abort_unless($lesson->is_active, 404);

        $siblings = Lesson::where('subject_id', $lesson->subject_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $pos  = $siblings->search(fn ($l) => $l->id === $lesson->id);
        $prev = $pos > 0 ? $siblings[$pos - 1] : null;
        $next = $siblings[$pos + 1] ?? null;

        return view('learn.show', [
            'lesson'   => $lesson->load('subject'),
            'siblings' => $siblings,
            'prev'     => $prev,
            'next'     => $next,
        ]);
    }
}