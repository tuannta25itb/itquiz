<?php

namespace App\Services;

use App\Models\AdminAdjustment;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AdjustmentService
{
    const FIELDS = ['xp', 'level', 'streak', 'best_streak'];

    // Đặt level / chuỗi / chuỗi kỷ lục
    public function setProgress(User $user, User $admin, array $data): void
    {
        $new = ['best_streak' => (int) $data['best_streak']];

        // Chỉ đụng tới XP khi level THẬT SỰ đổi
        if ((int) $data['level'] !== (int) $user->level) {
            $new['xp'] = User::xpForLevel((int) $data['level']);
        }

        // Chỉ đụng tới chuỗi khi chuỗi THẬT SỰ đổi
        if ((int) $data['streak'] !== (int) $user->streak) {
            $new['streak'] = (int) $data['streak'];
            $new['last_active_date'] = $new['streak'] > 0 ? Carbon::today() : null;
        }

        $this->apply($user, $admin, $new, $data['reason'] ?? null);
    }

    // Cộng hoặc trừ XP (số âm là trừ), XP không xuống dưới 0
    public function addXp(User $user, User $admin, int $delta, ?string $reason): void
    {
        $this->apply($user, $admin, ['xp' => max(0, (int) $user->xp + $delta)], $reason);
    }

    private function apply(User $user, User $admin, array $new, ?string $reason): void
    {
        DB::transaction(function () use ($user, $admin, $new, $reason) {
            // 1. Chụp giá trị cũ
            $old = [];
            foreach (self::FIELDS as $field) {
                $old[$field] = (int) $user->{$field};
            }

            // 2. Áp dụng thay đổi; XP đổi thì level tính lại từ XP
            $user->forceFill($new);

            if (array_key_exists('xp', $new)) {
                $user->level = User::levelForXp((int) $user->xp);
            }

            $user->save();

            // 3. Ghi nhật ký cho từng trường thật sự thay đổi
            foreach (self::FIELDS as $field) {
                if ($old[$field] !== (int) $user->{$field}) {
                    AdminAdjustment::create([
                        'user_id'   => $user->id,
                        'admin_id'  => $admin->id,
                        'field'     => $field,
                        'old_value' => $old[$field],
                        'new_value' => (int) $user->{$field},
                        'reason'    => $reason ?: null,
                    ]);
                }
            }

            // 4. Gỡ khung/nền không còn đủ điều kiện (khi bị giáng cấp)
            $user->load('frame', 'background');

            foreach (['frame', 'background'] as $slot) {
                if ($user->{$slot} && !$user->{$slot}->isUnlockedBy($user)) {
                    $user->forceFill([$slot . '_id' => null])->save();
                }
            }
            app(BadgeService::class)->award($user);   // admin chỉnh điểm cũng có thể mở khóa huy hiệu
        });
    }
}