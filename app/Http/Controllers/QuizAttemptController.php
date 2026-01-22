<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnswerRequest;
use App\Models\Quiz;
use Symfony\Component\HttpFoundation\JsonResponse;

class QuizAttemptController extends Controller
{
	public function submit(AnswerRequest $request, Quiz $quiz): JsonResponse
	{
		$user = auth()->user();

		$validated = $request->validated();

		$quiz->load('questions.answers');

		$maxScore = $quiz->questions->sum('points');

		$score = 0;

		foreach ($quiz->questions as $question) {
			$correctAnswerId = $question->answers
				->firstWhere('is_correct', true)?->id;

			if (
				isset($validated['answers'][$question->id]) &&
				$validated['answers'][$question->id] == $correctAnswerId
			) {
				$score += $question->points;
			}
		}

		$timeTaken = $request->input('time_taken');

		$user->quizResults()->syncWithoutDetaching([
			$quiz->id => [
				'score'        => $score,
				'max_score'    => $maxScore,
				'time_taken'   => $timeTaken,
				'completed_at' => now(),
			],
		]);

		return response()->json([
			'status'    => 'completed',
			'score'     => $score,
			'max_score' => $maxScore,
		]);
	}
}
