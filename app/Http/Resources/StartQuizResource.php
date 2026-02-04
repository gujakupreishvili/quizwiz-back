<?php

namespace App\Http\Resources;

use App\Models\Answer;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StartQuizResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array
	{
		return [
			'id'    => $this->id,
			'title' => $this->title,

			'questions' => $this->questions->map(function (Question $question): array {
				return [
					'id'    => $question->id,
					'title' => $question->question,
                    'points'=> $question->points,

					'answers' => $question->answers->map(function (Answer $answer): array {
						return [
							'id'          => $answer->id,
							'answer'      => $answer->answer,
							'is_correct'  => (bool) $answer->is_correct,
						];
					}),
				];
			}),
			'categories'      => $this->categories->pluck('name'),
			'question_count'  => $this->questions()->count(),
			'total_score'     => $this->questions->sum('points'),
			'total_users'     => $this->results->count(),
			'duration'        => $this->duration,
		];
	}
}
