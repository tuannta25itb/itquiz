<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Services\BadgeService;
use App\Services\RankingService;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function me()
    {
        return redirect('/profile/' . Auth::id());
    }

  public function show(User $user, BadgeService $badgeService, RankingService $ranking)
{
    abort_if($user->is_banned, 404);

    $attempts = $user->attempts()->with('subject')->get();

    // Thống kê theo từng môn
    $bySubject = $attempts->groupBy('subject_id')->map(function ($group) {
        $score = $group->sum('score');
        $total = $group->sum('total');

        return [
            'subject'  => $group->first()->subject,
            'attempts' => $group->count(),
            'best'     => $group->max(fn ($a) => $a->total ? $a->score / $a->total : 0),
            'accuracy' => $total ? round($score / $total * 100) : 0,
        ];
    })->sortByDesc('attempts')->values();

    $overall = [
        'attempts' => $attempts->count(),
        'correct'  => $attempts->sum('score'),
        'answered' => $attempts->sum('total'),
    ];
    $overall['accuracy'] = $overall['answered']
        ? round($overall['correct'] / $overall['answered'] * 100)
        : 0;

    // Huy hiệu: tất cả huy hiệu đang bật, đánh dấu cái nào đã đạt
    $owned  = $user->badges()->get()->keyBy('id');
    $values = [];

    $badges = Badge::where('is_active', true)
        ->orderBy('metric')->orderBy('threshold')
        ->get()
        ->map(function ($badge) use ($owned, $user, $badgeService, &$values) {
            $values[$badge->metric] ??= $badgeService->value($user, $badge->metric);

            return [
                'badge'    => $badge,
                'unlocked' => $owned->has($badge->id),
                'at'       => $owned->get($badge->id)?->pivot->created_at,
                'progress' => min($values[$badge->metric], $badge->threshold),
            ];
        });

    // Huy hiệu vừa mở khóa mà chủ hồ sơ chưa được báo
    $fresh = collect();
    if (Auth::id() === $user->id) {
        $fresh = $user->badges()->wherePivotNull('seen_at')->get();

        if ($fresh->isNotEmpty()) {
            DB::table('user_badges')->where('user_id', $user->id)->whereNull('seen_at')
                ->update(['seen_at' => now()]);
        }
    }
// Hạng của người này ở 3 tiêu chí (mọi thời đại); null nếu không nằm trên bảng
$rankInfo = [];

foreach (['xp' => 'XP', 'level' => 'Level', 'streak' => 'Chuỗi'] as $m => $label) {
    $scores = $ranking->scores($m);
    $ranks  = $ranking->ranks($scores);

    $rankInfo[$m] = isset($ranks[$user->id])
        ? [
            'label' => $label,
            'rank'  => $ranks[$user->id],
            'total' => $scores->count()
        ]
        : null;
}
    return view('profile', [
        'user'      => $user,
        'bySubject' => $bySubject,
        'overall'   => $overall,
        'badges'    => $badges,
        'fresh'     => $fresh,
        'rankInfo'  => $rankInfo,
    ]);
}
}