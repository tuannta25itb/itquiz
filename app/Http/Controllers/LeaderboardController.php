<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\RankingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaderboardController extends Controller
{
    const PERIODS = ['week' => 'Tuần này', 'month' => 'Tháng này', 'all' => 'Mọi thời đại'];
    const METRICS = ['xp' => 'XP', 'level' => 'Level', 'streak' => 'Chuỗi'];

    public function index(Request $request, RankingService $ranking)
    {
        $period = $request->query('period');
        $period = is_string($period) && isset(self::PERIODS[$period]) ? $period : 'all';

        $metric = $request->query('metric');
        $metric = is_string($metric) && isset(self::METRICS[$metric]) ? $metric : 'xp';

        $from = match ($period) {
            'week'  => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            default => null,
        };

        $scores = $ranking->scores($metric, $from);
        $ranks  = $ranking->ranks($scores);

        $top   = $scores->take(20);
        $users = User::with('frame')->whereIn('id', $top->keys())->get()->keyBy('id');

        $rows = $top->map(fn ($value, $id) => [
            'user'  => $users[$id],
            'value' => $value,
            'rank'  => $ranks[$id],
        ])->values();

        $mine = null;
        if (Auth::check() && isset($ranks[Auth::id()])) {
            $mine = ['rank' => $ranks[Auth::id()], 'value' => $scores[Auth::id()]];
        }

        return view('leaderboard', [
            'rows'    => $rows,
            'period'  => $period,
            'metric'  => $metric,
            'periods' => self::PERIODS,
            'metrics' => self::METRICS,
            'mine'    => $mine,
            'total'   => $scores->count(),
        ]);
    }
}