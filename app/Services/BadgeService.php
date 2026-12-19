<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BadgeService
{
    // Giá trị thành tích của một người theo từng loại
    public function value(User $user, string $metric): int
    {
        return match ($metric) {
            'attempts' => $user->attempts()->count(),
            'perfect'  => $user->attempts()->where('total', '>', 0)->whereColumn('score', 'total')->count(),
            'subjects' => $user->attempts()->distinct()->count('subject_id'),
            'correct'  => (int) $user->attempts()->sum('score'),
            'streak'   => (int) $user->best_streak,
            'level'    => (int) $user->level,
            'xp'       => (int) $user->xp,
            default    => 0,
        };
    }

    // Cấp mọi huy hiệu mà người này đủ điều kiện nhưng chưa có.
    // $seen = true: người dùng đang xem kết quả nên coi như đã được báo.
    // Trả về danh sách huy hiệu vừa cấp.
    public function award(User $user, bool $seen = false): array
    {
        $owned = $user->badges()->pluck('badges.id')->all();

        $candidates = Badge::where('is_active', true)
            ->where('metric', '!=', Badge::RANKING)
        ->whereNotIn('id', $owned)
            ->orderBy('metric')
            ->orderBy('threshold')
            ->get();

        $values = [];   // mỗi loại chỉ tính một lần
        $new    = [];

        foreach ($candidates as $badge) {
            $values[$badge->metric] ??= $this->value($user, $badge->metric);

            if ($values[$badge->metric] >= $badge->threshold) {
                $user->badges()->attach($badge->id, ['seen_at' => $seen ? now() : null]);
                $new[] = $badge;
            }
        }

        return $new;
    }

    // Cấp bù một huy hiệu cho mọi người đã đủ điều kiện. Trả về số người được cấp.
    public function backfill(Badge $badge): int
    {
        if (!$badge->is_active || $badge->metric === Badge::RANKING) {
    return 0;
}

        $count = 0;

        User::chunkById(200, function ($users) use ($badge, &$count) {
            $has = DB::table('user_badges')
                ->where('badge_id', $badge->id)
                ->whereIn('user_id', $users->pluck('id'))
                ->pluck('user_id')
                ->all();

            foreach ($users as $user) {
                if (in_array($user->id, $has, true)) {
                    continue;
                }

                if ($this->value($user, $badge->metric) >= $badge->threshold) {
                    $user->badges()->attach($badge->id);   // seen_at = NULL: sẽ báo ở lần xem hồ sơ kế
                    $count++;
                }
            }
        });

        return $count;
    }
}