<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\Subject;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // 14 ngày gần nhất, cũ đến mới
        $days = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $from = $days->first();

        $perDay = fn ($query) => $query->where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')
            ->groupByRaw('DATE(created_at)')
            ->pluck('c', 'd');

        $attemptsMap = $perDay(QuizAttempt::query());
        $usersMap    = $perDay(User::query());

        $series = fn ($map) => $days->map(fn ($d) => (int) ($map[$d->toDateString()] ?? 0))->all();

        $topSubjects = Subject::withCount('attempts')
            ->orderByDesc('attempts_count')
            ->limit(6)
            ->get();

        $difficulty = Question::selectRaw('difficulty, COUNT(*) as c')
            ->groupBy('difficulty')
            ->pluck('c', 'difficulty');

        $answered = (int) QuizAttempt::sum('total');
        $accuracy = $answered ? (int) round(QuizAttempt::sum('score') / $answered * 100) : 0;

        $stats = [
            'users'           => User::count(),
            'users_week'      => User::where('created_at', '>=', now()->startOfWeek())->count(),
            'subjects'        => Subject::count(),
            'empty_subjects'  => Subject::doesntHave('questions')->count(),
            'questions'       => Question::count(),
            'lessons'         => Lesson::count(),
            'attempts'        => QuizAttempt::count(),
            'attempts_today'  => QuizAttempt::where('created_at', '>=', now()->startOfDay())->count(),
            'accuracy'        => $accuracy,
        ];

        $chart = [
            'labels'     => $days->map(fn ($d) => $d->format('d/m'))->all(),
            'attempts'   => $series($attemptsMap),
            'users'      => $series($usersMap),
            'difficulty' => [
                (int) ($difficulty['easy'] ?? 0),
                (int) ($difficulty['medium'] ?? 0),
                (int) ($difficulty['hard'] ?? 0),
            ],
            'subjects'   => [
                'labels' => $topSubjects->pluck('name')->all(),
                'values' => $topSubjects->pluck('attempts_count')->map(fn ($v) => (int) $v)->all(),
            ],
        ];

        $recent = QuizAttempt::with('user', 'subject')->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'chart', 'recent'));
    }
}