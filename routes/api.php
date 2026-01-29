<?php

use App\Http\Controllers\auth\loginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DifficultyController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StartQuizController;

Route::post('/register', [RegisterController::class, 'register']);

Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');

Route::post('/login', [loginController::class, 'login']);

Route::controller(PasswordResetController::class)->group(function (): void {
	Route::post('/forgot-password', 'forgotPassword');
	Route::post('/reset-password', 'resetPassword');
});

Route::controller(QuizAttemptController::class)
	->middleware(['auth:sanctum', 'verified'])
	->group(function () {
		Route::post('/quizzes/{quiz}/submit', 'submit');
	});
Route::controller(QuizController::class)->group(function (): void {
	Route::get('/quizzes', 'index')->name('quiizzes.index');
	Route::get('quizzes/{quiz}', 'show')->name('quizzes.show');
	Route::get('/quizzes', 'filter')->name('quizzes.filter');
});

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/levels', [DifficultyController::class, 'index'])->name('levels.index');

Route::post('startQuiz/{quiz}', [StartQuizController::class, 'startQuiz']);
