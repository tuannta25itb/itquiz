<?php

namespace App\Console\Commands;

use App\Services\RankingService;
use Illuminate\Console\Command;

class CloseRankings extends Command
{
    protected $signature = 'ranking:close';

    protected $description = 'Chốt bảng xếp hạng tuần trước và tháng trước (bỏ qua kỳ đã chốt)';

    public function handle(RankingService $ranking): int
    {
        $targets = [
            'week'  => now()->subWeek(),
            'month' => now()->subMonthNoOverflow(),
        ];

        foreach ($targets as $type => $date) {
            [$key] = $ranking->periodFor($type, $date);

            if ($ranking->isClosed($type, $key)) {
                $this->line("Đã chốt từ trước: {$type} {$key}");
                continue;
            }

            $ranking->close($type, $date);
            $this->info("Đã chốt: {$type} {$key}");
        }

        return self::SUCCESS;
    }
}