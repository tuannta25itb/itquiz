<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class RankingPeriod extends Model
{
    protected $fillable = ['type', 'period_key', 'starts_on', 'ends_on', 'closed_by'];

    protected function casts(): array
    {
        return ['starts_on' => 'date', 'ends_on' => 'date'];
    }

    public function entries()
    {
        return $this->hasMany(RankingEntry::class);
    }

    public function closer()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    // Nhãn dễ đọc: "Tuần 47/2026 (16/11 – 22/11)" hoặc "Tháng 11/2026"
    public static function makeLabel(string $type, Carbon $start, Carbon $end): string
    {
        return $type === 'week'
            ? sprintf('Tuần %d/%d (%s – %s)', $start->isoWeek, $start->isoWeekYear, $start->format('d/m'), $end->format('d/m'))
            : 'Tháng ' . $start->format('m/Y');
    }

    public function label(): string
    {
        return self::makeLabel($this->type, $this->starts_on, $this->ends_on);
    }
}