<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Symfony\Component\HttpFoundation\JsonResponse;

class StartQuizController extends Controller
{
	public function startQuiz(Quiz $quiz): JsonResponse
	{
		$quiz->load('questions.answers');
		return response()->json($quiz);
	}
}
