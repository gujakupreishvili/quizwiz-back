<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class QuizController extends Controller
{
	public function getAllQuiz(): JsonResponse
	{
		$userId = Auth::guard('sanctum')->id();

		$quizzes = Quiz::with(['categories', 'difficulty', 'results'])->get();

		$data = $quizzes->map(function ($quiz) use ($userId) {
			$status = 'Not Completed';
			$score = null;
			$maxScore = null;
			$timeTaken = null;

			if ($userId) {
				$result = $quiz->results
					->where('pivot.user_id', $userId)
					->first();

				if ($result && $result->pivot->completed_at) {
					$status = 'Completed';
					$score = $result->pivot->score;
					$maxScore = $result->pivot->max_score;
					$timeTaken = $result->pivot->time_taken;
				}
			}

			return [
				'id'          => $quiz->id,
				'title'       => $quiz->title,
				'image'       => $quiz->image ? asset('storage/' . $quiz->image) : null,
				'categories'  => $quiz->categories->pluck('name'),
				'status'      => $status,

				'score'       => $score,
				'max_score'   => $maxScore,
				'time_taken'  => $timeTaken,

				'duration'    => $quiz->duration,
				'total_users' => $quiz->results->count(),
				'difficulty'  => $quiz->difficulty?->name,
			];
		});

		return response()->json($data);
	}
}
