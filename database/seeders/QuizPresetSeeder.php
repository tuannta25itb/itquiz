<?php

namespace Database\Seeders;

use App\Models\QuizPreset;
use Illuminate\Database\Seeder;

class QuizPresetSeeder extends Seeder
{
    public function run(): void
    {
        $presets = [
            ['Nhanh',       10, 5,  1],
            ['Tiêu chuẩn',  20, 10, 2],
            ['Thử thách',   30, 15, 3],
        ];

        foreach ($presets as [$name, $count, $minutes, $order]) {
            QuizPreset::firstOrCreate(
                ['name' => $name],
                ['question_count' => $count, 'minutes' => $minutes, 'sort_order' => $order]
            );
        }
    }
}