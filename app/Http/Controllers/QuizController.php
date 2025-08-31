<?php

namespace App\Http\Controllers;

use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Question;
class QuizController extends Controller
{
    public function fetchQuestion()
    {
        $userAttemptedQuestions = Result::fetchForUserAndSession(Auth::user()->getAuthIdentifier(), session()->getId());
        if ($userAttemptedQuestions) {
            $userAttemptedQuestionsIds = $userAttemptedQuestions->pluck('question_id')->toArray();
            $question = Question::getQuestion($userAttemptedQuestionsIds);

            return response()->json(['question' => $question, 'attempted' => count($userAttemptedQuestions)], 200);
        }

        return response()->json(['question' => null]);

    }

    public function result()
    {
        return Result::fetchCountForUserAndSession(Auth::user()->getAuthIdentifier(), session()->getId());
    }

    public function saveAnswer(Request $request)
    {
        $request->validate([
           'answer' => 'nullable|exists:answers,id',
           'qId' => 'required|exists:questions,id',
        ]);

        try {


            Result::saveAnswer([
                'user_id' => Auth::user()->getAuthIdentifier(),
                'question_id' => $request->input('qId'),
                'answer_id' => $request->input('answer'),
                'session_id' => session()->getId(),
            ]);

            return response()->json(['status' => 'success', 'message' => 'Answer added successfully.']);
        }catch (\Exception $exception){
            return response()->json(['status' => 'error', 'message' => $exception->getMessage()]);

        }

    }

    public function retake(Request $request)
    {
        try {

            Result::cleanByUserAndSession(Auth::user()->getAuthIdentifier(), session()->getId());

            return response()->json(['status' => 'success', 'message' => 'Quiz ready for re-take']);

        }catch (\Exception $exception){
            return response()->json(['status' => 'error', 'message' => $exception->getMessage()]);
        }

    }

}
