<?php

use App\Http\Controllers\auth\loginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [RegisterController::class, 'register']);

Route::get('/email/verify/{id}/{hash}', function (Request $request) {
    $user = \App\Models\User::findOrFail($request->route('id'));

    if (!hash_equals(sha1($user->getEmailForVerification()), (string) $request->route('hash'))) {
        return response()->json(['message' => 'Invalid verification link'], 403);
    }

    if ($user->hasVerifiedEmail()) {
        return response()->json(['message' => 'Email already verified'], 200);
    }

    $user->markEmailAsVerified();

    return response()->json([
        'message' => 'Email verified successfully! You can now login.'
    ], 200);
})->middleware('signed')->name('verification.verify');

Route::post('/login',[loginController::class, "login"] );