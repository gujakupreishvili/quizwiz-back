<?php

namespace App\Http\Controllers;

use App\Http\Resources\QuizDetailResource;
use App\Http\Resources\QuizResource;
use App\Http\Resources\SimilarQuizResource;
use App\Models\Quiz;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class QuizController extends Controller
{
	public function index(Request $request): JsonResponse
	{
		$user = auth('sanctum')->user();

		$query = Quiz::with(['categories', 'difficulty']);

		if ($request->boolean('my_quizzes')) {
			if (!$user) {
				return response()->json(['message' => 'Unauthorized'], 401);
			}
			$query->where('user_id', $user->id);
		}

		if ($request->boolean('not_completed')) {
			if (!$user) {
				return response()->json(['message' => 'Unauthorized'], 401);
			}
			$query->whereDoesntHave('results', function (Builder $q) use ($user) {
				$q->where('user_id', $user->id);
			});
		}

		if ($request->filled('levels')) {
			$levels = (array) $request->levels;
			$query->whereIn('difficulty_id', $levels);
		}

		if ($request->filled('categories')) {
			$categories = (array) $request->categories;
			$query->whereHas('categories', function (Builder $q) use ($categories) {
				$q->whereIn('categories.id', $categories);
			});
		}

		if ($request->filled('sort')) {
			switch ($request->sort) {
				case 'newest':
					$query->latest();
					break;
				case 'oldest':
					$query->oldest();
					break;
				case 'a-z':
					$query->orderBy('title', 'asc');
					break;
				case 'z-a':
					$query->orderBy('title', 'desc');
					break;
			}
		}
        $quizzes = $query->paginate(5);
		// $quizzes = $query->get();

		if ($user) {
			$userResults = DB::table('quiz_user')
				->where('user_id', $user->id)
				->whereNotNull('score')
				->get()
				->keyBy('quiz_id');

			foreach ($quizzes as $quiz) {
				if (isset($userResults[$quiz->id])) {
					$quiz->user_score = $userResults[$quiz->id]->score;
					$quiz->user_max_score = $userResults[$quiz->id]->max_score;
					$quiz->user_time_taken = $userResults[$quiz->id]->time_taken;
				} else {
					$quiz->user_score = null;
					$quiz->user_max_score = null;
					$quiz->user_time_taken = null;
				}
			}
		}

		return response()->json(QuizResource::collection($quizzes));
	}

    public function show(int $quizId): JsonResponse
    {
        $userId = Auth::guard('sanctum')->id();

        $quiz = Quiz::with(['categories', 'difficulty', 'questions'])->find($quizId);

        if (!$quiz) {
            return response()->json(['message' => 'Quiz not found'], 404);
        }

        if ($userId) {
            $userResult = DB::table('quiz_user')
                ->where('quiz_id', $quizId)
                ->where('user_id', $userId)
                ->whereNotNull('score')
                ->first();

            if ($userResult) {
                $quiz->user_score = $userResult->score;
                $quiz->user_max_score = $userResult->max_score;
                $quiz->user_time_taken = $userResult->time_taken;
            } else {
                $quiz->user_score = null;
                $quiz->user_max_score = null;
                $quiz->user_time_taken = null;
            }
        } else {
            $quiz->user_score = null;
            $quiz->user_max_score = null;
            $quiz->user_time_taken = null;
        }

        $categoryIds = $quiz->categories->pluck('id')->toArray();

        $similarQuizzes = Quiz::with(['categories', 'difficulty'])
            ->where('id', '!=', $quizId)
            ->whereDoesntHave('results', fn (Builder $q): Builder => $q->where('user_id', $userId))
            ->whereHas('categories', fn (Builder $q): Builder => $q->whereIn('categories.id', $categoryIds))
            ->limit(6)
            ->get()
            ->map(function (Quiz $q) use ($categoryIds) {
                $commonCount = $q->categories->pluck('id')->intersect($categoryIds)->count();
                $resource = new SimilarQuizResource($q);
                $resource->setMatchCount($commonCount);
                return $resource;
            })
            ->sortByDesc('matchCount')
            ->values();

        $quiz->similarQuizzes = $similarQuizzes;

        return response()->json(new QuizDetailResource($quiz));
    }
}
