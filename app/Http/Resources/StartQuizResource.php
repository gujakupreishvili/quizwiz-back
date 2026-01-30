<?php

namespace App\Http\Resources;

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

			'questions' => $this->questions->map(function ($question) {
				return [
					'id'    => $question->id,
					'title' => $question->question,
                    'points'=> $question->points,

					'answers' => $question->answers->map(function ($answer) {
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
