<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = ['user_id', 'subject_id', 'preset_id', 'score', 'total'];

public function preset()
{
    return $this->belongsTo(QuizPreset::class, 'preset_id');
}

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function answers()
    {
        return $this->hasMany(AttemptAnswer::class);
    }
}
