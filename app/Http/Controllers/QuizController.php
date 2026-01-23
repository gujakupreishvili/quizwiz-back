<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class QuizController extends Controller
{
	public function index(): JsonResponse
	{
		$userId = Auth::guard('sanctum')->id();

		$quizzes = Quiz::with(['categories', 'difficulty', 'results'])->get();

		$data = $quizzes->map(function (Quiz $quiz) use ($userId): array {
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

	public function show(int $quizId): JsonResponse
	{
		$userId = Auth::guard('sanctum')->id();

		$quiz = Quiz::with(['categories', 'difficulty', 'results', 'questions'])->find($quizId);
		if (!$quiz) {
			return response()->json(['message' => 'Quiz not found'], 404);
		}

		$userResult = $quiz->results->where('pivot.user_id', $userId)->first();
		$status = $userResult?->pivot->completed_at ? 'Completed' : 'Not Completed';

		$categoryIds = $quiz->categories->pluck('id')->toArray();

		$similarQuizzes = Quiz::with('categories')
			->where('id', '!=', $quizId)
			->whereDoesntHave('results', fn (Builder $q): Builder => $q->where('user_id', $userId))
			->whereHas('categories', fn (Builder $q): Builder => $q->whereIn('categories.id', $categoryIds))
			->get()
			->map(function (Quiz $q) use ($categoryIds): array {
				$commonCount = $q->categories->pluck('id')->intersect($categoryIds)->count();
				return [
					'id'          => $q->id,
					'title'       => $q->title,
					'categories'  => $q->categories->pluck('name'),
					'image'       => $q->image ? asset('storage/' . $q->image) : null,
                    'total_users'  => $q->results->count(),
                    'status'       => "Not completed",
                    'difficulty'   => $q->difficulty?->name,
					'match_count' => $commonCount,
				];
			})
			->sortByDesc('match_count')
			->values();

		$data = [
			'id'             => $quiz->id,
			'title'          => $quiz->title,
			'categories'     => $quiz->categories->pluck('name'),
			'description'    => $quiz->description,
			'image'          => $quiz->image ? asset('storage/' . $quiz->image) : null,
			'question_count' => $quiz->questions->count(),
			'total_score'    => $quiz->questions->sum('score'),
			'total_users'    => $quiz->results->count(),
			'duration'       => $quiz->duration,
			'status'         => $status,
			'similar_quizzes'=> $similarQuizzes,
		];

		return response()->json($data);
	}
}
