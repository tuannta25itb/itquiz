<?php

namespace App\Services;

use App\Models\RankingEntry;
use App\Models\RankingPeriod;
use App\Models\User;
use App\Models\XpLog;
use DomainException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RankingService
{
    const METRICS    = ['xp', 'level', 'streak'];
    const TOP_STORED = 100;
    public function __construct(private RankingAwardService $awards)
{
}

    // [user_id => điểm], đã sắp xếp giảm dần.
    // Không truyền $from: bảng "mọi thời đại" (đọc từ bảng users).
    // Có $from: tổng hợp từ xp_logs trong khoảng [$from, $to] (không có $to thì đến hiện tại).
    public function scores(string $metric, ?Carbon $from = null, ?Carbon $to = null): Collection
    {
        if ($from === null) {
            $column = ['xp' => 'xp', 'level' => 'level', 'streak' => 'best_streak'][$metric];

            return User::where('is_banned', false)
                ->where('hidden_from_ranking', false)
                ->where('xp', '>', 0)
                ->orderByDesc($column)
                ->orderByDesc('xp')
                ->orderBy('id')
                ->pluck($column, 'id')
                ->map(fn ($v) => (int) $v);
        }

        // $expr lấy từ mảng cố định, KHÔNG bao giờ từ dữ liệu người dùng gửi lên
        $expr = [
            'xp'     => 'SUM(xp_logs.amount)',
            'level'  => 'SUM(xp_logs.level_after - xp_logs.level_before)',
            'streak' => 'MAX(xp_logs.streak)',
        ][$metric];

        return XpLog::query()
            ->join('users', 'users.id', '=', 'xp_logs.user_id')
            ->where('users.is_banned', false)
            ->where('users.hidden_from_ranking', false)
            ->where('xp_logs.created_at', '>=', $from)
            ->when($to, fn ($q) => $q->where('xp_logs.created_at', '<=', $to))
            ->groupBy('xp_logs.user_id')
            ->selectRaw("xp_logs.user_id as uid, {$expr} as value")
            ->havingRaw("{$expr} > 0")
            ->orderByDesc('value')
            ->orderBy('uid')
            ->pluck('value', 'uid')
            ->map(fn ($v) => (int) $v);
    }

    // [user_id => hạng], điểm bằng nhau thì đồng hạng (1, 1, 3...)
    // [user_id => hạng], điểm bằng nhau thì đồng hạng, hạng kế tiếp liền số (1, 1, 1, 2, 3...)
public function ranks(Collection $scores): array
{
    $ranks = [];
    $prev  = null;
    $rank  = 0;

    foreach ($scores as $id => $value) {
        if ($value !== $prev) {
            $rank++;
            $prev = $value;
        }
        $ranks[$id] = $rank;
    }

    return $ranks;
}

    // Từ một ngày bất kỳ, tính kỳ chứa ngày đó: [khóa, bắt đầu, kết thúc]
    public function periodFor(string $type, Carbon $date): array
    {
        if ($type === 'week') {
            $start = $date->copy()->startOfWeek();
            $end   = $date->copy()->endOfWeek();
            $key   = sprintf('%d-W%02d', $start->isoWeekYear, $start->isoWeek);
        } else {
            $start = $date->copy()->startOfMonth();
            $end   = $date->copy()->endOfMonth();
            $key   = $start->format('Y-m');
        }

        return [$key, $start, $end];
    }

    public function isClosed(string $type, string $key): bool
    {
        return RankingPeriod::where('type', $type)->where('period_key', $key)->exists();
    }

    // Chốt kỳ chứa $date. Ném DomainException nếu chưa kết thúc hoặc đã chốt rồi.
    public function close(string $type, Carbon $date, ?User $by = null): RankingPeriod
    {
        [$key, $start, $end] = $this->periodFor($type, $date);

        if ($end->isFuture()) {
            throw new DomainException('Kỳ này chưa kết thúc, chưa thể chốt.');
        }

        if ($this->isClosed($type, $key)) {
            throw new DomainException('Kỳ này đã được chốt rồi. Muốn chốt lại hãy xóa kỳ cũ trước.');
        }

        return DB::transaction(function () use ($type, $key, $start, $end, $by) {
            $period = RankingPeriod::create([
                'type'       => $type,
                'period_key' => $key,
                'starts_on'  => $start->toDateString(),
                'ends_on'    => $end->toDateString(),
                'closed_by'  => $by?->id,
            ]);

            $now = now();

            foreach (self::METRICS as $metric) {
                $scores = $this->scores($metric, $start, $end);
                $ranks  = $this->ranks($scores);

                // Lấy hạng <= TOP_STORED (đồng hạng ở mốc cuối thì lấy hết)
                $top   = $scores->filter(fn ($value, $id) => $ranks[$id] <= self::TOP_STORED);
                $names = User::whereIn('id', $top->keys())->pluck('name', 'id');

                $rows = $top->map(fn ($value, $id) => [
                    'ranking_period_id' => $period->id,
                    'metric'            => $metric,
                    'position'          => $ranks[$id],
                    'user_id'           => $id,
                    'user_name'         => $names[$id] ?? '(không rõ)',
                    'value'             => $value,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ])->values()->all();

                foreach (array_chunk($rows, 500) as $chunk) {
                    RankingEntry::insert($chunk);
                }
            }
$this->awards->award($period);
            return $period;
        });
    }
}