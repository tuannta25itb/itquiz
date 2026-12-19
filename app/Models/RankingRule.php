<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RankingRule extends Model
{
    const PERIODS = ['week' => 'mỗi tuần', 'month' => 'mỗi tháng', 'any' => 'mỗi tuần hoặc tháng'];
    const METRICS = ['xp' => 'XP', 'level' => 'Level', 'streak' => 'Chuỗi'];

    protected $fillable = ['name', 'period_type', 'metric', 'max_position', 'badge_id', 'reward_id', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function badge()
    {
        return $this->belongsTo(Badge::class);
    }

    public function reward()
    {
        return $this->belongsTo(Reward::class);
    }

    // Ví dụ: "Top 1 theo XP mỗi tuần"
    public function describe(): string
    {
        return sprintf(
            'Top %d theo %s %s',
            $this->max_position,
            self::METRICS[$this->metric] ?? $this->metric,
            self::PERIODS[$this->period_type] ?? $this->period_type
        );
    }
}