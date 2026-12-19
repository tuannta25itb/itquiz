<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizPreset extends Model
{
    protected $fillable = ['name', 'question_count', 'minutes', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class, 'preset_id');
    }

    // Số câu thực tế: không vượt quá số câu môn đang có
    public function questionsFor(int $available): int
    {
        return min($this->question_count, $available);
    }

    // Số giây cho số câu thực tế, giảm theo tỉ lệ nếu môn ít câu
   // Thời gian luôn đúng bằng số phút của gói, không giảm theo số câu thực tế
public function secondsFor(int $count): int
{
    return $this->minutes * 60;
}
}