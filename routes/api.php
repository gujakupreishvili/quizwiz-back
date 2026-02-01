<?php

use App\Http\Controllers\auth\loginController;
use App\Http\Controllers\Auth\LogOutController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\StartQuizController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [RegisterController::class, 'register']);

Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');

Route::post('/login', [loginController::class, 'login']);
Route::post('/logout', [LogOutController::class, 'logout'])->middleware('auth:sanctum');

Route::controller(PasswordResetController::class)->group(function (): void {
	Route::post('/forgot-password', 'forgotPassword');
	Route::post('/reset-password', 'resetPassword');
});

Route::controller(QuizAttemptController::class)
	->middleware(['auth:sanctum', 'verified'])
	->group(function () {
		Route::post('/quizzes/{quiz}/submit', 'submit');
	});
Route::post('startQuiz/{quiz}', [StartQuizController::class, 'startQuiz']);
Route::middleware('auth:sanctum')->get('/user', [UserController::class, 'index']);
