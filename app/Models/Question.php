<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Answer;
class Question extends Model
{
    public static function getQuestion(array $skips)
    {
        return self::with('answers')->whereNotIn('id', $skips)->inRandomOrder()->first();
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}
