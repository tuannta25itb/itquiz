<?php

namespace Database\Seeders;

use App\Models\Reward;
use Illuminate\Database\Seeder;

class RewardSeeder extends Seeder
{
    public function run(): void
    {
        $rewards = [
            // type,       slug,      tên,             mở bằng, giá trị
            ['frame',      'bronze',  'Khung Đồng',    'level',  2],
            ['frame',      'silver',  'Khung Bạc',     'level',  5],
            ['frame',      'gold',    'Khung Vàng',    'level',  10],
            ['frame',      'diamond', 'Khung Kim cương', 'level', 15],
            ['frame',      'fire',    'Khung Lửa',     'streak', 7],
            ['frame',      'rainbow', 'Khung Cầu vồng', 'streak', 30],

            ['background', 'sunrise', 'Bình minh',     'level',  3],
            ['background', 'ocean',   'Đại dương',     'level',  7],
            ['background', 'forest',  'Rừng xanh',     'streak', 3],
            ['background', 'galaxy',  'Thiên hà',      'level',  12],
            ['background', 'aurora',  'Cực quang',     'streak', 14],
        ];

        foreach ($rewards as $i => [$type, $slug, $name, $unlockType, $value]) {
            Reward::updateOrCreate(
                ['slug' => $slug],
                [
                    'type'         => $type,
                    'name'         => $name,
                    'unlock_type'  => $unlockType,
                    'unlock_value' => $value,
                    'sort_order'   => $i,
                ]
            );
        }
    }
}