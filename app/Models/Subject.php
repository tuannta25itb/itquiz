<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'icon', 'cover_path'];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function attempts()
{
    return $this->hasMany(QuizAttempt::class);
}

public function lessons()
{
    return $this->hasMany(Lesson::class);
}

public function coverUrl(): ?string
{
    return $this->cover_path ? asset($this->cover_path) : null;
}

}
