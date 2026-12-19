<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\Subject;
use App\Models\User;
use App\Services\RankingService;
use App\Support\Filters;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request, RankingService $ranking)
    {
        $kw   = Filters::text($request, 'q');
        $sort = Filters::choice($request, 'sort', ['name', 'questions', 'popular'], 'name');

        $subjects = Subject::withCount(['questions', 'attempts'])
            ->when($kw !== '', function ($q) use ($kw) {
                $like = Filters::like($kw);
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('description', 'like', $like));
            })
            ->when($sort === 'questions', fn ($q) => $q->orderByDesc('questions_count'))
            ->when($sort === 'popular', fn ($q) => $q->orderByDesc('attempts_count'))
            ->orderBy('name')
            ->get();

        // Số liệu giới thiệu
        $stats = [
            'subjects'  => Subject::count(),
            'questions' => Question::count(),
            'users'     => User::where('is_banned', false)->count(),
            'attempts'  => QuizAttempt::count(),
        ];

        // Top 5 người chơi theo XP (mọi thời đại)
        $scores = $ranking->scores('xp')->take(5);
        $ranks  = $ranking->ranks($scores);
        $people = User::with('frame')->whereIn('id', $scores->keys())->get()->keyBy('id');

        $top = $scores->map(fn ($xp, $id) => [
            'user' => $people[$id],
            'xp'   => $xp,
            'rank' => $ranks[$id],
        ])->values();

        return view('home', compact('subjects', 'sort', 'stats', 'top'));
    }
}