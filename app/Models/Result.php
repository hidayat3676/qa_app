<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Result extends Model
{
    public static function fetchForUserAndSession($userId, $sessionId)
    {
        return self::where('user_id', $userId)
            ->where('session_id', $sessionId)
            ->get();
    }

    public static function saveAnswer(array $data)
    {
        return self::insert($data);
    }

    public static function fetchCountForUserAndSession($userId, $sessionId)
    {
        return DB::table('results')
            ->where('user_id', $userId)
            ->where('session_id', $sessionId)
            ->leftJoin('answers', 'results.answer_id', '=', 'answers.id')
            ->selectRaw("
        COUNT(CASE WHEN results.answer_id IS NULL THEN 1 END) as skipped,
        COUNT(CASE WHEN answers.is_correct = 1 THEN 1 END) as correct,
        COUNT(CASE WHEN answers.is_correct = 0 THEN 1 END) as wrong
    ")
            ->first();
    }

    public static function cleanByUserAndSession($userId, $sessionId)
    {
        return self::where('user_id', $userId)
            ->where('session_id', $sessionId)
            ->delete();
    }
}
