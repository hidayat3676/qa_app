<?php

use App\Http\Controllers\QuizController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::post('login', [UserController::class, 'login'])->name('login');

Route::group(['middleware' => ['web', 'auth']], function () {
    Route::get("fetch/question", [QuizController::class, 'fetchQuestion'])->name('fetch.question');
    Route::post("save/answer", [QuizController::class, 'saveAnswer'])->name('save.answer');
    Route::get("result", [QuizController::class, 'result'])->name('result');
    Route::get('retake', [QuizController::class, 'retake'])->name('retake');
});
