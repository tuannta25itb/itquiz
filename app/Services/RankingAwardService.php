<?php

namespace App\Services;

use App\Models\RankingEntry;
use App\Models\RankingPeriod;
use App\Models\RankingRule;
use App\Models\User;

class RankingAwardService
{
    // Trao thưởng cho một kỳ đã chốt. Trả về số huy hiệu và phần thưởng MỚI được trao.
    // Chạy lại nhiều lần không bị trùng.
    public function award(RankingPeriod $period): array
    {
        $rules = RankingRule::with('badge')
            ->where('is_active', true)
            ->whereIn('period_type', [$period->type, 'any'])
            ->get();

        $badges  = 0;
        $rewards = 0;

        foreach ($rules as $rule) {
            $userIds = RankingEntry::where('ranking_period_id', $period->id)
                ->where('metric', $rule->metric)
                ->where('position', '<=', $rule->max_position)
                ->whereNotNull('user_id')
                ->pluck('user_id')
                ->unique();

            if ($userIds->isEmpty()) {
                continue;
            }

            foreach (User::whereIn('id', $userIds)->get() as $user) {
                if ($rule->badge) {
                    $result = $user->badges()->syncWithoutDetaching([
                        $rule->badge_id => ['seen_at' => null],
                    ]);
                    $badges += count($result['attached']);
                }

                if ($rule->reward_id) {
                    $result = $user->grantedRewards()->syncWithoutDetaching([
                        $rule->reward_id => ['source' => 'rank'],
                    ]);
                    $rewards += count($result['attached']);
                }
            }
        }

        return ['badges' => $badges, 'rewards' => $rewards];
    }
}