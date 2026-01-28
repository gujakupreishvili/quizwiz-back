<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Symfony\Component\HttpFoundation\JsonResponse;

class startQuizController extends Controller
{
	public function startQuiz(int $quizId): JsonResponse
	{
		$quiz = Quiz::with(['questions.answers'])->find($quizId);

		if (!$quiz) {
			return response()->json(['message' => 'Quiz not found'], 404);
		}
		return response()->json($quiz);
	}
}
