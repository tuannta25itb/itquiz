<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
     protected $fillable = ['subject_id', 'content', 'explanation', 'difficulty','import_id'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function options()
    {
        return $this->hasMany(Option::class);
    }

    public function reviews()
{
    return $this->hasMany(QuestionReview::class);
}
}
