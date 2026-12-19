<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RankingEntry extends Model
{
    protected $fillable = ['ranking_period_id', 'metric', 'position', 'user_id', 'user_name', 'value'];

    public function period()
    {
        return $this->belongsTo(RankingPeriod::class, 'ranking_period_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}