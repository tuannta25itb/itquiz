<?php

namespace App\Services;

use App\Models\XpLog;
use App\Models\Reward;
use Illuminate\Support\Facades\DB;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Carbon;

class ProgressService
{
    const XP_PER_CORRECT = 10;
    const XP_PERFECT_BONUS = 20;
    const XP_STREAK_STEP = 5;
    const MAX_STREAK_BONUS_DAYS = 7;

    public function __construct(private BadgeService $badges)
{
}

   public function award(User $user, QuizAttempt $attempt): array
{
    return DB::transaction(function () use ($user, $attempt) {
        $oldLevel = $user->level;
        $oldBest = $user->best_streak;

        // 1. Cập nhật streak
        $streakBonus = 0;
        $last = $user->last_active_date;

        if (!$last || !$last->isToday()) {
            $user->streak = ($last && $last->isYesterday()) ? $user->streak + 1 : 1;
            $user->last_active_date = Carbon::today();
            $user->best_streak = max($user->best_streak, $user->streak);

            $streakBonus = min($user->streak, self::MAX_STREAK_BONUS_DAYS) * self::XP_STREAK_STEP;
        }

        // 2. Tính XP
        $perfect = $attempt->total > 0 && $attempt->score === $attempt->total;

        $xp = $attempt->score * self::XP_PER_CORRECT;
        if ($perfect) {
            $xp += self::XP_PERFECT_BONUS;
        }
        $xp += $streakBonus;

        // 3. Cộng XP, tính lại level, lưu
        $user->xp += $xp;
        $user->level = User::levelForXp($user->xp);
        $user->save();
        $beforeIds  = Reward::unlockedFor($oldLevel, $oldBest)->pluck('id');
$newRewards = Reward::unlockedFor($user->level, $user->best_streak)
    ->whereNotIn('id', $beforeIds)
    ->orderBy('sort_order')
    ->pluck('name')
    ->all();
$newBadges = $this->badges->award($user, true);
        // 4. Ghi nhật ký (bỏ qua nếu không có XP nào)
        if ($xp > 0) {
            XpLog::create([
                'user_id'         => $user->id,
                'quiz_attempt_id' => $attempt->id,
                'amount'          => $xp,
                'level_before'    => $oldLevel,
                'level_after'     => $user->level,
                'streak'          => $user->streak,
            ]);
        }

        return [
            'xp'           => $xp,
            'streak_bonus' => $streakBonus,
            'streak'       => $user->streak,
            'perfect'      => $perfect,
            'leveled_up'   => $user->level > $oldLevel,
            'level'        => $user->level,
            'new_rewards'  => $newRewards,
            'new_badges'   => collect($newBadges)->pluck('name')->all(),
        ];
    });
}
}