<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionReview extends Model
{
    protected $fillable = [
        'user_id', 'question_id', 'is_mastered',
        'wrong_count', 'last_wrong_at', 'mastered_at',
    ];

    protected function casts(): array
    {
        return [
            'is_mastered'   => 'boolean',
            'last_wrong_at' => 'datetime',
            'mastered_at'   => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}