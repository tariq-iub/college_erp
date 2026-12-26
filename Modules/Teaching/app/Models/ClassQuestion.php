<?php

namespace Modules\Teaching\Models;

use Illuminate\Database\Eloquent\Model;

/** A multiple-choice question. The answer is the position of the correct option, from zero. */
class ClassQuestion extends Model
{
    protected $fillable = ['assessment_id', 'question', 'options', 'answer', 'marks'];

    protected function casts(): array
    {
        return ['options' => 'array', 'answer' => 'integer', 'marks' => 'float'];
    }
}
