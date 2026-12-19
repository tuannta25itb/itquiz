<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Services\BadgeService;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            // slug,           tên,              icon, loại,      mốc
            ['khoi-dau',       'Khởi đầu',        '🎯', 'attempts', 1],
            ['cham-chi',       'Chăm chỉ',        '📚', 'attempts', 10],
            ['hoc-gia',        'Học giả',         '🎓', 'attempts', 50],
            ['hoan-hao',       'Hoàn hảo',        '💯', 'perfect',  1],
            ['bac-thay',       'Bậc thầy',        '👑', 'perfect',  5],
            ['huyen-thoai',    'Huyền thoại',     '🏆', 'perfect',  20],
            ['nha-tham-hiem',  'Nhà thám hiểm',   '🧭', 'subjects', 3],
            ['dung-100',       'Trăm câu đúng',   '✅', 'correct',  100],
            ['dung-500',       'Cao thủ',         '🧠', 'correct',  500],
            ['chuoi-3',        'Chuỗi 3 ngày',    '🔥', 'streak',   3],
            ['ben-bi',         'Bền bỉ',          '🔥', 'streak',   7],
            ['chuoi-30',       'Chuỗi 30 ngày',   '🌋', 'streak',   30],
            ['len-cap',        'Lên cấp',         '⭐', 'level',    5],
            ['level-10',       'Chuyên gia',      '🌟', 'level',    10],
            ['nghin-xp',       'Nghìn XP',        '💎', 'xp',       1000],
        ];

        foreach ($badges as [$slug, $name, $icon, $metric, $threshold]) {
            Badge::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'icon' => $icon, 'metric' => $metric, 'threshold' => $threshold]
            );
        }

        // Cấp bù cho người dùng hiện có
        $service = app(BadgeService::class);
        Badge::all()->each(fn ($b) => $service->backfill($b));
    }
}