<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnswerRequest;
use App\Models\Quiz;
use App\Http\Resources\QuizResultResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class QuizAttemptController extends Controller
{
	public function submit(AnswerRequest $request, Quiz $quiz): JsonResource
	{
		$user = Auth::guard('sanctum')->user();

		$validated = $request->validated();

		$quiz->load('questions.answers', 'difficulty');

		$score = 0;
		$maxScore = 0;

		foreach ($quiz->questions as $question) {
			$correctAnswerIds = $question->answers
				->where('is_correct', true)
				->pluck('id')
				->toArray();

			$maxScore += count($correctAnswerIds);

			$userAnswers = isset($validated['answers'][$question->id])
				? array_intersect(
					(array) $validated['answers'][$question->id],
					$question->answers->pluck('id')->toArray()
				)
				: [];

			$correctSelected = count(array_intersect($userAnswers, $correctAnswerIds));

			$score += $correctSelected;
		}

		$wrongCount = $maxScore - $score;

		$timeTaken = $request->input('time_taken');
		if ($user && $user->hasVerifiedEmail()) {
			$user->quizResults()->syncWithoutDetaching([
				$quiz->id => [
					'score'        => $score,
					'max_score'    => $maxScore,
					'time_taken'   => $timeTaken,
					'completed_at' => now(),
				],
			]);
		}

		return new QuizResultResource($quiz, $score, $maxScore, $wrongCount, $timeTaken);
	}
}
