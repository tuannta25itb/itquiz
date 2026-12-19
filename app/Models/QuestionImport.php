<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionImport extends Model
{
    protected $fillable = ['filename', 'question_count', 'imported_by'];

    public function questions()
    {
        return $this->hasMany(Question::class, 'import_id');
    }

    public function importer()
    {
        return $this->belongsTo(User::class, 'imported_by');
    }
}