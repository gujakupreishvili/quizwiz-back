<?php

use App\Http\Controllers\auth\loginController;
use App\Http\Controllers\Auth\LogOutController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DifficultyController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StartQuizController;
use App\Http\Controllers\UserController;

Route::post('/register', [RegisterController::class, 'register']);

Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');

Route::post('/login', [loginController::class, 'login']);
Route::post('/logout', [LogOutController::class, 'logout'])->middleware('auth:sanctum');

Route::controller(PasswordResetController::class)->group(function (): void {
	Route::post('/forgot-password', 'forgotPassword');
	Route::post('/reset-password', 'resetPassword');
});

Route::controller(QuizAttemptController::class)
	->group(function () {
		Route::post('/quizzes/{quiz}/submit', 'submit');
	});
Route::controller(QuizController::class)->group(function (): void {
	Route::get('/quizzes', 'index')->name('quizzes.index');
	Route::get('/quizzes/{quiz}', 'show')->name('quizzes.show');
});
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/levels', [DifficultyController::class, 'index'])->name('levels.index');

Route::get('startQuiz/{quiz}', [StartQuizController::class, 'startQuiz']);
Route::middleware('auth:sanctum')->get('/user', [UserController::class, 'index']);
Route::get('/contact', [ContactController::class, 'index']);
